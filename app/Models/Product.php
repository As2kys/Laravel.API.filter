<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Category;
use App\Models\Product;

class Product extends Model
{
    const
        PRODUCTS_ORDER_BY = [
            'price' => 'Сначала дешевле',
            'price-' => 'Сначала дороже',
            'rating' => 'Популярные',
        ],
        PRODUCTS_PER_PAGE = 2;

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->name;
    }

    /**
     * @return App\Models\Category
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    static function filteredProducts($request = [], $products_per_page = self::PRODUCTS_PER_PAGE)
    {
        $products = Product::select()->with('category');

        if ($products_per_page) {
            $products->limit($products_per_page);
        }
        if (array_key_exists('q', $request) && !empty($request['q'])) {
            $products->where('name', 'LIKE', '%' . $request['q'] . '%')->get();
        }
        if (array_key_exists('price_from', $request) && is_numeric($request['price_from'])) {
            $products->where('price', '>=', $request['price_from']);
        }
        if (array_key_exists('price_to', $request) && is_numeric($request['price_to'])) {
            $products->where('price', '<=', 0 + $request['price_to']);
        }
        if (array_key_exists('category_id', $request) && is_numeric($request['category_id'])) {
            $products->where('category_id', $request['category_id']);
        }
        if (array_key_exists('in_stock', $request) && !empty($request['in_stock'])) {
            $products->where('in_stock', true);
        }
        if (array_key_exists('rating_from', $request) && is_numeric($request['rating_from'])) {
            $products->where('rating', '>=', $request['rating_from']);
        }
        if (array_key_exists('page', $request) && is_numeric($request['page'])) {
            $products->offset(self::PRODUCTS_PER_PAGE * (-1 + $request['page']));
        }
        if (array_key_exists('order_by', $request)) {
            switch ($request['order_by']) {
                case 'price': $products->orderBy('price', 'asc'); break;
                case 'price-': $products->orderBy('price', 'desc'); break;
                case 'rating': $products->orderBy('rating', 'desc'); break;
            }
        }

        return $products->get();
    }
}
