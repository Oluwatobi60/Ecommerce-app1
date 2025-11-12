<x-layouts.app>
    <div class="container py-5">
        <!-- Page Header -->
        <div class="row mb-4">
            <div class="col-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('products.browse') }}" class="text-decoration-none">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Category Products</li>
                    </ol>
                </nav>
                <h2 class="fw-bold mb-2">Products</h2>
                <p class="text-muted">Browse our collection of amazing products</p>
            </div>
        </div>

        @if($products->isEmpty())
            <!-- Empty State -->
            <div class="row">
                <div class="col-12">
                    <div class="alert alert-info text-center py-5">
                        <i class="fas fa-box-open fa-3x mb-3"></i>
                        <h4>No Products Found</h4>
                        <p class="mb-0">There are no products in this category yet. Check back soon!</p>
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
                                    style="transition: transform 0.3s ease;"
                                >
                                <div class="position-absolute top-0 end-0 m-2">
                                    <span class="badge bg-primary">New</span>
                                </div>
                            </div>

                            <!-- Product Details -->
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title fw-bold mb-2 text-truncate">{{ $product->title }}</h5>
                                <p class="card-text text-muted small mb-3" style="height: 48px; overflow: hidden;">
                                    {{ Str::limit($product->description, 80) }}
                                </p>
                                
                                <!-- Price and Action -->
                                <div class="mt-auto">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <span class="h5 mb-0 text-primary fw-bold">${{ number_format($product->price, 2) }}</span>
                                        <div class="text-warning small">
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="far fa-star"></i>
                                        </div>
                                    </div>
                                    <a href="{{ route('product.show', $product->id) }}" class="btn btn-primary w-100">
                                        <i class="fas fa-eye me-2"></i>View Details
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <style>
        .product-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
        }

        .product-card:hover img {
            transform: scale(1.1);
        }

        .object-fit-cover {
            object-fit: cover;
        }
    </style>
</x-layouts.app>