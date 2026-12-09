<?php

namespace App\Http\Controllers;

use App\Jobs\SyncMoySkladCatalogJob;
use App\Models\AuditLog;
use App\Models\Order;
use App\Models\Product;
use App\Models\Staff2faChallenge;
use App\Models\User;
use App\Models\Visit;
use App\Services\TelegramService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class AdminController extends Controller
{
    public function loginForm()
    {
        return view('admin.login');
    }

    public function login(Request $request, TelegramService $telegram)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', $data['email'])->whereIn('role', ['admin', 'content_manager'])->first();
        if (!$user || !Hash::check($data['password'], (string) $user->password)) {
            return back()->withErrors(['email' => 'Неверный email или пароль.']);
        }

        // AGENTS.md: Для admin обязательна 2FA через одноразовый код в Telegram-бот
        if ($user->isAdmin()) {
            $code = (string) random_int(100000, 999999);
            Staff2faChallenge::create([
                'user_id' => $user->id,
                'code_hash' => Hash::make($code),
                'expires_at' => now()->addMinutes(10),
            ]);
            if ($user->telegram_id) {
                $telegram->sendMessage($user->telegram_id, "Код входа в админ-панель Soft Grunge: <b>{$code}</b>");
            }
            if (config('softgrunge.otp_console')) {
                Log::info("[SoftGrunge Admin 2FA] {$user->email} => {$code}");
            }
            $request->session()->put('pending_admin_2fa_user_id', $user->id);
            return redirect()->route('admin.2fa')->with('dev2fa', config('softgrunge.otp_console') ? $code : null);
        }

        Auth::login($user, true);
        $request->session()->regenerate();
        return redirect()->route('admin.products');
    }

    public function show2faForm(Request $request)
    {
        if (!$request->session()->has('pending_admin_2fa_user_id')) {
            return redirect()->route('admin.login');
        }
        return view('admin.2fa');
    }

    public function verify2fa(Request $request)
    {
        $request->validate(['code' => ['required', 'string']]);
        $userId = $request->session()->get('pending_admin_2fa_user_id');
        $user = $userId ? User::find($userId) : null;
        if (!$user || !$user->isAdmin()) {
            return redirect()->route('admin.login');
        }

        $challenge = Staff2faChallenge::where('user_id', $user->id)
            ->whereNull('verified_at')
            ->where('expires_at', '>', now())
            ->latest()
            ->first();

        if (!$challenge || !Hash::check(trim((string) $request->input('code')), $challenge->code_hash)) {
            return back()->withErrors(['code' => 'Неверный или просроченный код 2FA.']);
        }

        $challenge->update(['verified_at' => now()]);
        $request->session()->forget('pending_admin_2fa_user_id');
        Auth::login($user, true);
        $request->session()->regenerate();

        return redirect()->route('admin.dashboard');
    }

    public function dashboard()
    {
        $stats = [
            'products' => Product::count(),
            'in_stock' => Product::where('total_stock', '>', 0)->count(),
            'orders' => Order::count(),
            'customers' => User::where('role', 'customer')->count(),
            'visits_7d' => Visit::where('last_active_at', '>=', now()->subDays(7))->count(),
        ];
        $recentOrders = Order::latest()->limit(10)->get();
        $auditLogs = AuditLog::with('actor')->latest('created_at')->limit(15)->get();

        return view('admin.dashboard', compact('stats', 'recentOrders', 'auditLogs'));
    }

    public function products()
    {
        $products = Product::orderByDesc('id')->paginate(30);
        return view('admin.products', compact('products'));
    }

    public function updateProduct(Request $request, Product $product)
    {
        // AGENTS.md: Контент-менеджер и админ НЕ редактируют readOnly поля МС (original_name, price, old_price, sizes, total_stock, article)
        $data = $request->validate([
            'display_name' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'materials' => ['nullable', 'string', 'max:2000'],
            'search_synonyms' => ['nullable', 'string', 'max:1000'],
            'category' => ['nullable', 'in:shoes,clothes,accessories'],
            'sub_category' => ['nullable', 'in:top,bottom,shoes,accessories'],
            'is_new' => ['nullable', 'boolean'],
        ]);

        $data['is_new'] = $request->boolean('is_new');
        $product->update($data);

        AuditLog::record($request->user()->id, 'update', 'products', $product->id, $data);

        return back()->with('saved', "Товар «{$product->title()}» обновлён.");
    }

    public function syncCatalog(Request $request)
    {
        SyncMoySkladCatalogJob::dispatchSync();
        AuditLog::record($request->user()->id, 'sync', 'products', 'moysklad');
        return back()->with('saved', 'Синхронизация каталога с МоимСкладом выполнена.');
    }
}
