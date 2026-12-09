<?php

namespace App\Http\Controllers;

use App\Models\Outfit;
use App\Models\Product;
use Illuminate\Http\Request;

class ComposeController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::where('total_stock', '>', 0)
            ->orderByDesc('is_new')
            ->orderByDesc('id')
            ->get();

        $bySlot = ['top' => [], 'bottom' => [], 'shoes' => [], 'accessories' => []];
        foreach ($products as $p) {
            $slot = $p->sub_category;
            if (!in_array($slot, ['top', 'bottom', 'shoes', 'accessories'], true)) {
                $slot = match ($p->category) {
                    'shoes' => 'shoes',
                    'accessories' => 'accessories',
                    default => 'top',
                };
            }
            $bySlot[$slot][] = [
                'id' => $p->id,
                'title' => $p->title(),
                'price' => $p->price ?? 0,
                'image' => $p->transparent_image ?: $p->primaryPhoto(),
                'sizes' => $p->sizes ?? [],
            ];
        }

        $savedOutfits = $request->user()
            ? $request->user()->outfits()->latest()->limit(10)->get()
            : collect();

        return view('compose.index', compact('bySlot', 'savedOutfits'));
    }

    public function save(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'items' => ['required', 'array', 'min:1'],
        ]);

        if (!$request->user()) {
            return response()->json(['ok' => true, 'guest' => true]);
        }

        $outfit = Outfit::create([
            'user_id' => $request->user()->id,
            'title' => $data['title'],
            'items' => $data['items'],
        ]);

        return response()->json(['ok' => true, 'id' => $outfit->id]);
    }
}
