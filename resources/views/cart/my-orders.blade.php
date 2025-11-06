<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders - Groceria</title>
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
                <a href="{{ route('cart') }}" class="text-gray-700 hover:text-orange-500 font-medium transition">Cart</a>
                <a href="{{ route('my-orders') }}" class="text-orange-500 font-semibold">My Orders</a>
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
        <h1 class="text-4xl font-bold text-gray-800 mb-8">My Orders</h1>

        @if($orders->isEmpty())
        <div class="bg-white rounded-xl shadow-sm p-12 text-center">
            <svg class="w-24 h-24 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
            </svg>
            <h3 class="text-xl font-semibold text-gray-700 mb-2">No orders yet</h3>
            <p class="text-gray-500 mb-6">Start shopping and your orders will appear here</p>
            <a href="{{ route('home') }}" class="inline-block bg-gradient-to-r from-orange-500 to-red-500 text-white px-8 py-3 rounded-lg font-semibold hover:shadow-xl transition">
                Start Shopping
            </a>
        </div>
        @else
        <div class="space-y-6">
            @foreach($orders as $order)
            <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                <!-- Order Header -->
                <div class="bg-gray-50 px-6 py-4 border-b flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">Order Number</p>
                        <p class="font-bold text-gray-800">{{ $order->order_number }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Order Date</p>
                        <p class="font-semibold text-gray-800">{{ $order->created_at->format('d M Y, H:i') }}</p>
                    </div>
                    <div class="text-center">
                        <p class="text-sm text-gray-500">Status</p>
                        @php
                            $statusColors = [
                                'pending' => 'bg-yellow-100 text-yellow-800',
                                'processing' => 'bg-blue-100 text-blue-800',
                                'shipped' => 'bg-purple-100 text-purple-800',
                                'completed' => 'bg-green-100 text-green-800',
                                'cancelled' => 'bg-red-100 text-red-800'
                            ];
                        @endphp
                        <span class="px-4 py-2 rounded-full text-sm font-semibold {{ $statusColors[$order->status] ?? 'bg-gray-100 text-gray-800' }}">
                            {{ ucfirst($order->status) }}
                        </span>
                    </div>
                    <div class="text-right">
                        <p class="text-sm text-gray-500">Total</p>
                        <p class="font-bold text-orange-500 text-lg">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                    </div>
                </div>

                <!-- Order Items -->
                <div class="p-6">
                    <h4 class="font-semibold text-gray-800 mb-4">Order Items:</h4>
                    <div class="space-y-3">
                        @foreach($order->orderItems as $item)
                        <div class="flex items-center gap-4">
                            <div class="w-16 h-16 bg-gray-100 rounded flex items-center justify-center text-3xl">
                                🧃
                            </div>
                            <div class="flex-1">
                                <p class="font-semibold text-gray-800">{{ $item->product->name }}</p>
                                <p class="text-sm text-gray-500">Qty: {{ $item->quantity }} × Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                            </div>
                            <p class="font-bold text-gray-800">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</p>
                        </div>
                        @endforeach
                    </div>

                    <!-- Shipping Info -->
                    <div class="mt-6 pt-6 border-t grid grid-cols-2 gap-6">
                        <div>
                            <p class="text-sm text-gray-500 mb-1">Shipping Address:</p>
                            <p class="text-gray-800 whitespace-pre-line">{{ $order->shipping_address }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 mb-1">Payment Method:</p>
                            <p class="text-gray-800 font-semibold capitalize">{{ str_replace('_', ' ', $order->payment_method) }}</p>
                            
                            <p class="text-sm text-gray-500 mb-1 mt-3">Payment Status:</p>
                            @php
                                $paymentColors = [
                                    'pending' => 'bg-yellow-100 text-yellow-800',
                                    'paid' => 'bg-green-100 text-green-800',
                                    'failed' => 'bg-red-100 text-red-800',
                                    'refunded' => 'bg-gray-100 text-gray-800'
                                ];
                            @endphp
                            <span class="inline-block px-3 py-1 rounded-full text-sm font-semibold {{ $paymentColors[$order->payment_status] ?? 'bg-gray-100 text-gray-800' }}">
                                {{ ucfirst($order->payment_status) }}
                            </span>
                        </div>
                    </div>

                    @if($order->notes)
                    <div class="mt-4">
                        <p class="text-sm text-gray-500 mb-1">Notes:</p>
                        <p class="text-gray-800 italic">{{ $order->notes }}</p>
                    </div>
                    @endif
                </div>
            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        @if($orders->hasPages())
        <div class="mt-8">
            {{ $orders->links() }}
        </div>
        @endif
        @endif
    </div>

</body>
</html>
