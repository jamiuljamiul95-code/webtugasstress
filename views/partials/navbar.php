<?php
$auth = new \Core\Auth();
$user = $auth->user();
$cartCount = 0;

if ($auth->check()) {
    $stmt = $this->db->prepare("SELECT SUM(quantity) as total FROM cart_items ci 
                               JOIN carts c ON c.id = ci.cart_id 
                               WHERE c.user_id = ?");
    $stmt->execute([$auth->id()]);
    $result = $stmt->fetch();
    $cartCount = (int) $result['total'];
}
?>
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/">
            <span style="color: #C89B52;">Jinsei</span> Clothing
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item">
                    <a class="nav-link" href="/">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/products/catalog">Catalog</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/about">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/contact">Contact</a>
                </li>
            </ul>

            <div class="d-flex align-items-center gap-3">
                <!-- Search -->
                <form class="d-none d-md-flex" action="/products/catalog" method="get">
                    <div class="input-group input-group-sm">
                        <input type="text" name="search" class="form-control" placeholder="Search products...">
                        <button class="btn btn-outline-secondary" type="submit">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </form>

                <!-- Cart -->
                <a href="/cart" class="position-relative text-decoration-none">
                    <i class="bi bi-bag fs-5"></i>
                    <?php if ($cartCount > 0): ?>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                            style="font-size: 10px;">
                            <?= $cartCount ?>
                        </span>
                    <?php endif; ?>
                </a>

                <!-- User -->
                <?php if ($auth->check()): ?>
                    <div class="dropdown">
                        <a href="#" class="dropdown-toggle text-decoration-none" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle fs-5"></i>
                            <span class="d-none d-md-inline"><?= htmlspecialchars($user['fullname']) ?></span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="/profile"><i class="bi bi-person"></i> Profile</a></li>
                            <li><a class="dropdown-item" href="/orders"><i class="bi bi-box"></i> Orders</a></li>
                            <li><a class="dropdown-item" href="/wishlist"><i class="bi bi-heart"></i> Wishlist</a></li>
                            <?php if ($user['role_id'] == ROLE_ADMIN || $user['role_id'] == ROLE_OWNER): ?>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><a class="dropdown-item" href="/admin/dashboard"><i class="bi bi-speedometer2"></i>
                                        Dashboard</a></li>
                            <?php endif; ?>
                            <?php if ($user['role_id'] == ROLE_CASHIER): ?>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><a class="dropdown-item" href="/pos/dashboard"><i class="bi bi-cash"></i> POS</a></li>
                            <?php endif; ?>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item text-danger" href="/auth/logout"><i
                                        class="bi bi-box-arrow-right"></i> Logout</a></li>
                        </ul>
                    </div>
                <?php else: ?>
                    <a href="/auth/login" class="btn btn-outline-dark btn-sm">Login</a>
                    <a href="/auth/register" class="btn btn-dark btn-sm">Register</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>