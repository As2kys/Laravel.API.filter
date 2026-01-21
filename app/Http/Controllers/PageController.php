<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Models\Category;
use App\Models\Product;

class PageController extends Controller
{
    /**
     * Display index page.
     */
    public function index(Request $request)
    {
        $products = Product::select()
            ->orderBy('rating', 'desc')
            ->with('category')
            ->get();

        $products_filtered = null; 
        $request = $request->all();
        if (array_key_exists('_token', $request) && ($request['_token'] === Session::token())) {
            $products_filtered = Product::filteredProducts($request, null);
        }

        return view('welcome', [
            'products' => $products,
            'products_filtered' => $products_filtered,
            'products_pagination' => Product::paginate(Product::PRODUCTS_PER_PAGE),
            'categories' => Category::all(),
            'request' => $request,
        ]);
    }
}
