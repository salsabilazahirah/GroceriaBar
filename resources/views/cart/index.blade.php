<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - Groceria</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        * { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-gray-50">

    <!-- Header -->
    <header class="bg-white shadow-md sticky top-0 z-40">
        <div class="container mx-auto px-6 py-4 flex items-center justify-between">
            <a href="{{ route('home') }}" class="text-2xl font-bold text-orange-500">🛒 Groceria</a>
            
            <nav class="hidden md:flex gap-6">
                <a href="{{ route('home') }}" class="text-gray-700 hover:text-orange-500 font-medium transition">Home</a>
                <a href="{{ route('cart') }}" class="text-orange-500 font-semibold">Cart</a>
                <a href="{{ route('my-orders') }}" class="text-gray-700 hover:text-orange-500 font-medium transition">My Orders</a>
            </nav>

            <div class="flex items-center gap-3">
                <span class="text-gray-700 font-medium">{{ Auth::user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-gray-600 hover:text-red-500">Logout</button>
                </form>
            </div>
        </div>
    </header>

    <div class="container mx-auto px-6 py-12">
        <h1 class="text-4xl font-bold text-gray-800 mb-8">Shopping Cart</h1>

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

        @if(empty($cart))
        <div class="bg-white rounded-xl shadow-sm p-12 text-center">
            <svg class="w-24 h-24 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
            </svg>
            <h3 class="text-xl font-semibold text-gray-700 mb-2">Your cart is empty</h3>
            <p class="text-gray-500 mb-6">Start adding some juice to your cart!</p>
            <a href="{{ route('home') }}" class="inline-block bg-gradient-to-r from-orange-500 to-red-500 text-white px-8 py-3 rounded-lg font-semibold hover:shadow-xl transition">
                Continue Shopping
            </a>
        </div>
        @else
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Cart Items -->
            <div class="lg:col-span-2 space-y-4">
                @foreach($cart as $id => $item)
                <div class="bg-white rounded-xl shadow-sm p-6 flex items-center gap-6">
                    <div class="w-24 h-24 bg-gray-100 rounded-lg flex items-center justify-center">
                        @if($item['image'])
                            <img src="{{ asset('storage/' . $item['image']) }}" alt="{{ $item['name'] }}" class="w-full h-full object-cover rounded-lg">
                        @else
                            <span class="text-4xl">🧃</span>
                        @endif
                    </div>

                    <div class="flex-1">
                        <h3 class="font-semibold text-gray-800 text-lg mb-1">{{ $item['name'] }}</h3>
                        <div class="flex items-center gap-2">
                            <span class="text-orange-500 font-bold text-lg">Rp {{ number_format($item['price'], 0, ',', '.') }}</span>
                            @if($item['discount'] > 0)
                                <span class="text-gray-400 line-through text-sm">Rp {{ number_format($item['original_price'], 0, ',', '.') }}</span>
                                <span class="bg-red-100 text-red-600 px-2 py-1 rounded text-xs font-semibold">-{{ $item['discount'] }}%</span>
                            @endif
                        </div>
                    </div>

                    <!-- Quantity -->
                    <div class="flex items-center gap-3">
                        <form action="{{ route('cart.update', $id) }}" method="POST" class="flex items-center gap-2">
                            @csrf
                            @method('PUT')
                            <button type="submit" name="quantity" value="{{ max(1, $item['quantity'] - 1) }}" class="w-8 h-8 bg-gray-200 rounded-full hover:bg-gray-300 flex items-center justify-center font-bold">-</button>
                            <span class="w-12 text-center font-semibold">{{ $item['quantity'] }}</span>
                            <button type="submit" name="quantity" value="{{ $item['quantity'] + 1 }}" class="w-8 h-8 bg-gray-200 rounded-full hover:bg-gray-300 flex items-center justify-center font-bold">+</button>
                        </form>
                    </div>

                    <!-- Subtotal -->
                    <div class="text-right">
                        <p class="text-gray-500 text-sm">Subtotal</p>
                        <p class="font-bold text-gray-800 text-lg">Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}</p>
                    </div>

                    <!-- Remove -->
                    <form action="{{ route('cart.remove', $id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-500 hover:text-red-700">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                        </button>
                    </form>
                </div>
                @endforeach
            </div>

            <!-- Order Summary -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl shadow-sm p-6 sticky top-24">
                    <h3 class="text-xl font-bold text-gray-800 mb-4">Order Summary</h3>
                    
                    <div class="space-y-3 mb-6">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Items</span>
                            <span class="font-semibold">{{ count($cart) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Subtotal</span>
                            <span class="font-semibold">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                        <div class="border-t pt-3 flex justify-between items-center">
                            <span class="text-lg font-bold text-gray-800">Total</span>
                            <span class="text-2xl font-bold text-orange-500">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <a href="{{ route('checkout') }}" class="block w-full bg-gradient-to-r from-orange-500 to-red-500 text-white py-3 rounded-lg font-semibold text-center shadow-lg hover:shadow-xl transition">
                        Proceed to Checkout
                    </a>

                    <a href="{{ route('home') }}" class="block w-full text-center text-gray-600 hover:text-gray-800 mt-4">
                        ← Continue Shopping
                    </a>
                </div>
            </div>
        </div>
        @endif
    </div>

</body>
</html>
