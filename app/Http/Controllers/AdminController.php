<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

/**
 * ==================== ADMIN CONTROLLER ====================
 * Controller khusus untuk Admin Panel
 * 
 * Authorization: Semua method di controller ini memerlukan role 'admin'
 * Jika user bukan admin, akan muncul error 403 Forbidden
 * 
 * Fitur:
 * 1. Dashboard - Statistik dan overview
 * 2. Orders Management - Lihat dan update status order
 * 3. Products Management - CRUD produk (Create, Read, Update, Delete)
 */
class AdminController extends Controller
{
    /**
     * ==================== DASHBOARD ====================
     * METHOD: dashboard()
     * Fungsi: Menampilkan admin dashboard dengan statistik
     * 
     * Data yang ditampilkan:
     * - Total Orders (semua order)
     * - Pending Orders (order yang menunggu)
     * - Completed Orders (order selesai)
     * - Total Revenue (total pendapatan dari order yang sudah dibayar)
     * - Total Customers (jumlah user dengan role 'user')
     * - Total Products (jumlah produk)
     * - Recent Orders (10 order terbaru)
     * - Low Stock Products (5 produk untuk display)
     */
    public function dashboard()
    {
        // Authorization: Cek apakah user adalah admin
        $user = Auth::user();
        if (!$user || !$user->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }
        
        // Hitung statistik
        $totalOrders = Order::count();
        $pendingOrders = Order::where('status', 'pending')->count();
        $completedOrders = Order::where('status', 'completed')->count();
        $totalRevenue = Order::where('payment_status', 'paid')->sum('total_amount');
        $totalCustomers = User::where('role', 'user')->count();
        $totalProducts = Product::count();
        
        // Ambil 10 order terbaru dengan relasi user
        $recentOrders = Order::with('user')
            ->latest()
            ->take(10)
            ->get();
        
        // Ambil 5 produk aktif untuk ditampilkan
        $lowStockProducts = Product::where('is_active', true)
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalOrders',
            'pendingOrders',
            'completedOrders',
            'totalRevenue',
            'totalCustomers',
            'totalProducts',
            'recentOrders',
            'lowStockProducts'
        ));
    }

    /**
     * ==================== ORDERS MANAGEMENT ====================
     * METHOD: orders()
     * Fungsi: Menampilkan list semua order dengan pagination
     * 
     * Data: Order dengan relasi user dan orderItems.product
     * Pagination: 20 order per halaman
     * Sort: Order terbaru di atas (latest)
     */
    public function orders()
    {
        // Authorization check
        $user = Auth::user();
        if (!$user || !$user->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }
        
        // Ambil orders dengan relasi dan pagination
        $orders = Order::with('user', 'orderItems.product')
            ->latest()
            ->paginate(20);

        return view('admin.orders', compact('orders'));
    }

    /**
     * METHOD: updateOrderStatus()
     * Fungsi: Update status order dan payment status
     * 
     * Parameter: Order model (route model binding)
     * 
     * Validasi:
     * - status: wajib, nilai yang diperbolehkan: pending, processing, shipped, completed, cancelled
     * - payment_status: optional, nilai yang diperbolehkan: unpaid, paid, failed (sesuai enum migration)
     */
    public function updateOrderStatus(Request $request, Order $order)
    {
        // Authorization check
        $user = Auth::user();
        if (!$user || !$user->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }
        
        // Validasi input
        $request->validate([
            'status' => 'required|in:pending,processing,shipped,completed,cancelled',
            'payment_status' => 'nullable|in:unpaid,paid,failed'
        ]);

        // Update order
        $order->update([
            'status' => $request->status,
            'payment_status' => $request->payment_status ?? $order->payment_status
        ]);

        return back()->with('success', 'Order status updated successfully!');
    }

    /**
     * ==================== PRODUCTS MANAGEMENT ====================
     * METHOD: products()
     * Fungsi: Menampilkan list semua produk dengan pagination
     * 
     * View: Table view (baru diubah dari grid card)
     * Pagination: 20 produk per halaman
     */
    public function products()
    {
        // Authorization check
        $user = Auth::user();
        if (!$user || !$user->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }
        
        $products = Product::latest()->paginate(20);
        return view('admin.products', compact('products'));
    }

    /**
     * METHOD: createProduct()
     * Fungsi: Menampilkan form untuk membuat produk baru
     */
    public function createProduct()
    {
        // Authorization check
        $user = Auth::user();
        if (!$user || !$user->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }
        
        return view('admin.create-product');
    }

    /**
     * METHOD: storeProduct()
     * Fungsi: Menyimpan produk baru ke database
     * 
     * Validasi:
     * - name: wajib, max 255 karakter
     * - description: optional
     * - price: wajib, numeric, minimal 0
     * - discount: optional, numeric, 0-100 (persen)
     * - category: wajib, max 100 karakter
     * - image: optional, file gambar (jpeg/jpg/png/gif), max 2MB
     * - is_active: boolean (checkbox)
     * 
     * Image Upload: Disimpan di storage/app/public/products/
     */
    public function storeProduct(Request $request)
    {
        // Authorization check
        $user = Auth::user();
        if (!$user || !$user->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }
        
        // Validasi input
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'discount' => 'nullable|numeric|min:0|max:100',
            'category' => 'required|string|max:100',
            'image' => 'nullable|image|mimes:jpeg,jpg,png,gif|max:2048',
            'is_active' => 'boolean'
        ]);

        $data = $request->all();
        
        // Handle image upload jika ada
        if ($request->hasFile('image')) {
            // Simpan gambar ke storage/app/public/products/
            $imagePath = $request->file('image')->store('products', 'public');
            $data['image'] = $imagePath;
        }

        // Buat produk baru
        Product::create($data);

        return redirect()->route('admin.products')->with('success', 'Product created successfully!');
    }

    /**
     * METHOD: editProduct()
     * Fungsi: Menampilkan form edit produk
     * Parameter: Product model (route model binding)
     */
    public function editProduct(Product $product)
    {
        // Authorization check
        $user = Auth::user();
        if (!$user || !$user->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }
        
        return view('admin.edit-product', compact('product'));
    }

    /**
     * METHOD: updateProduct()
     * Fungsi: Update data produk yang sudah ada
     * 
     * Logic Image:
     * - Jika upload gambar baru: hapus gambar lama, simpan gambar baru
     * - Jika tidak upload: tetap pakai gambar lama
     */
    public function updateProduct(Request $request, Product $product)
    {
        // Authorization check
        $user = Auth::user();
        if (!$user || !$user->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }
        
        // Validasi input (sama seperti create)
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'discount' => 'nullable|numeric|min:0|max:100',
            'category' => 'required|string|max:100',
            'image' => 'nullable|image|mimes:jpeg,jpg,png,gif|max:2048',
            'is_active' => 'boolean'
        ]);

        $data = $request->all();
        
        // Handle image upload
        if ($request->hasFile('image')) {
            // Hapus gambar lama jika ada
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            // Simpan gambar baru
            $imagePath = $request->file('image')->store('products', 'public');
            $data['image'] = $imagePath;
        }

        // Update produk
        $product->update($data);

        return redirect()->route('admin.products')->with('success', 'Product updated successfully!');
    }

    /**
     * METHOD: deleteProduct()
     * Fungsi: Hapus produk dari database
     * 
     * Steps:
     * 1. Hapus file gambar dari storage jika ada
     * 2. Hapus record produk dari database
     * 
     * Note: Ini adalah hard delete, bukan soft delete
     */
    public function deleteProduct(Product $product)
    {
        // Authorization check
        $user = Auth::user();
        if (!$user || !$user->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }
        
        // Hapus gambar dari storage
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        // Hapus produk dari database
        $product->delete();

        return back()->with('success', 'Product deleted successfully!');
    }
}

