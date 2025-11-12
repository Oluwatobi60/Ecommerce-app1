<div>
    <div class="container py-5">
        <!-- Page Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="fw-bold mb-2">Shopping Cart</h2>
                        <p class="text-muted mb-0">Review your items and checkout</p>
                    </div>
                    <a href="{{ route('products.browse') }}" class="btn btn-outline-primary">
                        <i class="fas fa-arrow-left me-2"></i>Continue Shopping
                    </a>
                </div>
            </div>
        </div>

        <!-- Success/Error Messages -->
        @if (session()->has('message'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm mb-4" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                <strong>Success!</strong> {{ session('message') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session()->has('error'))
            <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-4" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>
                <strong>Error!</strong> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (empty($cart))
            <!-- Empty Cart State -->
            <div class="row">
                <div class="col-12">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center py-5">
                            <div class="mb-4">
                                <i class="fas fa-shopping-cart fa-4x text-muted"></i>
                            </div>
                            <h4 class="mb-3">Your Cart is Empty</h4>
                            <p class="text-muted mb-4">Looks like you haven't added any items to your cart yet.</p>
                            <a href="{{ route('products.browse') }}" class="btn btn-primary btn-lg px-5">
                                <i class="fas fa-shopping-bag me-2"></i>Start Shopping
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <!-- Cart Items -->
            <div class="row g-4">
                <!-- Cart Items Column -->
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white border-bottom py-3">
                            <h5 class="mb-0 fw-semibold">
                                <i class="fas fa-shopping-bag me-2 text-primary"></i>
                                Cart Items <span class="badge bg-primary rounded-pill ms-2">{{ count($cart) }}</span>
                            </h5>
                        </div>
                        <div class="card-body p-0">
                            <!-- Cart Items List -->
                            @foreach ($cart as $productId => $item)
                                <div class="cart-item border-bottom p-3 p-md-4">
                                    <div class="row g-3 align-items-center">
                                        <!-- Product Image -->
                                        <div class="col-md-2 col-3">
                                            <div class="bg-light rounded p-2 text-center">
                                                <i class="fas fa-box fa-2x text-primary"></i>
                                            </div>
                                        </div>

                                        <!-- Product Details -->
                                        <div class="col-md-4 col-9">
                                            <h6 class="fw-bold mb-1">{{ $item['title'] }}</h6>
                                            <small class="text-muted">SKU: PRD-{{ str_pad($productId, 5, '0', STR_PAD_LEFT) }}</small>
                                        </div>

                                        <!-- Price -->
                                        <div class="col-md-2 col-4">
                                            <small class="text-muted d-block d-md-none">Price</small>
                                            <span class="fw-semibold">${{ number_format($item['price'], 2) }}</span>
                                        </div>

                                        <!-- Quantity -->
                                        <div class="col-md-2 col-4">
                                            <small class="text-muted d-block d-md-none">Quantity</small>
                                            <div class="input-group input-group-sm" style="max-width: 120px;">
                                                <button 
                                                    class="btn btn-outline-secondary" 
                                                    type="button"
                                                    wire:click="updateQuantity({{ $productId }}, {{ max(1, $item['quantity'] - 1) }})"
                                                >
                                                    <i class="fas fa-minus"></i>
                                                </button>
                                                <input 
                                                    type="number" 
                                                    class="form-control text-center" 
                                                    wire:model.lazy="cart.{{ $productId }}.quantity"
                                                    min="1"
                                                    wire:change="updateQuantity({{ $productId }}, $event.target.value)"
                                                >
                                                <button 
                                                    class="btn btn-outline-secondary" 
                                                    type="button"
                                                    wire:click="updateQuantity({{ $productId }}, {{ $item['quantity'] + 1 }})"
                                                >
                                                    <i class="fas fa-plus"></i>
                                                </button>
                                            </div>
                                        </div>

                                        <!-- Total -->
                                        <div class="col-md-2 col-4">
                                            <small class="text-muted d-block d-md-none">Total</small>
                                            <h6 class="mb-0 text-success fw-bold">
                                                ${{ number_format($item['price'] * $item['quantity'], 2) }}
                                            </h6>
                                        </div>

                                        <!-- Remove Button -->
                                        <div class="col-12">
                                            <button 
                                                wire:click="removeFromCart({{ $productId }})"
                                                class="btn btn-sm btn-outline-danger"
                                            >
                                                <i class="fas fa-trash me-1"></i>Remove
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Continue Shopping Button (Mobile) -->
                    <div class="d-lg-none mb-4">
                        <a href="{{ route('products.browse') }}" class="btn btn-outline-secondary w-100">
                            <i class="fas fa-arrow-left me-2"></i>Continue Shopping
                        </a>
                    </div>
                </div>

                <!-- Order Summary Column -->
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm sticky-top" style="top: 20px;">
                        <div class="card-header bg-primary text-white py-3">
                            <h5 class="mb-0 fw-semibold">
                                <i class="fas fa-calculator me-2"></i>Order Summary
                            </h5>
                        </div>
                        <div class="card-body p-4">
                            <!-- Subtotal -->
                            <div class="d-flex justify-content-between mb-3">
                                <span class="text-muted">Subtotal</span>
                                <span class="fw-semibold">${{ number_format($total, 2) }}</span>
                            </div>

                            <!-- Shipping -->
                            <div class="d-flex justify-content-between mb-3">
                                <span class="text-muted">Shipping</span>
                                <span class="text-success fw-semibold">Free</span>
                            </div>

                            <!-- Tax -->
                          {{--   <div class="d-flex justify-content-between mb-3">
                                <span class="text-muted">Tax (10%)</span>
                                <span class="fw-semibold">${{ number_format($total * 0.1, 2) }}</span>
                            </div> --}}

                            <hr class="my-3">

                            <!-- Total -->
                            <div class="d-flex justify-content-between mb-4">
                                <h5 class="mb-0 fw-bold">Total</h5>
                                <h5 class="mb-0 fw-bold text-success">
                                    ${{ number_format($total , 2) }}
                                </h5>
                            </div>

                            <!-- Checkout Button -->
                            <button 
                                wire:click="confirmOrder" 
                                class="btn btn-success btn-lg w-100 mb-3"
                            >
                                <i class="fas fa-check-circle me-2"></i>Confirm Order
                            </button>

                            <!-- Additional Info -->
                            <div class="alert alert-light border mb-0">
                                <small>
                                    <i class="fas fa-shield-alt text-primary me-2"></i>
                                    <strong>Secure Checkout</strong><br>
                                    Your payment information is protected
                                </small>
                            </div>
                        </div>

                        <!-- Promo Code Section -->
                        <div class="card-footer bg-light border-top">
                            <div class="mb-2">
                                <small class="text-muted fw-semibold">Have a promo code?</small>
                            </div>
                            <div class="input-group input-group-sm">
                                <input type="text" class="form-control" placeholder="Enter code">
                                <button class="btn btn-outline-secondary" type="button">
                                    Apply
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Benefits Cards -->
                    <div class="mt-4">
                        <div class="card border-0 bg-light mb-2">
                            <div class="card-body p-3">
                                <small>
                                    <i class="fas fa-truck text-primary me-2"></i>
                                    <strong>Free Shipping</strong> on orders over $50
                                </small>
                            </div>
                        </div>
                        <div class="card border-0 bg-light mb-2">
                            <div class="card-body p-3">
                                <small>
                                    <i class="fas fa-undo text-success me-2"></i>
                                    <strong>30-Day Returns</strong> hassle-free
                                </small>
                            </div>
                        </div>
                        <div class="card border-0 bg-light">
                            <div class="card-body p-3">
                                <small>
                                    <i class="fas fa-headset text-info me-2"></i>
                                    <strong>24/7 Support</strong> we're here to help
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>

   
</div>