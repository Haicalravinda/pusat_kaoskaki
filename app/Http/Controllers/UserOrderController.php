<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;

class UserOrderController extends Controller
{
    /**
     * Halaman daftar pesanan user yang login.
     */
    public function index()
    {
        $orders = Order::where('user_id', Auth::id())
            ->with('items.product')
            ->latest()
            ->get();

        $cartRecords = \App\Models\Cart::where('user_id', Auth::id())->with('product')->get();
        $cart = [];
        foreach ($cartRecords as $record) {
            $cart[$record->id] = [
                'id' => $record->id,
                'product_id' => $record->product_id,
                'name' => $record->product->name,
                'price' => $record->product->price,
                'size' => $record->size,
                'quantity' => $record->quantity,
                'image' => $record->product->image,
                'notes' => $record->notes,
            ];
        }

        return view('pages.my-orders', compact('orders', 'cart'));
    }

    /**
     * Detail satu pesanan.
     */
    public function show(Order $order)
    {
        // Pastikan pesanan milik user yang login
        abort_if($order->user_id !== Auth::id(), 403);

        $order->load('items.product');
        return view('pages.order-detail', compact('order'));
    }

    /**
     * Ambil notifikasi user (untuk navbar bell icon) — JSON response.
     */
    public function getNotifications()
    {
        $user = Auth::user();

        $notifications = $user->notifications()
            ->latest()
            ->take(15)
            ->get()
            ->map(function ($notif) {
                $data = $notif->data;
                return [
                    'id'         => $notif->id,
                    'title'      => $data['title']   ?? 'Notifikasi',
                    'message'    => $data['message']  ?? '',
                    'status'     => $data['status']   ?? '',
                    'order_id'   => $data['order_id'] ?? null,
                    'read'       => !is_null($notif->read_at),
                    'created_at' => $notif->created_at->diffForHumans(),
                ];
            });

        $unreadCount = $user->unreadNotifications()->count();

        return response()->json([
            'notifications' => $notifications,
            'unread_count'  => $unreadCount,
        ]);
    }

    /**
     * Tandai semua notifikasi sebagai sudah dibaca.
     */
    public function markAllRead()
    {
        Auth::user()->unreadNotifications->markAsRead();
        return response()->json(['success' => true]);
    }

    /**
     * Tandai satu notifikasi sebagai sudah dibaca.
     */
    public function markRead($id)
    {
        $notif = Auth::user()->notifications()->find($id);
        if ($notif) {
            $notif->markAsRead();
        }
        return response()->json(['success' => true]);
    }

    /**
     * Cetak/Unduh struk dalam bentuk PDF/Print.
     */
    public function receipt(Order $order)
    {
        // Pastikan pesanan milik user yang login, dan statusnya completed & paid
        abort_if($order->user_id !== Auth::id(), 403);
        abort_if($order->status !== 'completed' || $order->payment_status !== 'paid', 404);

        $order->load(['items.product', 'cabang']);
        return view('pages.receipt', compact('order'));
    }
}
