<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * ==================== CART CONTROLLER ====================
 * Controller ini menghandle semua fitur shopping cart dan checkout
 * 
 * Fitur utama:
 * 1. Tampilkan halaman cart dengan daftar produk
 * 2. Tambah produk ke cart (session-based)
 * 3. Update quantity produk di cart
 * 4. Hapus produk dari cart
 * 5. Halaman checkout
 * 6. Proses checkout (simpan order ke database)
 * 7. Halaman sukses setelah order
 * 8. Halaman riwayat order user
 * 
 * Cart menggunakan Laravel Session untuk menyimpan data sementara
 */
class CartController extends Controller
{
    /**
     * METHOD: index()
     * Fungsi: Menampilkan halaman cart dengan semua item yang ada
     * Return: View cart.index dengan data cart dan total harga
     */
    public function index()
    {
        // Ambil data cart dari session, default array kosong jika belum ada
        $cart = session()->get('cart', []);
        $total = 0;
        
        // Hitung total harga semua item di cart
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        
        return view('cart.index', compact('cart', 'total'));
    }

    /**
     * METHOD: add()
     * Fungsi: Menambahkan produk ke cart
     * Validasi: User harus login terlebih dahulu
     * Logic: Jika produk sudah ada di cart, tambahkan quantity
     *        Jika produk baru, buat item baru dengan hitung diskon
     */
    public function add(Request $request)
    {
        // Cek apakah user sudah login
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Please login to add items to cart');
        }

        // Validasi input: product_id harus ada di database, quantity minimal 1
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1'
        ]);

        // Ambil data produk dari database
        $product = Product::findOrFail($request->product_id);
        
        // Ambil cart dari session
        $cart = session()->get('cart', []);
        
        // Cek apakah produk sudah ada di cart
        if (isset($cart[$product->id])) {
            // Jika sudah ada, tambahkan quantity
            $cart[$product->id]['quantity'] += $request->quantity;
        } else {
            // Jika produk baru, hitung harga setelah diskon
            $finalPrice = $product->price;
            if ($product->discount > 0) {
                $finalPrice = $product->price * (1 - $product->discount / 100);
            }
            
            // Tambahkan produk baru ke cart dengan semua informasi
            $cart[$product->id] = [
                'name' => $product->name,
                'price' => $finalPrice,                // Harga setelah diskon
                'original_price' => $product->price,    // Harga asli
                'quantity' => $request->quantity,
                'image' => $product->image,
                'discount' => $product->discount
            ];
        }
        
        // Simpan cart yang sudah diupdate ke session
        session()->put('cart', $cart);
        
        return back()->with('success', 'Product added to cart successfully!');
    }

    /**
     * METHOD: update()
     * Fungsi: Update quantity produk yang sudah ada di cart
     * Parameter: $id = product_id yang akan diupdate
     */
    public function update(Request $request, $id)
    {
        // Validasi quantity minimal 1
        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        $cart = session()->get('cart', []);
        
        // Cek apakah produk ada di cart
        if (isset($cart[$id])) {
            // Update quantity
            $cart[$id]['quantity'] = $request->quantity;
            session()->put('cart', $cart);
        }
        
        return back()->with('success', 'Cart updated successfully!');
    }

    /**
     * METHOD: remove()
     * Fungsi: Hapus produk dari cart
     * Parameter: $id = product_id yang akan dihapus
     */
    public function remove($id)
    {
        $cart = session()->get('cart', []);
        
        // Cek apakah produk ada di cart
        if (isset($cart[$id])) {
            // Hapus produk dari array cart
            unset($cart[$id]);
            session()->put('cart', $cart);
        }
        
        return back()->with('success', 'Product removed from cart!');
    }

    /**
     * METHOD: checkout()
     * Fungsi: Menampilkan halaman checkout form
     * Validasi: User harus login dan cart tidak boleh kosong
     */
    public function checkout()
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Please login to checkout');
        }

        $cart = session()->get('cart', []);
        
        // Cek apakah cart kosong
        if (empty($cart)) {
            return redirect()->route('cart')->with('error', 'Your cart is empty!');
        }
        
        // Hitung total harga
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        
        return view('cart.checkout', compact('cart', 'total'));
    }

    /**
     * METHOD: processCheckout()
     * Fungsi: Memproses checkout dan menyimpan order ke database
     * Steps:
     * 1. Validasi input (alamat, metode pembayaran)
     * 2. Buat record Order baru di tabel orders
     * 3. Buat record OrderItem untuk setiap produk di tabel order_items
     * 4. Hapus cart dari session
     * 5. Redirect ke halaman sukses
     */
    public function processCheckout(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Validasi form checkout
        $request->validate([
            'shipping_address' => 'required|string',
            'payment_method' => 'required|in:cod,transfer,ewallet',
            'notes' => 'nullable|string'
        ]);

        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('cart')->with('error', 'Your cart is empty!');
        }

        // Hitung total amount
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        // Buat record Order baru
        $order = Order::create([
            'user_id' => Auth::id(),
            'order_number' => Order::generateOrderNumber(),  // Generate nomor order unik
            'total_amount' => $total,
            'status' => 'pending',                           // Status awal: pending
            'payment_status' => 'unpaid',                    // Payment status awal: unpaid (sesuai enum di migration)
            'payment_method' => $request->payment_method,
            'shipping_address' => $request->shipping_address,
            'notes' => $request->notes
        ]);

        // Buat record OrderItem untuk setiap produk di cart
        foreach ($cart as $productId => $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $productId,
                'quantity' => $item['quantity'],
                'price' => $item['price'],                   // Harga per item
                'subtotal' => $item['price'] * $item['quantity']  // Total per item
            ]);
        }

        // Hapus cart dari session setelah order berhasil
        session()->forget('cart');

        return redirect()->route('order-success', $order->id)
            ->with('success', 'Order placed successfully!');
    }

    /**
     * METHOD: orderSuccess()
     * Fungsi: Menampilkan halaman konfirmasi order berhasil
     * Authorization: User hanya bisa lihat order mereka sendiri
     */
    public function orderSuccess($orderId)
    {
        // Ambil data order dengan relasi orderItems dan product
        $order = Order::with('orderItems.product')->findOrFail($orderId);
        
        // Security: Pastikan user hanya bisa lihat order mereka sendiri
        if ($order->user_id !== Auth::id()) {
            abort(403);  // Forbidden
        }
        
        return view('cart.success', compact('order'));
    }

    /**
     * METHOD: myOrders()
     * Fungsi: Menampilkan halaman riwayat order user
     * Return: List semua order user dengan pagination (10 per halaman)
     * Sort: Order terbaru di atas (latest)
     */
    public function myOrders()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Ambil semua order user dengan relasi dan pagination
        $orders = Order::with('orderItems.product')
            ->where('user_id', Auth::id())
            ->latest()              // Urutkan dari terbaru
            ->paginate(10);         // 10 order per halaman

        return view('cart.my-orders', compact('orders'));
    }
}

