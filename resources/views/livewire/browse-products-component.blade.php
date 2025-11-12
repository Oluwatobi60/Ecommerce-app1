<div>
    <div class="container py-5">
        <!-- Page Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <div>
                        <h1 class="fw-bold mb-2">Browse Products</h1>
                        <p class="text-muted mb-0">Discover our amazing collection of products</p>
                    </div>
                    <div class="d-flex gap-2">
                        <div class="dropdown">
                            <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                <i class="fas fa-sort me-2"></i>Sort By
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="#">Price: Low to High</a></li>
                                <li><a class="dropdown-item" href="#">Price: High to Low</a></li>
                                <li><a class="dropdown-item" href="#">Newest First</a></li>
                                <li><a class="dropdown-item" href="#">Most Popular</a></li>
                            </ul>
                        </div>
                        <button class="btn btn-outline-secondary">
                            <i class="fas fa-filter"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        @if($products->isEmpty())
            <!-- Empty State -->
            <div class="row">
                <div class="col-12">
                    <div class="alert alert-info text-center py-5">
                        <i class="fas fa-box-open fa-3x mb-3"></i>
                        <h4>No Products Available</h4>
                        <p class="mb-0">Check back soon for new products!</p>
                    </div>
                </div>
            </div>
        @else
            <!-- Products Grid -->
            <div class="row g-4">
                
                @foreach ($products as $product)
                    <div class="col-lg-3 col-md-4 col-sm-6">
                        <div class="card h-100 border-0 shadow-sm product-card">
                            <!-- Product Image -->
                            <div class="position-relative overflow-hidden" style="height: 250px;">
                                <img 
                                    src="{{ asset('storage/' . $product->image) }}" 
                                    alt="{{ $product->title }}"
                                    class="card-img-top w-100 h-100 object-fit-cover"
                                >
                                <div class="position-absolute top-0 end-0 m-2">
                                    <button class="btn btn-sm btn-light rounded-circle" title="Add to Wishlist">
                                        <i class="far fa-heart"></i>
                                    </button>
                                </div>
                                <div class="position-absolute top-0 start-0 m-2">
                                    <span class="badge bg-danger">Hot</span>
                                </div>
                            </div>

                            <!-- Product Details -->
                            <div class="card-body d-flex flex-column">
                                <!-- Category Badge -->
                                <div class="mb-2">
                                    <span class="badge bg-light text-dark border small">
                                        {{ $product->category->name ?? 'General' }}
                                    </span>
                                </div>

                                <!-- Product Title -->
                                <h5 class="card-title fw-bold mb-2 text-truncate" title="{{ $product->title }}">
                                    {{ $product->title }}
                                </h5>

                                <!-- Product Description -->
                                <p class="card-text text-muted small mb-3" style="height: 48px; overflow: hidden; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical;">
                                    {{ $product->description }}
                                </p>

                                <!-- Rating -->
                                <div class="mb-3">
                                    <span class="text-warning small">
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="far fa-star"></i>
                                    </span>
                                    <span class="text-muted small ms-1">(4.0)</span>
                                </div>

                                <!-- Price and Actions -->
                                <div class="mt-auto">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <div>
                                            <h5 class="mb-0 text-success fw-bold">${{ number_format($product->price, 2) }}</h5>
                                            <small class="text-muted text-decoration-line-through">
                                                ${{ number_format($product->price * 1.2, 2) }}
                                            </small>
                                        </div>
                                    </div>

                                    <!-- Action Buttons -->
                                    <div class="d-grid gap-2">
                                        <button 
                                            wire:click="addToCart({{ $product->id }})" 
                                            class="btn btn-primary btn-sm"
                                        >
                                            <i class="fas fa-shopping-cart me-1"></i>Add to Cart
                                        </button>
                                        <a 
                                            href="{{ route('product.show', $product->id) }}" 
                                            class="btn btn-outline-secondary btn-sm"
                                        >
                                            <i class="fas fa-eye me-1"></i>View Details
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
                     <!-- Success Message -->
                    @if (session()->has('message'))
                        <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
                            <i class="fas fa-check-circle me-2"></i>{{ session('message') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
            </div>

            <!-- Pagination or Load More -->
            <div class="row mt-5">
                <div class="col-12 text-center">
                    <button class="btn btn-outline-primary btn-lg px-5">
                        <i class="fas fa-plus-circle me-2"></i>Load More Products
                    </button>
                </div>
            </div>
             
        @endif

    

        <!-- Featured Categories Section -->
        <div class="row mt-5">
            <div class="col-12">
                <h3 class="fw-bold mb-4">Shop by Category</h3>
                <div class="row g-3">
                    <div class="col-md-3 col-sm-6">
                        <div class="card border-0 shadow-sm category-card">
                            <div class="card-body text-center p-4">
                                <div class="mb-3">
                                    <i class="fas fa-laptop fa-3x text-primary"></i>
                                </div>
                                <h6 class="fw-semibold mb-0">Electronics</h6>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="card border-0 shadow-sm category-card">
                            <div class="card-body text-center p-4">
                                <div class="mb-3">
                                    <i class="fas fa-tshirt fa-3x text-success"></i>
                                </div>
                                <h6 class="fw-semibold mb-0">Fashion</h6>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="card border-0 shadow-sm category-card">
                            <div class="card-body text-center p-4">
                                <div class="mb-3">
                                    <i class="fas fa-home fa-3x text-warning"></i>
                                </div>
                                <h6 class="fw-semibold mb-0">Home & Living</h6>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="card border-0 shadow-sm category-card">
                            <div class="card-body text-center p-4">
                                <div class="mb-3">
                                    <i class="fas fa-basketball-ball fa-3x text-danger"></i>
                                </div>
                                <h6 class="fw-semibold mb-0">Sports</h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

   
</div> 