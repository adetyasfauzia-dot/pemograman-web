<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $data = [
            ['id' => 1, 'produk' => 'Sepatu Nike'],
            ['id' => 2, 'produk' => 'Sepatu Adidas'],
            ['id' => 3, 'produk' => 'Sepatu Puma'],
        ];

        return view('pages.product', compact('data'));
    }
}


use App\Http\Controllers\ProductController;
