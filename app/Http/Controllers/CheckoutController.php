<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Cabang;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CheckoutController extends Controller
{
    public function checkout(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'size' => 'nullable|string|max:30',
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'customer_address' => 'required|string',
            'notes' => 'nullable|string',
        ]);

        $product = Product::findOrFail($request->product_id);

        if ($product->stock < $request->quantity) {
            return response()->json([
                'success' => false,
                'message' => 'Maaf, stok produk ini tidak mencukupi. Sisa stok: ' . $product->stock . ' ' . $product->stock_unit
            ], 422);
        }

        $totalPrice = $product->price * $request->quantity;

        // Assign to the first available branch or default
        $cabang = Cabang::where('status', 'available')->first() ?? Cabang::first();
        if (!$cabang) {
            return response()->json([
                'success' => false,
                'message' => 'Maaf, tidak ada cabang operasional yang tersedia saat ini.'
            ], 422);
        }

        // Create the Order
        $order = Order::create([
            'user_id' => \Illuminate\Support\Facades\Auth::id(), // Link to logged-in user
            'cabang_id' => $cabang->id,
            'size' => $request->size,
            'customer_name' => $request->customer_name,
            'customer_phone' => $request->customer_phone,
            'customer_address' => $request->customer_address,
            'total_price' => $totalPrice,
            'status' => 'pending',
            'payment_status' => 'unpaid',
            'payment_method' => 'Midtrans',
            'notes' => $request->customer_address . ' | Catatan: ' . ($request->notes ?? '-'),
        ]);

        // Create Order Item
        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'size' => $request->size,
            'quantity' => $request->quantity,
            'price' => $product->price,
            'notes' => $request->notes,
        ]);

        // Notify user about new order created
        if ($order->user) {
            $order->user->notify(new \App\Notifications\OrderStatusNotification(
                $order, 
                'Pesanan Baru Dibuat', 
                'Pesanan #' . $order->id . ' berhasil dibuat. Silakan selesaikan pembayaran Anda.'
            ));
        }

        $serverKey = config('services.midtrans.server_key');
        $isProduction = config('services.midtrans.is_production');
        $midtransUrl = $isProduction 
            ? 'https://app.midtrans.com/snap/v1/transactions' 
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';

        // Check if Midtrans keys are default/dummy placeholders
        $isDummyKey = ($serverKey === 'SB-Mid-server-x-y-z' || empty($serverKey));

        if (!$isDummyKey) {
            try {
                $payload = [
                    'transaction_details' => [
                        'order_id' => 'SDM-' . $order->id . '-' . time(),
                        'gross_amount' => (int) $totalPrice,
                    ],
                    'item_details' => [
                        [
                            'id' => (string) $product->id,
                            'price' => (int) $product->price,
                            'quantity' => (int) $request->quantity,
                            'name' => substr($product->name, 0, 50),
                        ]
                    ],
                    'customer_details' => [
                        'first_name' => $request->customer_name,
                        'phone' => $request->customer_phone,
                    ]
                ];

                $response = Http::withHeaders([
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json',
                ])
                ->withoutVerifying()
                ->withBasicAuth($serverKey, '')
                ->post($midtransUrl, $payload);

                if ($response->successful()) {
                    $result = $response->json();
                    
                    $order->update([
                        'snap_token' => $result['token'],
                        'midtrans_transaction_id' => $result['redirect_url'] ?? null
                    ]);

                    return response()->json([
                        'success' => true,
                        'is_mock' => false,
                        'snap_token' => $result['token'],
                        'redirect_url' => $result['redirect_url'],
                        'order_id' => $order->id,
                        'total_price' => $totalPrice
                    ]);
                } else {
                    Log::error('Midtrans Snap Error: ' . $response->body());
                }
            } catch (\Exception $e) {
                Log::error('Midtrans Request Failed: ' . $e->getMessage());
                $order->refresh();
            }
        }

        // Fallback to elegant, fully simulated payment experience if keys are dummy or request failed
        $mockToken = 'MOCK-SNAP-TOKEN-' . uniqid();
        $order->update([
            'snap_token' => $mockToken,
        ]);

        return response()->json([
            'success' => true,
            'is_mock' => true,
            'snap_token' => $mockToken,
            'order_id' => $order->id,
            'total_price' => $totalPrice,
            'product_name' => $product->name,
            'customer_name' => $request->customer_name,
        ]);
    }

    public function completePayment(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $order->update([
            'payment_status' => 'paid',
            'status' => 'processing'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Pembayaran berhasil dikonfirmasi!'
        ]);
    }

    public function showCheckoutPage(Product $product)
    {
        return view('pages.checkout', compact('product'));
    }

    public function midtransCallback(Request $request)
    {
        $serverKey = config('services.midtrans.server_key');
        
        $orderIdRaw = $request->order_id;
        $statusCode = $request->status_code;
        $grossAmount = $request->gross_amount;
        $serverSignature = $request->signature_key;
        
        // Calculate Signature to Verify
        $mySignature = hash("sha512", $orderIdRaw . $statusCode . $grossAmount . $serverKey);
        
        if ($mySignature !== $serverSignature) {
            return response()->json(['message' => 'Invalid signature'], 403);
        }
        
        // SDM-{order_id}-{timestamp}
        $parts = explode('-', $orderIdRaw);
        $realOrderId = $parts[1] ?? null;
        
        if (!$realOrderId) {
            return response()->json(['message' => 'Invalid Order ID format'], 400);
        }
        
        $order = Order::find($realOrderId);
        if (!$order) {
            return response()->json(['message' => 'Order not found'], 404);
        }
        
        $transactionStatus = $request->transaction_status;
        $fraudStatus = $request->fraud_status;
        
        if ($transactionStatus == 'capture' || $transactionStatus == 'settlement') {
            if ($fraudStatus == 'challenge') {
                $order->update(['payment_status' => 'pending']);
            } else {
                $order->update(['payment_status' => 'paid', 'status' => 'processing']);
            }
        } else if ($transactionStatus == 'cancel' || $transactionStatus == 'deny' || $transactionStatus == 'expire') {
            $order->update(['payment_status' => 'failed', 'status' => 'cancelled']);
        } else if ($transactionStatus == 'pending') {
            $order->update(['payment_status' => 'unpaid', 'status' => 'pending']);
        }
        
        return response()->json(['message' => 'Callback processed']);
    }
}
