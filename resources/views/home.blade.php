<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Groceria - Fresh Juice Bar</title>
    
    <!-- Framework CSS Tailwind untuk styling yang cepat dan responsive -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Custom Style: Import font Poppins untuk tampilan modern -->
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');
        * { font-family: 'Poppins', sans-serif; }
    </style>
</head>

<!-- Body dengan gradient background orange untuk tema juice bar -->
<body class="bg-orange-50 min-h-screen">
    <!-- ==================== SECTION: HEADER / NAVBAR ==================== -->
    <header class="bg-white/80 backdrop-blur-lg shadow-md sticky top-0 z-50">
        <div class="container mx-auto px-6 py-4">
            <div class="flex items-center justify-between">
                
                <!-- Logo Brand dengan emoji dan nama toko -->
                <div class="flex items-center gap-2">
                    <span class="text-4xl">🧃</span>
                    <span class="text-2xl font-bold text-gray-800">Groceria Juice Bar</span>
                </div>

                <!-- Search Bar: Input pencarian produk dengan live filtering menggunakan JavaScript -->
                <div class="hidden md:flex flex-1 max-w-xl mx-12">
                    <input 
                        type="text" 
                        id="searchInput"
                        placeholder="Search for fresh juices..." 
                        class="w-full px-6 py-3 rounded-full border border-gray-300 focus:border-orange-500 focus:ring-2 focus:ring-orange-200 outline-none"
                    >
                </div>

                <!-- User Profile / Auth Section -->
                <!-- Menampilkan Cart Icon & User Menu jika sudah login -->
                <!-- Menampilkan tombol Login & Register jika belum login -->
                <div class="relative">
                    @auth
                        <div class="flex items-center gap-4">
                            <!-- Cart Icon dengan badge counter untuk menampilkan jumlah item -->
                            <a href="{{ route('cart') }}" class="relative">
                                <svg class="w-7 h-7 text-gray-700 hover:text-orange-500 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                                <!-- Badge merah menampilkan jumlah item di cart (dari session) -->
                                @if(session('cart') && count(session('cart')) > 0)
                                <span class="absolute -top-2 -right-2 w-5 h-5 bg-red-500 text-white text-xs rounded-full flex items-center justify-center font-bold">{{ count(session('cart')) }}</span>
                                @endif
                            </a>

                            <!-- Nama user dan avatar dropdown -->
                            <span class="text-gray-700 font-medium hidden md:inline">{{ Auth::user()->name }}</span>
                            <div class="relative group">
                                <!-- Avatar button dengan initial huruf pertama nama user -->
                                <button class="w-10 h-10 bg-gradient-to-br from-orange-400 to-red-500 rounded-full flex items-center justify-center text-white font-semibold shadow-lg hover:shadow-xl transition">
                                    <span>{{ substr(Auth::user()->name, 0, 1) }}</span>
                                </button>
                                <!-- Dropdown Menu: Link berbeda untuk Admin dan User biasa -->
                                <div class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-xl py-2 hidden group-hover:block z-50">
                                    @if(Auth::user()->isAdmin())
                                        <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-gray-700 hover:bg-orange-50 transition">Dashboard</a>
                                    @else
                                        <a href="{{ route('cart') }}" class="block px-4 py-2 text-gray-700 hover:bg-orange-50 transition">My Cart</a>
                                        <a href="{{ route('my-orders') }}" class="block px-4 py-2 text-gray-700 hover:bg-orange-50 transition">My Orders</a>
                                    @endif
                                    <hr class="my-2">
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="block w-full text-left px-4 py-2 text-red-600 hover:bg-red-50 transition">Logout</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @else
                        <!-- Tampilan untuk user yang belum login (Guest) -->
                        <div class="flex items-center gap-3">
                            <a href="{{ route('login') }}" class="px-6 py-2 text-gray-700 font-medium hover:text-orange-500 transition">Login</a>
                            <a href="{{ route('register') }}" class="px-6 py-2 bg-gradient-to-r from-orange-500 to-red-500 text-white rounded-full font-medium shadow-lg hover:shadow-xl transition">Register</a>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    </header>

    <!-- ==================== SECTION: HERO BANNER ==================== -->
    <section class="container mx-auto px-6 py-16">
        <div class="bg-white/80 backdrop-blur-lg rounded-3xl shadow-2xl p-12">
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <!-- Kolom Kiri: Text Content -->
                <div>
                    <h1 class="text-6xl font-bold text-gray-900 mb-6 leading-tight">
                        Fresh Juice<br>
                        <span class="text-orange-500">Everyday!</span>
                    </h1>
                    <p class="text-gray-600 text-lg mb-8">
                        100% natural juice from fresh vegetables and fruits. Boost your health with our delicious and nutritious juices!
                    </p>
                    <!-- CTA Button menuju section products -->
                    <a href="#products" class="inline-flex items-center gap-3 bg-gradient-to-r from-orange-500 to-red-500 text-white px-10 py-4 rounded-full font-semibold text-lg shadow-lg hover:shadow-xl transform hover:scale-105 transition-all">
                        <span>Order Now</span>
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                        </svg>
                    </a>
                </div>
                <!-- Kolom Kanan: Animated Icon -->
                <div class="flex items-center justify-center text-9xl animate-bounce">
                    🧃
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== SECTION: FILTER & PRODUCTS LIST ==================== -->
    <!-- Filter kategori: All, Vegetables, Fruits -->
    <section class="container mx-auto px-6 py-8" id="products">
        
        <!-- Header Section dengan Title dan Filter Buttons -->
        <div class="flex items-center justify-between mb-8">
            <h2 class="text-4xl font-bold text-gray-800">Our Fresh Juices</h2>
            
            <!-- Filter Buttons: Menggunakan query string untuk filter kategori -->
            <div class="flex gap-3">
                <a href="{{ route('home', ['category' => 'all']) }}" class="px-6 py-2 rounded-full font-semibold transition {{ $category === 'all' ? 'bg-orange-500 text-white shadow-lg' : 'bg-white text-gray-700 hover:bg-orange-50' }}">
                    All
                </a>
                <a href="{{ route('home', ['category' => 'Vegetables']) }}" class="px-6 py-2 rounded-full font-semibold transition {{ $category === 'Vegetables' ? 'bg-orange-500 text-white shadow-lg' : 'bg-white text-gray-700 hover:bg-orange-50' }}">
                    🥕 Vegetables
                </a>
                <a href="{{ route('home', ['category' => 'Fruits']) }}" class="px-6 py-2 rounded-full font-semibold transition {{ $category === 'Fruits' ? 'bg-orange-500 text-white shadow-lg' : 'bg-white text-gray-700 hover:bg-orange-50' }}">
                    🍎 Fruits
                </a>
            </div>
        </div>

        <!-- Flash Messages: Success dan Error
         -->
        @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">
            {{ session('success') }}
        </div>
        @endif

        @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6">
            {{ session('error') }}
        </div>
        @endif

        <!-- Products Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6" id="productsGrid">
            @forelse($products as $product)
            <div class="product-card bg-white rounded-3xl p-6 shadow-lg hover:shadow-2xl transition-all transform hover:-translate-y-2 cursor-pointer relative" data-name="{{ strtolower($product->name) }}">
                @if($product->discount > 0)
                <div class="absolute top-4 left-4 bg-yellow-400 text-white text-xs font-semibold px-3 py-1 rounded-full badge z-10">
                    {{ $product->discount }}% OFF
                </div>
                @endif
                
                <div class="bg-gradient-to-br from-orange-50 to-orange-100 rounded-2xl p-6 mb-4 flex items-center justify-center" style="height: 220px;">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="max-h-[200px] max-w-full object-contain">
                    @else
                        <span class="text-8xl">🧃</span>
                    @endif
                </div>
                
                <div class="space-y-2">
                    <h3 class="font-bold text-gray-800 text-lg">{{ $product->name }}</h3>
                    <p class="text-gray-400 text-sm">{{ $product->description }}</p>
                    <div class="flex items-center justify-between pt-2">
                        <div>
                            @if($product->discount > 0)
                                <div class="flex flex-col">
                                    <span class="text-gray-400 text-xs line-through">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                    <span class="text-orange-500 font-bold text-xl">Rp {{ number_format($product->price * (1 - $product->discount / 100), 0, ',', '.') }}</span>
                                </div>
                            @else
                                <span class="text-orange-500 font-bold text-xl">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                            @endif
                        </div>
                        @auth
                        <form action="{{ route('cart.add') }}" method="POST" class="inline">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" class="bg-gray-100 hover:bg-orange-500 hover:text-white text-gray-600 p-2 rounded-full transition-all">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                </svg>
                            </button>
                        </form>
                        @else
                        <a href="{{ route('login') }}" class="bg-gray-100 hover:bg-orange-500 hover:text-white text-gray-600 px-4 py-2 rounded-full text-xs font-medium transition-all">
                            Login
                        </a>
                        @endauth
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-full text-center py-12">
                <p class="text-gray-500 text-lg">No products found</p>
            </div>
            @endforelse
        </div>
    </section>

    <!-- ==================== SECTION: FOOTER ==================== -->
    <footer class="container mx-auto px-6 py-8 mt-16">
        <div class="text-center text-gray-600">
            <p>&copy; 2025 Groceria Juice Bar. All rights reserved.</p>
        </div>
    </footer>

    <!-- ==================== JAVASCRIPT: SEARCH FUNCTIONALITY ==================== -->
    <!-- Live search filtering produk berdasarkan nama -->
    <script>
        // Ambil element DOM yang dibutuhkan
        const searchInput = document.getElementById('searchInput');
        const productsGrid = document.getElementById('productsGrid');
        const productCards = document.querySelectorAll('.product-card');

        // Event listener untuk input search
        searchInput.addEventListener('input', (e) => {
            const searchTerm = e.target.value.toLowerCase();

            // Loop setiap product card
            productCards.forEach(card => {
                // Ambil nama produk dari data attribute
                const productName = card.getAttribute('data-name');
                
                // Cek apakah nama produk mengandung search term
                if (productName.includes(searchTerm)) {
                    card.style.display = 'block';  // Tampilkan card
                } else {
                    card.style.display = 'none';   // Sembunyikan card
                }
            });
        });
    </script>

</body>
</html>
