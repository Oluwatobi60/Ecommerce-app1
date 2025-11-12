<div class="container-fluid px-4 py-4">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0 fw-bold">Dashboard Overview</h2>
        <small class="text-muted">Welcome back, Admin!</small>
    </div>

    <!-- Stats Cards Row -->
    <div class="row g-4 mb-4">
        <!-- Total Orders Card -->
        <div class="col-lg-4 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="flex-shrink-0 bg-primary bg-gradient rounded-3 p-3 text-white">
                        <i class="fa-solid fa-cart-shopping fa-2x"></i>
                    </div>
                    <div class="ms-3">
                        <h3 class="mb-0 fw-bold">{{ $totalOrders }}</h3>
                        <p class="text-muted mb-0">Total Orders</p>
                    </div>
                </div>
                <div class="card-footer bg-transparent border-0 pt-0">
                    <small class="text-primary">
                        <i class="fa-solid fa-arrow-trend-up me-1"></i>View all orders
                    </small>
                </div>
            </div>
        </div>

        <!-- Total Products Card -->
        <div class="col-lg-4 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="flex-shrink-0 bg-success bg-gradient rounded-3 p-3 text-white">
                        <i class="fa-solid fa-tag fa-2x"></i>
                    </div>
                    <div class="ms-3">
                        <h3 class="mb-0 fw-bold">{{ $totalProducts }}</h3>
                        <p class="text-muted mb-0">Total Products</p>
                    </div>
                </div>
                <div class="card-footer bg-transparent border-0 pt-0">
                    <small class="text-success">
                        <i class="fa-solid fa-plus me-1"></i>Add new product
                    </small>
                </div>
            </div>
        </div>

        <!-- Total Categories Card -->
        <div class="col-lg-4 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="flex-shrink-0 bg-info bg-gradient rounded-3 p-3 text-white">
                        <i class="fa-solid fa-list-ul fa-2x"></i>
                    </div>
                    <div class="ms-3">
                        <h3 class="mb-0 fw-bold">{{ $totalCategories }}</h3>
                        <p class="text-muted mb-0">Total Categories</p>
                    </div>
                </div>
                <div class="card-footer bg-transparent border-0 pt-0">
                    <small class="text-info">
                        <i class="fa-solid fa-gear me-1"></i>Manage categories
                    </small>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions Section -->
    <div class="row g-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold">Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <a href="{{ route('admin.add-product') }}" class="btn btn-primary w-100 py-3">
                                <i class="fa-solid fa-plus-circle me-2"></i>Add Product
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('admin.categories') }}" class="btn btn-success w-100 py-3">
                                <i class="fa-solid fa-list me-2"></i>Manage Categories
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('admin.orders') }}" class="btn btn-info w-100 py-3">
                                <i class="fa-solid fa-shopping-bag me-2"></i>View Orders
                            </a>
                        </div>
                        <div class="col-md-3">
                            <button class="btn btn-outline-secondary w-100 py-3">
                                <i class="fa-solid fa-chart-line me-2"></i>Reports
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>