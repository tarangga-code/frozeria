<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Category;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $query = Item::with('category');

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $items = $query->latest()->get();
        $categories = Category::all();

        $totalItems = Item::count();
        $totalCategories = Category::count();
        
        // PERBAIKAN POIN G: Stok kurang dari 20 (dan bukan 0)
        $lowStock = Item::where('stock', '>', 0)->where('stock', '<', 20)->count(); 
        
        $outOfStock = Item::where('stock', 0)->count();

        return view('dashboard', compact('items', 'categories', 'totalItems', 'totalCategories', 'lowStock', 'outOfStock'));
    }
}