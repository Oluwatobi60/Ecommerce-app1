<?php

namespace App\Livewire;

use App\Models\Order;
use Livewire\Component;
use App\Mail\OrderApprovedMail;
use Illuminate\Support\Facades\Mail;

class OrderManagementComponent extends Component
{

    // Approve an order and send notification email to the user
    public function approveOrder($orderId)

    {

        // Retrieve the order with related user and product information
        $order = Order::with(['user', 'product'])->find($orderId);

        // Update order status to 'approved' and send email notification
    if ($order) {

        $order->update(['status' => 'approved']);

        // Send the email

        Mail::to($order->user->email)->send(new OrderApprovedMail($order));

        session()->flash('message', "Order #{$order->id} approved successfully, and the user has been notified.");

    } else {

        session()->flash('error', "Order #{$orderId} not found.");

    }

    }

    // Cancel an order
    public function cancelOrder($orderId)

    {

        $order = Order::find($orderId);

        $order->update(['status' => 'cancelled']);

        session()->flash('message', 'Order cancelled successfully!');

    }

    public function render()

    {

        return view('livewire.order-management-component', ['orders' => Order::with('product', 'user')->get()])->layout('components.layouts.admin');

    }
}
