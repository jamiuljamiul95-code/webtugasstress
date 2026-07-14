<div class="container py-4">
    <h1 class="mb-4">Checkout</h1>

    <form id="checkoutForm">
        <div class="row g-4">
            <div class="col-lg-8">
                <!-- Shipping Address -->
                <div class="card p-3 mb-3">
                    <h5 class="fw-bold mb-3">Shipping Address</h5>
                    <?php if (!empty($addresses)): ?>
                        <?php foreach ($addresses as $addr): ?>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="address_id" value="<?= $addr['id'] ?>"
                                    <?= $addr['is_default'] ? 'checked' : '' ?>>
                                <label class="form-check-label">
                                    <strong><?= htmlspecialchars($addr['receiver_name']) ?></strong><br>
                                    <?= htmlspecialchars($addr['address']) ?>, <?= htmlspecialchars($addr['city']) ?>,
                                    <?= htmlspecialchars($addr['province']) ?><br>
                                    Phone: <?= htmlspecialchars($addr['phone']) ?>
                                </label>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-muted">No saved address. <a href="/profile">Add address</a></p>
                    <?php endif; ?>
                </div>

                <!-- Courier -->
                <div class="card p-3 mb-3">
                    <h5 class="fw-bold mb-3">Shipping Method</h5>
                    <select name="courier" class="form-select" required>
                        <option value="">Select courier</option>
                        <option value="jne">JNE (Rp 25,000)</option>
                        <option value="pos">POS Indonesia (Rp 20,000)</option>
                        <option value="tiki">TIKI (Rp 30,000)</option>
                        <option value="sicepat">SiCepat (Rp 22,000)</option>
                    </select>
                    <input type="hidden" name="shipping_cost" id="shippingCost" value="25000">
                </div>

                <!-- Payment Method -->
                <div class="card p-3 mb-3">
                    <h5 class="fw-bold mb-3">Payment Method</h5>
                    <div class="row g-2">
                        <div class="col-6 col-md-3">
                            <div class="payment-option" onclick="selectPayment('transfer')">
                                <i class="bi bi-bank fs-2"></i>
                                <span>Bank Transfer</span>
                                <input type="radio" name="payment_method" value="transfer" class="d-none">
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="payment-option" onclick="selectPayment('qris')">
                                <i class="bi bi-qr-code fs-2"></i>
                                <span>QRIS</span>
                                <input type="radio" name="payment_method" value="qris" class="d-none">
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="payment-option" onclick="selectPayment('ewallet')">
                                <i class="bi bi-phone fs-2"></i>
                                <span>E-Wallet</span>
                                <input type="radio" name="payment_method" value="ewallet" class="d-none">
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="payment-option" onclick="selectPayment('cash')">
                                <i class="bi bi-cash fs-2"></i>
                                <span>Cash</span>
                                <input type="radio" name="payment_method" value="cash" class="d-none">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Payment Proof Upload -->
                <div class="card p-3 mb-3" id="proofUpload" style="display: none;">
                    <h5 class="fw-bold mb-3">Upload Payment Proof</h5>
                    <input type="file" name="proof_image" class="form-control" accept="image/*">
                    <small class="text-muted">Max 5MB (JPG, PNG, JPEG, WEBP)</small>
                </div>

                <!-- Note -->
                <div class="card p-3">
                    <h5 class="fw-bold mb-3">Order Note (Optional)</h5>
                    <textarea name="note" class="form-control" rows="3"
                        placeholder="Any special requests..."></textarea>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="checkout-summary">
                    <h5 class="fw-bold mb-3">Order Summary</h5>

                    <div class="cart-items-summary">
                        <?php foreach ($items as $item): ?>
                            <div class="d-flex justify-content-between py-2 border-bottom">
                                <div>
                                    <span class="fw-semibold"><?= htmlspecialchars($item['name']) ?></span>
                                    <span class="text-muted small"> x<?= $item['quantity'] ?></span>
                                </div>
                                <span><?= formatPrice($item['price'] * $item['quantity']) ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="mt-3">
                        <div class="d-flex justify-content-between">
                            <span>Subtotal</span>
                            <span><?= formatPrice($subtotal) ?></span>
                        </div>
                        <div class="d-flex justify-content-between mt-2">
                            <span>Shipping</span>
                            <span id="displayShipping"><?= formatPrice($shippingCost) ?></span>
                        </div>
                        <?php if ($discount > 0): ?>
                            <div class="d-flex justify-content-between mt-2 text-success">
                                <span>Discount</span>
                                <span>-<?= formatPrice($discount) ?></span>
                            </div>
                        <?php endif; ?>
                        <hr>
                        <div class="d-flex justify-content-between fw-bold fs-5">
                            <span>Grand Total</span>
                            <span id="grandTotal"><?= formatPrice($grandTotal) ?></span>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 mt-3" id="placeOrderBtn">
                        <i class="bi bi-check-circle"></i> Place Order
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<style>
    .payment-option {
        padding: 15px;
        border: 2px solid #e0e0e0;
        border-radius: 12px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .payment-option:hover {
        border-color: #C89B52;
    }

    .payment-option.selected {
        border-color: #C89B52;
        background: #FFF8F0;
    }

    .payment-option i {
        display: block;
        margin-bottom: 5px;
    }
</style>

<script>
    document.getElementById('checkoutForm').addEventListener('submit', function (e) {
        e.preventDefault();

        const formData = new FormData(this);

        document.getElementById('placeOrderBtn').disabled = true;
        document.getElementById('placeOrderBtn').innerHTML =
            '<span class="spinner-border spinner-border-sm"></span> Processing...';

        fetch('/checkout', {
            method: 'POST',
            body: formData
        })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Order Placed!',
                        text: 'Your order has been created successfully.',
                        confirmButtonText: 'View Order'
                    }).then(() => {
                        window.location.href = '/orders/' + data.order_id;
                    });
                } else {
                    Swal.fire('Error', data.message || 'Failed to place order', 'error');
                    document.getElementById('placeOrderBtn').disabled = false;
                    document.getElementById('placeOrderBtn').innerHTML =
                        '<i class="bi bi-check-circle"></i> Place Order';
                }
            })
            .catch(error => {
                Swal.fire('Error', 'Something went wrong. Please try again.', 'error');
                document.getElementById('placeOrderBtn').disabled = false;
                document.getElementById('placeOrderBtn').innerHTML =
                    '<i class="bi bi-check-circle"></i> Place Order';
            });
    });

    function selectPayment(method) {
        document.querySelectorAll('.payment-option').forEach(el => el.classList.remove('selected'));
        const parent = event.target.closest('.payment-option');
        parent.classList.add('selected');
        parent.querySelector('input[type="radio"]').checked = true;

        // Show proof upload for transfer, qris, ewallet
        const proofUpload = document.getElementById('proofUpload');
        if (method === 'transfer' || method === 'qris' || method === 'ewallet') {
            proofUpload.style.display = 'block';
        } else {
            proofUpload.style.display = 'none';
        }
    }

    // Shipping cost update
    document.querySelector('select[name="courier"]').addEventListener('change', function () {
        const costs = {
            'jne': 25000,
            'pos': 20000,
            'tiki': 30000,
            'sicepat': 22000
        };
        const cost = costs[this.value] || 0;
        document.getElementById('shippingCost').value = cost;
        document.getElementById('displayShipping').textContent = formatPrice(cost);

        // Update grand total
        const subtotal = <?= $subtotal ?>;
        const discount = <?= $discount ?>;
        const grandTotal = subtotal + cost - discount;
        document.getElementById('grandTotal').textContent = formatPrice(grandTotal);
    });

    function formatPrice(price) {
        return 'Rp ' + new Intl.NumberFormat('id-ID').format(price);
    }
</script>