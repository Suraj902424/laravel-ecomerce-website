<?php

namespace App\Http\Controllers\front;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Blog; // <--- Blog model add kar diya hai
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display the Homepage with filtered products and blogs
     */
    public function home()
    {
        // 1. New Arrivals: Products without sale price
        $products = Product::where('status', 'publish')
            ->where(function($query) {
                $query->whereNull('sale_price')->orWhere('sale_price', 0);
            })
            ->latest()
            ->take(8)
            ->get();

        // 2. Hot Deals: Products currently on sale
        $productsOnSale = Product::where('status', 'publish')
            ->whereNotNull('sale_price')
            ->where('sale_price', '>', 0)
            ->whereColumn('sale_price', '<', 'price')
            ->latest()
            ->take(8)
            ->get();

        // 3. Deal of the Day: Highest discount (>= 50% off)
        $highestDiscountProduct = $productsOnSale->filter(function($product) {
            if ($product->price <= 0) return false;
            $discountPercentage = (($product->price - $product->sale_price) / $product->price) * 100;
            return $discountPercentage >= 50;
        })->sortByDesc(function($product) {
            return (($product->price - $product->sale_price) / $product->price) * 100;
        })->first();

        // 4. Latest Blogs: Fetching top 3 active blogs for the home section
        $blogs = Blog::where('status', 'active')
            ->latest()
            ->take(3)
            ->get();

        // Data array for clean view passing
        $data = [
            'products'               => $products,
            'productsOnSale'         => $productsOnSale,
            'highestDiscountProduct' => $highestDiscountProduct,
            'blogs'                  => $blogs, // <--- Blog data pass kar diya
        ];

        return view('front.pages.home', $data);
    }

    /**
     * About Us Page
     */
    public function about() 
    {
        return view('front.pages.about');
    }

    /**
     * Contact Us Page
     */
    public function contact() 
    {
        return view('front.pages.contact');
    }
}