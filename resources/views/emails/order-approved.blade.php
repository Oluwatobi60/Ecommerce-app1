<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Order Approved - Mini-Ecom</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .email-container {
            max-width: 600px;
            margin: 40px auto;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .email-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px 30px;
            text-align: center;
        }
        .success-icon {
            width: 80px;
            height: 80px;
            background: white;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
        }
        .email-body {
            padding: 40px 30px;
        }
        .order-card {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 25px;
            margin: 25px 0;
        }
        .order-detail {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #dee2e6;
        }
        .order-detail:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }
        .order-detail-label {
            color: #6c757d;
            font-weight: 500;
        }
        .order-detail-value {
            color: #212529;
            font-weight: 600;
        }
        .total-price {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            margin-top: 15px;
        }
        .email-footer {
            background: #f8f9fa;
            padding: 30px;
            text-align: center;
            border-top: 1px solid #dee2e6;
        }
        .btn-primary-custom {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 12px 30px;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            display: inline-block;
            margin: 20px 0;
        }
        .feature-box {
            text-align: center;
            padding: 15px;
        }
        .feature-icon {
            width: 50px;
            height: 50px;
            background: #e7f3ff;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 10px;
            color: #0d6efd;
        }
        @media only screen and (max-width: 600px) {
            .email-container {
                margin: 20px;
            }
            .email-body {
                padding: 30px 20px;
            }
        }
    </style>
</head>
<body>
    <div class="email-container">
        <!-- Header -->
        <div class="email-header">
            <div class="success-icon">
                <i class="fas fa-check fa-3x" style="color: #28a745;"></i>
            </div>
            <h1 class="mb-2">Order Approved!</h1>
            <p class="mb-0">Your order has been successfully approved</p>
        </div>

        <!-- Body -->
        <div class="email-body">
            <!-- Greeting -->
            <h2 style="color: #212529; font-size: 24px; margin-bottom: 20px;">
                Hello {{ $order->user->name }},
            </h2>
            
            <p style="color: #6c757d; line-height: 1.6; font-size: 16px;">
                Great news! We're happy to inform you that your order has been approved and is now being processed. 
                Your items will be carefully prepared and shipped to you shortly.
            </p>

            <!-- Order Details Card -->
            <div class="order-card">
                <h3 style="color: #212529; font-size: 18px; margin-bottom: 20px;">
                    <i class="fas fa-shopping-bag me-2"></i>Order Details
                </h3>
                
                <div class="order-detail">
                    <span class="order-detail-label">Order ID:</span>
                    <span class="order-detail-value">#{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</span>
                </div>
                
                <div class="order-detail">
                    <span class="order-detail-label">Product:</span>
                    <span class="order-detail-value">{{ $order->product->title }}</span>
                </div>
                
                <div class="order-detail">
                    <span class="order-detail-label">Quantity:</span>
                    <span class="order-detail-value">{{ $order->quantity }} item(s)</span>
                </div>
                
                <div class="order-detail">
                    <span class="order-detail-label">Price per Item:</span>
                    <span class="order-detail-value">${{ number_format($order->price_per_item, 2) }}</span>
                </div>

                <!-- Total Price Highlight -->
                <div class="total-price">
                    <small style="display: block; margin-bottom: 5px;">Total Amount</small>
                    <h3 style="margin: 0; font-size: 28px;">
                        ${{ number_format($order->total_price, 2) }}
                    </h3>
                </div>
            </div>

            <!-- Delivery Info -->
            <div class="alert alert-info" style="background-color: #d1ecf1; border: 1px solid #bee5eb; border-radius: 8px; padding: 15px;">
                <strong><i class="fas fa-truck me-2"></i>Estimated Delivery:</strong><br>
                Your order will be delivered within 24 hours
            </div>

            <!-- CTA Button -->
            <div style="text-align: center; margin: 30px 0;">
                <a href="{{ route('products.browse') }}" class="btn-primary-custom">
                    <i class="fas fa-shopping-cart me-2"></i>Continue Shopping
                </a>
            </div>

            <!-- Features -->
            <div class="row g-3 mt-4">
                <div class="col-4">
                    <div class="feature-box">
                        <div class="feature-icon">
                            <i class="fas fa-shipping-fast"></i>
                        </div>
                        <small style="color: #6c757d;">Fast Shipping</small>
                    </div>
                </div>
                <div class="col-4">
                    <div class="feature-box">
                        <div class="feature-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <small style="color: #6c757d;">Secure Payment</small>
                    </div>
                </div>
                <div class="col-4">
                    <div class="feature-box">
                        <div class="feature-icon">
                            <i class="fas fa-headset"></i>
                        </div>
                        <small style="color: #6c757d;">24/7 Support</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="email-footer">
            <p style="color: #6c757d; margin-bottom: 15px; font-size: 14px;">
                Thank you for choosing <strong>Mini-Ecom</strong>!<br>
                If you have any questions, feel free to contact our support team.
            </p>
            
            <div style="margin: 20px 0;">
                <a href="#" style="color: #6c757d; text-decoration: none; margin: 0 10px;">
                    <i class="fab fa-facebook fa-lg"></i>
                </a>
                <a href="#" style="color: #6c757d; text-decoration: none; margin: 0 10px;">
                    <i class="fab fa-twitter fa-lg"></i>
                </a>
                <a href="#" style="color: #6c757d; text-decoration: none; margin: 0 10px;">
                    <i class="fab fa-instagram fa-lg"></i>
                </a>
            </div>
            
            <small style="color: #adb5bd; display: block; margin-top: 20px;">
                © 2025 Mini-Ecom. All rights reserved.<br>
                This is an automated email, please do not reply.
            </small>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>