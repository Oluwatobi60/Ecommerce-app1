<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Product;

class BrowseProductsComponent extends Component
{
    // Add product to cart
   public function addToCart($productId)

    {
// Find the product by ID
        $product = Product::find($productId);

        // Handle case where product is not found
        if (!$product) {

            session()->flash('error', 'Product not found.');

            return;

        }

        // Retrieve existing cart from session or create a new one

        $cart = session()->get('cart', []);
// If product already in cart, increment quantity
        if (isset($cart[$productId])) {

            $cart[$productId]['quantity']++;

        } else {
// Add new product to cart
            $cart[$productId] = [

                'title' => $product->title,

                'price' => $product->price,

                'quantity' => 1,

            ];

        }

        // Save updated cart to session

        session()->put('cart', $cart);

        session()->flash('message', "{$product->title} added to cart.");

    }

    

    public function render()

    {

        return view('livewire.browse-products-component', ['products' => Product::all()]);

    }
}
