<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ApiController extends Controller
{
    public function index(Request $request)
    {
        return [
            'products' => Product::filteredProducts($request->all()),
            'pagination' => Product::paginate(Product::PRODUCTS_PER_PAGE),
        ];
    }
}
