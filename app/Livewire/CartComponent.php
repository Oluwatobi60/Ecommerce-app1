<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class CartComponent extends Component
{
    // Cart contents
   public $cart = [];

   // Total price of items in the cart
    public $total = 0;

    // Initialize cart from session on component mount
    public function mount()

    {

        $this->cart = session()->get('cart', []);

        $this->calculateTotal();

    }

    // Remove product from cart
    public function removeFromCart($productId)

    {

        // Check if product exists in cart before removing
        if (isset($this->cart[$productId])) {

            // Remove product from cart array
            unset($this->cart[$productId]);

            // Update session cart
            session()->put('cart', $this->cart);

            // Recalculate total price
            $this->calculateTotal();

            session()->flash('message', 'Product removed from cart.');

        }

    }

    // Update product quantity in cart
    public function updateQuantity($productId, $quantity)

    {

        // Check if product exists in cart and quantity is valid
        if (isset($this->cart[$productId]) && $quantity > 0) {

            // Update quantity
            $this->cart[$productId]['quantity'] = $quantity;

            // Update session cart
            session()->put('cart', $this->cart);

            // Recalculate total price
            $this->calculateTotal();

            session()->flash('message', 'Cart updated successfully.');

        }

    }

    // Confirm the order and save to database
    public function confirmOrder()

{

    // Ensure cart is not empty
    if (empty($this->cart)) {

        session()->flash('error', 'Cart is empty. Add products to confirm an order.');

        return;

    }

    // Save each cart item as an order
    $orderTotal = 0;

    // Calculate total price for the order
    foreach ($this->cart as $productId => $item) {

        $productTotal = $item['price'] * $item['quantity'];

        $orderTotal += $productTotal;

        Order::create([

            'product_id' => $productId,

            'user_id' => Auth::id(),

            'quantity' => $item['quantity'],

            'price_per_item' => $item['price'],

            'total_price' => $productTotal,

            'status' => 'pending',

        ]);

    }

    // Clear the cart after confirming the order

    session()->forget('cart');

    $this->cart = [];

    $this->total = 0;

    session()->flash('message', "Order placed successfully! Your total is $orderTotal. We will notify you once it is approved.");

}

    public function calculateTotal()

    {

        $this->total = array_reduce($this->cart, function ($carry, $item) {

            return $carry + ($item['price'] * $item['quantity']);

        }, 0);

    }

    public function render()

    {

        return view('livewire.cart-component', ['cart' => $this->cart, 'total' => $this->total]);

    }
}
