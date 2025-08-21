<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Setting;

class DashboardController extends Controller
{
    public function index()
    {
        $products = Product::with('images')->latest()->paginate(10);
        
        return view('admin.dashboard', compact('products'));
    }
}
