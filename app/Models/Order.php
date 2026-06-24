<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'cabang_id', 'size', 'customer_name', 'customer_phone', 'customer_address',
        'total_price', 'status', 'payment_status', 'payment_method',
        'midtrans_transaction_id', 'snap_token', 'notes'
    ];

    protected $casts = [
        'total_price' => 'decimal:2',
    ];

    protected static function booted()
    {
        static::updated(function ($order) {
            // Check if status changed
            if ($order->isDirty('status')) {
                $statusLabel = $order->status_label;
                $message = match($order->status) {
                    'pending'    => 'Pesanan Anda #' . $order->id . ' sedang menunggu konfirmasi pembayaran.',
                    'processing' => 'Pesanan Anda #' . $order->id . ' sedang diproses dan dikemas di gudang kami.',
                    'shipped'    => 'Pesanan Anda #' . $order->id . ' telah dikirim! Kurir sedang mengantarkan pesanan ke alamat Anda.',
                    'completed'  => 'Pesanan Anda #' . $order->id . ' telah selesai diterima. Terima kasih telah berbelanja!',
                    'cancelled'  => 'Pesanan Anda #' . $order->id . ' telah dibatalkan.',
                    default      => 'Status pesanan Anda #' . $order->id . ' diperbarui menjadi: ' . $statusLabel,
                };

                if ($order->user) {
                    $order->user->notify(new \App\Notifications\OrderStatusNotification(
                        $order,
                        'Status Pesanan Diperbarui',
                        $message
                    ));
                }
            }

            // Check if payment_status changed
            if ($order->isDirty('payment_status')) {
                if ($order->payment_status === 'paid' && $order->getOriginal('payment_status') !== 'paid') {
                    // Decrement stock for each item in the order
                    foreach ($order->items as $item) {
                        $product = $item->product;
                        if ($product) {
                            $product->decrement('stock', $item->quantity);
                        }
                    }

                    $message = 'Pembayaran untuk pesanan #' . $order->id . ' telah kami terima secara lunas. Terima kasih!';
                    if ($order->user) {
                        $order->user->notify(new \App\Notifications\OrderStatusNotification(
                            $order,
                            'Pembayaran Diterima',
                            $message
                        ));
                    }
                }
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function cabang()
    {
        return $this->belongsTo(Cabang::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Get human-readable status label.
     */
    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'pending'    => 'Menunggu Konfirmasi',
            'processing' => 'Sedang Diproses',
            'shipped'    => 'Sedang Dikirim',
            'completed'  => 'Selesai',
            'cancelled'  => 'Dibatalkan',
            default      => ucfirst($this->status),
        };
    }

    /**
     * Get human-readable payment status label.
     */
    public function getPaymentStatusLabelAttribute(): string
    {
        return match($this->payment_status) {
            'unpaid'  => 'Belum Dibayar',
            'paid'    => 'Sudah Dibayar',
            'failed'  => 'Gagal',
            'expired' => 'Kedaluwarsa',
            default   => ucfirst($this->payment_status),
        };
    }
}
