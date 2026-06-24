<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Cabang;
use App\Models\Cart;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CartController extends Controller
{
    public function addToCart(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'size' => 'nullable|string|max:30',
            'notes' => 'nullable|string',
        ]);

        $productId = $request->product_id;
        $quantity = $request->quantity;
        $size = $request->size;
        $notes = $request->notes;

        $product = Product::findOrFail($productId);

        if ($product->stock < $quantity) {
            return response()->json([
                'success' => false,
                'message' => 'Maaf, stok produk tidak mencukupi. Sisa stok: ' . $product->stock
            ], 422);
        }

        $cartItem = Cart::where('user_id', Auth::id())
            ->where('product_id', $productId)
            ->where('size', $size)
            ->first();

        if ($cartItem) {
            if ($product->stock < ($cartItem->quantity + $quantity)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Maaf, total jumlah di keranjang melebihi stok yang tersedia. Sisa stok: ' . $product->stock
                ], 422);
            }
            $cartItem->quantity += $quantity;
            if ($notes) {
                $cartItem->notes = $notes;
            }
            $cartItem->save();
        } else {
            Cart::create([
                'user_id' => Auth::id(),
                'product_id' => $productId,
                'size' => $size,
                'quantity' => $quantity,
                'notes' => $notes,
            ]);
        }

        $cartCount = Cart::where('user_id', Auth::id())->count();

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil ditambahkan ke keranjang!',
            'cart_count' => $cartCount
        ]);
    }

    public function updateCart(Request $request)
    {
        $request->validate([
            'cart_id' => 'required|exists:carts,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $cartId = $request->cart_id;
        $quantity = $request->quantity;

        $cartItem = Cart::where('user_id', Auth::id())
            ->findOrFail($cartId);

        $product = $cartItem->product;

        if ($product->stock < $quantity) {
            return response()->json([
                'success' => false,
                'message' => 'Maaf, stok produk tidak mencukupi. Sisa stok: ' . $product->stock
            ], 422);
        }

        $cartItem->quantity = $quantity;
        $cartItem->save();

        return response()->json([
            'success' => true,
            'message' => 'Keranjang berhasil diperbarui!',
            'total_price' => $this->getCartTotal()
        ]);
    }

    public function removeFromCart($cartId)
    {
        Cart::where('user_id', Auth::id())
            ->where('id', $cartId)
            ->delete();

        $cartCount = Cart::where('user_id', Auth::id())->count();

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil dihapus dari keranjang!',
            'total_price' => $this->getCartTotal(),
            'cart_count' => $cartCount
        ]);
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'customer_address' => 'required|string',
            'notes' => 'nullable|string',
        ]);

        $cartItems = Cart::where('user_id', Auth::id())->with('product')->get();

        if ($cartItems->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Keranjang belanja Anda kosong!'
            ], 422);
        }

        foreach ($cartItems as $item) {
            if ($item->product->stock < $item->quantity) {
                return response()->json([
                    'success' => false,
                    'message' => 'Stok produk ' . $item->product->name . ' tidak mencukupi!'
                ], 422);
            }
        }

        $totalPrice = $this->getCartTotal();

        $cabang = Cabang::where('status', 'available')->first() ?? Cabang::first();
        if (!$cabang) {
            return response()->json([
                'success' => false,
                'message' => 'Maaf, tidak ada cabang operasional yang tersedia saat ini.'
            ], 422);
        }

        $orderSizes = $cartItems->pluck('size')->filter()->unique()->implode(', ');

        $order = Order::create([
            'user_id' => Auth::id(),
            'cabang_id' => $cabang->id,
            'size' => substr($orderSizes, 0, 30) ?: null,
            'customer_name' => $request->customer_name,
            'customer_phone' => $request->customer_phone,
            'customer_address' => $request->customer_address,
            'total_price' => $totalPrice,
            'status' => 'pending',
            'payment_status' => 'unpaid',
            'payment_method' => 'Midtrans',
            'notes' => $request->customer_address . ' | Catatan: ' . ($request->notes ?? '-'),
        ]);

        foreach ($cartItems as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item->product_id,
                'size' => $item->size,
                'quantity' => $item->quantity,
                'price' => $item->product->price,
                'notes' => $item->notes,
            ]);
        }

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

        $isDummyKey = ($serverKey === 'SB-Mid-server-x-y-z' || empty($serverKey));

        if (!$isDummyKey) {
            try {
                $itemDetails = [];
                foreach ($cartItems as $item) {
                    $itemDetails[] = [
                        'id' => (string) $item->product_id,
                        'price' => (int) $item->product->price,
                        'quantity' => (int) $item->quantity,
                        'name' => substr($item->product->name, 0, 50),
                    ];
                }

                $payload = [
                    'transaction_details' => [
                        'order_id' => 'SDM-' . $order->id . '-' . time(),
                        'gross_amount' => (int) $totalPrice,
                    ],
                    'item_details' => $itemDetails,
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

                    Cart::where('user_id', Auth::id())->delete();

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

        $mockToken = 'MOCK-SNAP-TOKEN-' . uniqid();
        $order->update([
            'snap_token' => $mockToken,
        ]);

        Cart::where('user_id', Auth::id())->delete();

        return response()->json([
            'success' => true,
            'is_mock' => true,
            'snap_token' => $mockToken,
            'order_id' => $order->id,
            'total_price' => $totalPrice,
            'customer_name' => $request->customer_name,
        ]);
    }

    private function getCartTotal()
    {
        $cartItems = Cart::where('user_id', Auth::id())->with('product')->get();
        $total = 0;
        foreach ($cartItems as $item) {
            $total += $item->product->price * $item->quantity;
        }
        return $total;
    }
}
