<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Product;
use App\Models\Visit;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $this->trackVisit($request);

        $docs = Product::where('total_stock', '>', 0)
            ->orderByDesc('is_new')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->limit(12)
            ->get();

        $markedNew = $docs->where('is_new', true);
        $rest = $docs->where('is_new', false);
        $newArrivals = $markedNew->concat($rest)->take(6)->values();
        $newIds = $newArrivals->pluck('id')->all();
        $popularPool = $docs->whereNotIn('id', $newIds);
        $popular = ($popularPool->count() >= 6 ? $popularPool : $docs)->take(6)->values();

        $banners = Banner::where('is_active', true)
            ->orderBy('sort_order')
            ->limit(4)
            ->get();

        $categories = [
            ['value' => 'outerwear', 'label' => 'Верхняя одежда', 'image' => '/soft-grunge/catalog-outerwear.webp'],
            ['value' => 'hoodies', 'label' => 'Худи и свитшоты', 'image' => '/soft-grunge/catalog-hoodies.webp'],
            ['value' => 'bottom', 'label' => 'Брюки и джинсы', 'image' => '/soft-grunge/catalog-pants.webp'],
            ['value' => 'shoes', 'label' => 'Обувь', 'image' => '/soft-grunge/catalog-footwear.webp'],
            ['value' => 'accessories', 'label' => 'Аксессуары', 'image' => '/soft-grunge/catalog-headwear.webp'],
        ];

        return view('home', compact('newArrivals', 'popular', 'banners', 'categories'));
    }

    private function trackVisit(Request $request): void
    {
        try {
            $sessionId = $request->session()->getId();
            $utm = strtolower((string) $request->query('utm_source', ''));
            $ref = strtolower((string) $request->headers->get('referer', ''));
            $source = 'direct';
            if (str_contains($utm, 'insta') || str_contains($ref, 'instagram')) {
                $source = 'instagram';
            } elseif (str_contains($utm, 'tiktok') || str_contains($ref, 'tiktok')) {
                $source = 'tiktok';
            } elseif (str_contains($utm, 'tg') || str_contains($utm, 'telegram') || str_contains($ref, 't.me')) {
                $source = 'telegram';
            } elseif (str_contains($ref, 'google') || str_contains($ref, 'yandex')) {
                $source = 'search';
            }

            Visit::updateOrCreate(
                ['session_id' => $sessionId],
                ['source' => $source, 'last_active_at' => now()]
            );
        } catch (\Throwable) {
        }
    }
}
