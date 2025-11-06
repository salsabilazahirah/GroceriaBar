<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Groceria</title>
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
            <h2 class="text-xl font-semibold text-gray-700">Checkout</h2>
        </div>
    </header>

    <div class="container mx-auto px-6 py-12">
        <!-- Back Button -->
        <div class="mb-6">
            <a href="{{ route('cart') }}" class="inline-flex items-center gap-2 text-gray-600 hover:text-orange-500 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                <span class="font-semibold">Back to Cart</span>
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Checkout Form -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-xl shadow-sm p-8">
                    <h2 class="text-2xl font-bold text-gray-800 mb-6">Shipping Information</h2>

                    @if($errors->any())
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6">
                        <ul class="list-disc list-inside">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <form action="{{ route('checkout.process') }}" method="POST">
                        @csrf

                        <!-- Shipping Address -->
                        <div class="mb-6">
                            <label class="block text-gray-700 font-semibold mb-2">Shipping Address *</label>
                            <textarea name="shipping_address" rows="4" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-orange-500"
                                placeholder="Street address, City, Province, Postal Code">{{ old('shipping_address') }}</textarea>
                        </div>

                        <!-- Payment Method -->
                        <div class="mb-6">
                            <label class="block text-gray-700 font-semibold mb-3">Payment Method *</label>
                            <div class="space-y-3">
                                <label class="flex items-center p-4 border border-gray-300 rounded-lg cursor-pointer hover:border-orange-500 transition">
                                    <input type="radio" name="payment_method" value="cod" checked class="mr-3">
                                    <div>
                                        <p class="font-semibold text-gray-800">Cash on Delivery (COD)</p>
                                        <p class="text-sm text-gray-500">Pay when you receive your order</p>
                                    </div>
                                </label>
                                <label class="flex items-center p-4 border border-gray-300 rounded-lg cursor-pointer hover:border-orange-500 transition">
                                    <input type="radio" name="payment_method" value="transfer" class="mr-3">
                                    <div>
                                        <p class="font-semibold text-gray-800">Bank Transfer</p>
                                        <p class="text-sm text-gray-500">Transfer to our bank account</p>
                                    </div>
                                </label>
                                <label class="flex items-center p-4 border border-gray-300 rounded-lg cursor-pointer hover:border-orange-500 transition">
                                    <input type="radio" name="payment_method" value="ewallet" class="mr-3">
                                    <div>
                                        <p class="font-semibold text-gray-800">E-Wallet</p>
                                        <p class="text-sm text-gray-500">GoPay, OVO, DANA, etc.</p>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <!-- Notes -->
                        <div class="mb-6">
                            <label class="block text-gray-700 font-semibold mb-2">Order Notes (Optional)</label>
                            <textarea name="notes" rows="3"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-orange-500"
                                placeholder="Any special instructions for your order?">{{ old('notes') }}</textarea>
                        </div>

                        <button type="submit" class="w-full bg-gradient-to-r from-orange-500 to-red-500 text-white py-4 rounded-lg font-bold text-lg shadow-lg hover:shadow-xl transition">
                            Place Order
                        </button>
                    </form>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl shadow-sm p-6 sticky top-24">
                    <h3 class="text-xl font-bold text-gray-800 mb-4">Order Summary</h3>
                    
                    <div class="space-y-3 mb-6 max-h-96 overflow-y-auto">
                        @foreach($cart as $item)
                        <div class="flex items-center gap-3 pb-3 border-b">
                            <div class="w-12 h-12 bg-gray-100 rounded flex items-center justify-center text-2xl">
                                🧃
                            </div>
                            <div class="flex-1">
                                <p class="font-semibold text-gray-800 text-sm">{{ $item['name'] }}</p>
                                <p class="text-gray-500 text-xs">Qty: {{ $item['quantity'] }}</p>
                            </div>
                            <p class="font-bold text-gray-800">Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}</p>
                        </div>
                        @endforeach
                    </div>

                    <div class="space-y-3 pt-4 border-t">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Subtotal</span>
                            <span class="font-semibold">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Shipping</span>
                            <span class="font-semibold text-green-600">FREE</span>
                        </div>
                        <div class="border-t pt-3 flex justify-between items-center">
                            <span class="text-lg font-bold text-gray-800">Total</span>
                            <span class="text-2xl font-bold text-orange-500">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
