<?php
session_start();
require_once 'api/config.php';
if (empty($_SESSION['user_id'])) {
    header('Location: login.html');
    exit;
}
$csrf_token = generateCSRFToken();
?>
<!DOCTYPE html>
<html>
<head><title>Checkout</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-danger text-white"><h4>Checkout</h4></div>
                <div class="card-body">
                    <form id="orderForm">
                        <div class="mb-3"><label>Full Name</label><input type="text" id="name" class="form-control" required></div>
                        <div class="mb-3"><label>Phone</label><input type="text" id="phone" class="form-control" required></div>
                        <div class="mb-3"><label>Address</label><textarea id="address" class="form-control" required></textarea></div>
                        <input type="hidden" id="csrf_token" value="<?php echo $csrf_token; ?>">
                        <button type="submit" class="btn btn-danger w-100">Place Order</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
document.getElementById('orderForm').onsubmit = async (e) => {
    e.preventDefault();
    const data = {
        customer_name: document.getElementById('name').value,
        customer_phone: document.getElementById('phone').value,
        delivery_address: document.getElementById('address').value,
        csrf_token: document.getElementById('csrf_token').value
    };
    try {
        const response = await fetch('api/place-order.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify(data)
        });
        const text = await response.text();
        console.log('Response text:', text);
        try {
            const result = JSON.parse(text);
            if (result.success) {
                window.location.href = `order-success.php?order_id=${result.order_id}`;
            } else {
                alert('Error: ' + result.message);
            }
        } catch(e) {
            alert('Invalid JSON response: ' + text);
        }
    } catch(err) {
        alert('Fetch error: ' + err.message);
    }
};
</script>
</body>
</html>
