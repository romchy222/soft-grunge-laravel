<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public const CLOTHING_SIZES = ['XS', 'S', 'M', 'L', 'XL', 'XXL'];

    public static function shoeSizes(): array
    {
        return array_map('strval', range(36, 46));
    }

    public static function sizesForCategory(string $category): array
    {
        if ($category === 'shoes') {
            return self::shoeSizes();
        }
        if (in_array($category, ['clothes', 'outerwear', 'hoodies', 'bottom', 'top'], true)) {
            return self::CLOTHING_SIZES;
        }
        return [];
    }

    public function index(Request $request)
    {
        $category = (string) $request->query('category', '');
        $size = (string) $request->query('size', '');
        $stock = (string) $request->query('stock', 'in');
        $sort = (string) $request->query('sort', 'latest');
        $min = $request->query('min', '');
        $max = $request->query('max', '');
        $q = trim((string) $request->query('q', ''));
        $isNew = $request->query('new') === '1';
        $isSale = $request->query('sale') === '1';

        $query = Product::query();

        if ($stock === 'in') {
            $query->where('total_stock', '>', 0);
        } elseif ($stock === 'out') {
            $query->where('total_stock', '<=', 0);
        }

        if ($isNew) {
            $query->where('is_new', true);
        }

        if ($isSale) {
            $query->whereNotNull('old_price')->whereColumn('old_price', '>', 'price');
        }

        if ($category !== '') {
            if ($category === 'outerwear') {
                $query->where(function ($sub) {
                    $sub->where('moysklad_group', 'like', '%Верхняя%')
                        ->orWhere('original_name', 'like', '%Пуховик%')
                        ->orWhere('original_name', 'like', '%Куртк%')
                        ->orWhere('display_name', 'like', '%Пуховик%');
                });
            } elseif ($category === 'hoodies') {
                $query->where(function ($sub) {
                    $sub->where('moysklad_group', 'like', '%Худи%')
                        ->orWhere('original_name', 'like', '%Худи%')
                        ->orWhere('original_name', 'like', '%Свитшот%')
                        ->orWhere('display_name', 'like', '%Худи%');
                });
            } elseif ($category === 'bottom') {
                $query->where('sub_category', 'bottom');
            } else {
                $query->where('category', $category);
            }
        }

        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('display_name', 'like', "%{$q}%")
                    ->orWhere('original_name', 'like', "%{$q}%")
                    ->orWhere('article', 'like', "%{$q}%")
                    ->orWhere('search_synonyms', 'like', "%{$q}%");
            });
        }

        if (is_numeric($min)) {
            $query->where('price', '>=', (int) $min);
        }
        if (is_numeric($max)) {
            $query->where('price', '<=', (int) $max);
        }

        match ($sort) {
            'price-asc' => $query->orderBy('price'),
            'price-desc' => $query->orderByDesc('price'),
            default => $query->orderByDesc('created_at')->orderByDesc('id'),
        };

        $all = $query->get();

        if ($size !== '') {
            $all = $all->filter(function (Product $product) use ($size) {
                foreach ($product->sizes ?? [] as $row) {
                    if (($row['sizeName'] ?? '') === $size && ($row['stock'] ?? 0) > 0) {
                        return true;
                    }
                }
                return false;
            })->values();
        }

        $total = $all->count();
        $page = max(1, (int) $request->query('page', 1));
        $perPage = 24;
        $products = $all->slice(($page - 1) * $perPage, $perPage)->values();
        $totalPages = max(1, (int) ceil($total / $perPage));

        $categories = [
            ['value' => 'outerwear', 'label' => 'Верхняя одежда', 'image' => '/soft-grunge/catalog-outerwear.webp'],
            ['value' => 'hoodies', 'label' => 'Худи и свитшоты', 'image' => '/soft-grunge/catalog-hoodies.webp'],
            ['value' => 'bottom', 'label' => 'Брюки и джинсы', 'image' => '/soft-grunge/catalog-pants.webp'],
            ['value' => 'shoes', 'label' => 'Обувь', 'image' => '/soft-grunge/catalog-footwear.webp'],
            ['value' => 'accessories', 'label' => 'Аксессуары', 'image' => '/soft-grunge/catalog-headwear.webp'],
        ];

        $availableSizes = self::sizesForCategory($category);

        return view('catalog.index', compact(
            'products',
            'total',
            'page',
            'totalPages',
            'categories',
            'availableSizes',
            'category',
            'size',
            'stock',
            'sort',
            'min',
            'max',
            'q',
            'isNew',
            'isSale'
        ));
    }
}
