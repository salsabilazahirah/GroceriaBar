<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Success - Groceria</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        * { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-gray-50">

    <div class="container mx-auto px-6 py-12">
        <!-- Success Icon -->
        <div class="max-w-2xl mx-auto text-center mb-8">
            <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
                <svg class="w-12 h-12 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
            </div>
            <h1 class="text-4xl font-bold text-gray-800 mb-3">Order Placed Successfully!</h1>
            <p class="text-gray-600 text-lg">Thank you for your order. We'll start processing it right away.</p>
        </div>

        <!-- Order Details -->
        <div class="max-w-3xl mx-auto bg-white rounded-xl shadow-sm p-8">
            <div class="mb-6 pb-6 border-b">
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <p class="text-sm text-gray-500 mb-1">Order Number</p>
                        <p class="text-2xl font-bold text-orange-500">{{ $order->order_number }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm text-gray-500 mb-1">Order Date</p>
                        <p class="text-lg font-semibold text-gray-800">{{ $order->created_at->format('d M Y, H:i') }}</p>
                    </div>
                </div>
            </div>

            <!-- Order Items -->
            <div class="mb-6">
                <h3 class="font-bold text-gray-800 text-xl mb-4">Order Items</h3>
                <div class="space-y-3">
                    @foreach($order->orderItems as $item)
                    <div class="flex items-center gap-4 py-3 border-b">
                        <div class="w-16 h-16 bg-gray-100 rounded flex items-center justify-center text-3xl">
                            🧃
                        </div>
                        <div class="flex-1">
                            <p class="font-semibold text-gray-800">{{ $item->product->name }}</p>
                            <p class="text-sm text-gray-500">Quantity: {{ $item->quantity }}</p>
                        </div>
                        <p class="font-bold text-gray-800">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</p>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Shipping & Payment Info -->
            <div class="mb-6 pb-6 border-b grid grid-cols-2 gap-6">
                <div>
                    <h4 class="font-semibold text-gray-800 mb-2">Shipping Address</h4>
                    <p class="text-gray-600 whitespace-pre-line">{{ $order->shipping_address }}</p>
                </div>
                <div>
                    <h4 class="font-semibold text-gray-800 mb-2">Payment Method</h4>
                    <p class="text-gray-600 capitalize">{{ str_replace('_', ' ', $order->payment_method) }}</p>
                    
                    @if($order->notes)
                    <h4 class="font-semibold text-gray-800 mb-2 mt-4">Notes</h4>
                    <p class="text-gray-600 italic">{{ $order->notes }}</p>
                    @endif
                </div>
            </div>

            <!-- Total -->
            <div class="flex justify-between items-center mb-8">
                <span class="text-xl font-bold text-gray-800">Total Amount</span>
                <span class="text-3xl font-bold text-orange-500">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
            </div>

            <!-- Actions -->
            <div class="flex gap-4">
                <a href="{{ route('my-orders') }}" class="flex-1 bg-gradient-to-r from-orange-500 to-red-500 text-white py-3 rounded-lg font-semibold text-center shadow-lg hover:shadow-xl transition">
                    View My Orders
                </a>
                <a href="{{ route('home') }}" class="flex-1 bg-gray-200 text-gray-700 py-3 rounded-lg font-semibold text-center hover:bg-gray-300 transition">
                    Continue Shopping
                </a>
            </div>
        </div>
    </div>

</body>
</html>
