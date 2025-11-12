<div>
    <div class="container py-5">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('products.browse') }}" class="text-decoration-none">Home</a></li>
                <li class="breadcrumb-item"><a href="#" class="text-decoration-none">Products</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $product->title }}</li>
            </ol>
        </nav>

        <!-- Success Message -->
        @if (session()->has('message'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm mb-4" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                <strong>Success!</strong> {{ session('message') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Product Details Section -->
        <div class="row g-4">
            <!-- Product Image -->
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-0">
                        <div class="position-relative" style="height: 500px; overflow: hidden;">
                            <img 
                                src="{{ asset('storage/' . $product->image) }}" 
                                alt="{{ $product->title }}" 
                                class="w-100 h-100 object-fit-cover rounded"
                            >
                            <span class="position-absolute top-0 start-0 m-3 badge bg-danger">Hot</span>
                            <span class="position-absolute top-0 end-0 m-3 badge bg-success">In Stock</span>
                        </div>
                    </div>
                </div>

                <!-- Additional Product Info -->
                <div class="card border-0 shadow-sm mt-3">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3">Product Features</h6>
                        <ul class="list-unstyled mb-0">
                            <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>High Quality Materials</li>
                            <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>Fast Shipping Available</li>
                            <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>30-Day Money Back Guarantee</li>
                            <li class="mb-0"><i class="fas fa-check-circle text-success me-2"></i>Customer Support 24/7</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Product Details -->
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <!-- Product Title -->
                        <h1 class="h2 fw-bold mb-3">{{ $product->title }}</h1>

                        <!-- Rating -->
                        <div class="mb-3">
                            <span class="text-warning">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="far fa-star"></i>
                            </span>
                            <span class="text-muted ms-2">(4.0) 128 reviews</span>
                        </div>

                        <!-- Price -->
                        <div class="mb-4">
                            <h3 class="text-success fw-bold mb-0">
                                ${{ number_format($product->price, 2) }}
                            </h3>
                            <small class="text-muted text-decoration-line-through">
                                ${{ number_format($product->price * 1.2, 2) }}
                            </small>
                            <span class="badge bg-danger ms-2">Save 20%</span>
                        </div>

                        <!-- Description -->
                        <div class="mb-4">
                            <h5 class="fw-bold mb-3">Description</h5>
                            <p class="text-muted lh-lg">{{ $product->description }}</p>
                        </div>

                        <hr class="my-4">

                        <!-- Product Details -->
                        <div class="mb-4">
                            <h5 class="fw-bold mb-3">Product Details</h5>
                            <div class="row g-3">
                                <div class="col-6">
                                    <small class="text-muted d-block">Category</small>
                                    <span class="fw-semibold">{{ $product->category->name ?? 'General' }}</span>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted d-block">SKU</small>
                                    <span class="fw-semibold">PRD-{{ str_pad($product->id, 5, '0', STR_PAD_LEFT) }}</span>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted d-block">Availability</small>
                                    <span class="badge bg-success">In Stock</span>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted d-block">Brand</small>
                                    <span class="fw-semibold">Mini-Ecom</span>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4">

                        <!-- Quantity Selector -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Quantity</label>
                            <div class="input-group" style="max-width: 150px;">
                                <button class="btn btn-outline-secondary" type="button">
                                    <i class="fas fa-minus"></i>
                                </button>
                                <input type="number" class="form-control text-center" value="1" min="1">
                                <button class="btn btn-outline-secondary" type="button">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-grid gap-2">
                            <button 
                                wire:click="addToCart({{ $product->id }})" 
                                class="btn btn-primary btn-lg"
                            >
                                <i class="fas fa-shopping-cart me-2"></i>Add to Cart
                            </button>
                            <button class="btn btn-outline-secondary btn-lg">
                                <i class="far fa-heart me-2"></i>Add to Wishlist
                            </button>
                        </div>

                        <!-- Additional Actions -->
                        <div class="d-flex gap-3 mt-3">
                            <button class="btn btn-sm btn-link text-decoration-none">
                                <i class="fas fa-share-alt me-1"></i>Share
                            </button>
                            <button class="btn btn-sm btn-link text-decoration-none">
                                <i class="fas fa-flag me-1"></i>Report
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Related Products Section -->
        <div class="mt-5">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="fw-bold mb-0">You May Also Like</h3>
                <a href="{{ route('products.browse') }}" class="btn btn-outline-primary btn-sm">View All</a>
            </div>
            
            <div class="alert alert-info text-center">
                <i class="fas fa-info-circle me-2"></i>
                Related products will appear here
            </div>
        </div>
    </div>

    
</div>