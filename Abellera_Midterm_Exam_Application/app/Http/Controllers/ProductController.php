<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = [
            [
                "name" => "MacBook Air M2",
                "brand" => "Apple",
                "category" => "Laptop",
                "price" => "₱65,000"
            ],
            [
                "name" => "iPhone 15 Pro",
                "brand" => "Apple",
                "category" => "Smartphone",
                "price" => "₱75,000"
            ],
            [
                "name" => "Canon EOS 250D",
                "brand" => "Canon",
                "category" => "Digital Camera",
                "price" => "₱35,000"
            ],
            [
                "name" => "Samsung Galaxy Watch 6",
                "brand" => "Samsung",
                "category" => "Smart Watch",
                "price" => "₱18,000"
            ],
            [
                "name" => "Anker PowerCore 20000mAh",
                "brand" => "Anker",
                "category" => "Powerbank",
                "price" => "₱2,000"
            ],
            [
                "name" => "Sony WF-1000XM5",
                "brand" => "Sony",
                "category" => "Earphones",
                "price" => "₱15,000"
            ]
        ];

        return view('products', compact('products'));
    }
}