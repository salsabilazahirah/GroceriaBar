<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

/**
 * ==================== HOME CONTROLLER ====================
 * Controller sederhana untuk menampilkan halaman utama (homepage)
 * 
 * Fitur:
 * - Menampilkan list produk juice
 * - Filter produk berdasarkan kategori (All, Vegetables, Fruits)
 * - Hanya menampilkan produk yang aktif (is_active = true)
 */
class HomeController extends Controller
{
    /**
     * METHOD: index()
     * Fungsi: Menampilkan homepage dengan list produk
     * 
     * Query Parameters:
     * - category: 'all' (default) | 'Vegetables' | 'Fruits'
     * 
     * Logic:
     * 1. Ambil parameter category dari URL (default: 'all')
     * 2. Query produk yang aktif dari database
     * 3. Jika category bukan 'all', filter berdasarkan kategori
     * 4. Urutkan produk dari yang terbaru (latest)
     * 5. Return view home dengan data products dan category
     */
    public function index(Request $request)
    {
        // Ambil parameter category dari query string, default 'all'
        $category = $request->get('category', 'all');
        
        // Query builder: ambil produk yang aktif saja
        $query = Product::where('is_active', true);
        
        // Filter berdasarkan kategori jika bukan 'all'
        if ($category !== 'all') {
            $query->where('category', $category);
        }
        
        // Ambil semua produk dan urutkan dari terbaru
        $products = $query->latest()->get();
        
        // Return view dengan data products dan category untuk menandai filter aktif
        return view('home', compact('products', 'category'));
    }
}

