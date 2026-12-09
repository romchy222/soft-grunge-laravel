<?php

namespace App\Http\Controllers;

use App\Models\Product;

class ProductController extends Controller
{
    public function show(int $id)
    {
        $product = Product::findOrFail($id);

        $sizeKind = 'accessories';
        if ($product->category === 'shoes') {
            $sizeKind = 'shoes';
        } elseif ($product->category === 'clothes') {
            $sizeKind = 'clothes';
        } else {
            foreach ($product->sizes ?? [] as $row) {
                $lbl = trim((string) ($row['sizeName'] ?? ''));
                if (preg_match('/^(3[5-9]|4[0-7])$/', $lbl)) {
                    $sizeKind = 'shoes';
                    break;
                }
                if (preg_match('/^(XXS|XS|S|M|L|XL|XXL)$/i', $lbl)) {
                    $sizeKind = 'clothes';
                    break;
                }
            }
        }

        return view('catalog.show', compact('product', 'sizeKind'));
    }
}
