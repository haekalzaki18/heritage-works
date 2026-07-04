<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OrderStatusUpdated extends Mailable
{
    use Queueable, SerializesModels;

    public Order $order;
    public string $statusLabel;

    public function __construct(Order $order)
    {
        $this->order = $order;
        $this->statusLabel = Order::STATUSES[$order->status] ?? $order->status;
    }

    public function build()
    {
        return $this
            ->subject("Update Pesanan #{$this->order->id} - {$this->statusLabel} | HeritageWorks")
            ->view('emails.orders.status-updated');
    }
}