<?php
session_start();
if (empty($_SESSION['user_id'])) {
    header('Location: login.html');
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders - FoodieRestro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .order-card {
            transition: transform 0.2s;
            border-radius: 12px;
            overflow: hidden;
        }
        .order-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 16px rgba(0,0,0,0.1);
        }
        .status-badge {
            font-size: 0.8rem;
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
        }
        .status-pending { background: #ffc107; color: #000; }
        .status-confirmed { background: #17a2b8; color: #fff; }
        .status-preparing { background: #fd7e14; color: #fff; }
        .status-out_for_delivery { background: #007bff; color: #fff; }
        .status-delivered { background: #28a745; color: #fff; }
        .status-cancelled { background: #dc3545; color: #fff; }
    </style>
</head>
<body>
    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.html"><i class="fas fa-utensils me-2"></i>FoodieRestro</a>
            <div>
                <a href="menu.html" class="btn btn-outline-light btn-sm">Menu</a>
                <a href="cart.html" class="btn btn-outline-light btn-sm">Cart (<span id="cartCount">0</span>)</a>
                <a href="my-orders.php" class="btn btn-light btn-sm">My Orders</a>
                <a href="logout.html" class="btn btn-outline-light btn-sm">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container my-4">
        <h1 class="text-center mb-4"><i class="fas fa-box-open text-danger"></i> My Orders</h1>
        <div id="ordersContainer" class="row">
            <div class="col-12 text-center">
                <div class="spinner-border text-danger" role="status"></div>
                <p>Loading your orders...</p>
            </div>
        </div>
    </div>

    <script>
        async function loadOrders() {
            try {
                const response = await fetch('api/get-my-orders.php');
                if (response.status === 401) {
                    window.location.href = 'login.html';
                    return;
                }
                const result = await response.json();
                if (result.success && result.orders.length > 0) {
                    displayOrders(result.orders);
                } else {
                    showEmpty();
                }
            } catch(e) {
                showEmpty();
            }
        }

        function displayOrders(orders) {
            const container = document.getElementById('ordersContainer');
            container.innerHTML = orders.map(order => {
                let statusClass = '';
                switch(order.order_status) {
                    case 'pending': statusClass = 'status-pending'; break;
                    case 'confirmed': statusClass = 'status-confirmed'; break;
                    case 'preparing': statusClass = 'status-preparing'; break;
                    case 'out_for_delivery': statusClass = 'status-out_for_delivery'; break;
                    case 'delivered': statusClass = 'status-delivered'; break;
                    case 'cancelled': statusClass = 'status-cancelled'; break;
                    default: statusClass = 'status-pending';
                }
                return `
                    <div class="col-md-6 mb-4">
                        <div class="card order-card shadow-sm">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start">
                                    <h5 class="card-title">Order #${order.order_number}</h5>
                                    <span class="status-badge ${statusClass}">${order.order_status.replace('_', ' ').toUpperCase()}</span>
                                </div>
                                <p class="card-text mt-2">
                                    <i class="fas fa-calendar-alt"></i> ${new Date(order.order_date).toLocaleString()}<br>
                                    <i class="fas fa-rupee-sign"></i> Total: ₹${parseFloat(order.total_amount).toFixed(2)}
                                </p>
                                <a href="order-details.php?id=${order.id}" class="btn btn-outline-danger btn-sm">View Details</a>
                            </div>
                        </div>
                    </div>
                `;
            }).join('');
        }

        function showEmpty() {
            document.getElementById('ordersContainer').innerHTML = `
                <div class="col-12 text-center py-5">
                    <i class="fas fa-shopping-bag fa-4x text-muted mb-3"></i>
                    <h4>No orders yet</h4>
                    <p>Your order history will appear here.</p>
                    <a href="menu.html" class="btn btn-danger">Start Ordering →</a>
                </div>
            `;
        }

        async function updateCartCount() {
            try {
                const res = await fetch('api/get-cart.php');
                if (res.status === 401) return;
                const result = await res.json();
                if (result.success) {
                    const total = result.items.reduce((sum, i) => sum + i.quantity, 0);
                    document.getElementById('cartCount').textContent = total;
                }
            } catch(e) {}
        }

        loadOrders();
        updateCartCount();
    </script>
</body>
</html>
