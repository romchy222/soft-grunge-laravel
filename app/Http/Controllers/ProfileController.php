<?php

namespace App\Http\Controllers;

use App\Models\PhoneChallenge;
use App\Models\User;
use App\Services\MoySkladService;
use App\Services\TelegramService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class ProfileController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $topCustomers = User::where('role', 'customer')
            ->where('rating_total_spent', '>', 0)
            ->orderByDesc('rating_total_spent')
            ->orderBy('id')
            ->limit(15)
            ->get();

        $outfits = $user ? $user->outfits()->latest()->limit(6)->get() : collect();

        return view('profile.index', compact('user', 'topCustomers', 'outfits'));
    }

    public function requestOtp(Request $request, TelegramService $telegram)
    {
        $data = $request->validate(['phone' => ['required', 'string', 'max:32']]);
        $phone = MoySkladService::normalizePhone($data['phone']);
        if (strlen(preg_replace('/\D+/', '', $phone)) < 11) {
            return response()->json(['error' => 'Укажите корректный номер телефона.'], 422);
        }

        $code = (string) random_int(1000, 9999);
        PhoneChallenge::create([
            'phone' => $phone,
            'code_hash' => Hash::make($code),
            'expires_at' => now()->addMinutes(10),
        ]);

        $user = User::where('phone', $phone)->first();
        if ($user?->telegram_id) {
            $telegram->sendMessage($user->telegram_id, "Ваш код входа в Soft Grunge: <b>{$code}</b>");
        }

        if (config('softgrunge.otp_console')) {
            Log::info("[SoftGrunge OTP] {$phone} => {$code}");
        }

        return response()->json([
            'ok' => true,
            'phone' => $phone,
            'devCode' => config('softgrunge.otp_console') ? $code : null,
        ]);
    }

    public function verifyOtp(Request $request, MoySkladService $moysklad)
    {
        $data = $request->validate([
            'phone' => ['required', 'string'],
            'code' => ['required', 'string'],
        ]);
        $phone = MoySkladService::normalizePhone($data['phone']);

        $challenge = PhoneChallenge::where('phone', $phone)
            ->whereNull('verified_at')
            ->where('expires_at', '>', now())
            ->latest()
            ->first();

        if (!$challenge || !Hash::check(trim($data['code']), $challenge->code_hash)) {
            return response()->json(['error' => 'Неверный или просроченный код.'], 422);
        }

        $challenge->update(['verified_at' => now()]);

        $user = User::where('phone', $phone)->first();
        if (!$user) {
            // AGENTS.md: Ищем контрагента в МС; если не найден — создаём пользователя ТОЛЬКО на сайте!
            $cp = $moysklad->findCounterpartyByPhone($phone);
            $user = User::create([
                'phone' => $phone,
                'role' => 'customer',
                'first_name' => $cp['name'] ?? null,
                'moysklad_counterparty_id' => $cp['id'] ?? null,
                'bonus_balance' => 0,
            ]);
        }

        Auth::login($user, true);
        $request->session()->regenerate();

        return response()->json(['ok' => true]);
    }

    public function saveProfile(Request $request)
    {
        $user = $request->user();
        if (!$user) {
            abort(401);
        }

        $data = $request->validate([
            'first_name' => ['nullable', 'string', 'max:80'],
            'last_name' => ['nullable', 'string', 'max:80'],
            'nickname' => ['nullable', 'string', 'max:80'],
            'height' => ['nullable', 'integer', 'min:100', 'max:240'],
            'weight' => ['nullable', 'integer', 'min:30', 'max:200'],
            'clothes_size' => ['nullable', 'string', 'max:16'],
            'shoes_size' => ['nullable', 'string', 'max:16'],
        ]);

        $user->update([
            'first_name' => $data['first_name'] ?? $user->first_name,
            'last_name' => $data['last_name'] ?? $user->last_name,
            'nickname' => $data['nickname'] ?? $user->nickname,
            'body_params' => [
                'height' => $data['height'] ?? null,
                'weight' => $data['weight'] ?? null,
                'clothes_size' => $data['clothes_size'] ?? null,
                'shoes_size' => $data['shoes_size'] ?? null,
            ],
        ]);

        return back()->with('saved', 'Профиль обновлён.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home');
    }
}
