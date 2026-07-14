<aside class="admin-sidebar" id="adminSidebar">
    <div class="sidebar-brand">
        <a href="/admin/dashboard" class="text-decoration-none">
            <span style="color: #C89B52;">Jinsei</span>
            <span class="text-white">Admin</span>
        </a>
    </div>

    <nav class="sidebar-nav">
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link <?= isActive('admin/dashboard') ?>" href="/admin/dashboard">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <li class="nav-divider"></li>

            <li class="nav-item">
                <a class="nav-link <?= isActive('admin/products') ?>" href="/admin/products">
                    <i class="bi bi-box"></i>
                    <span>Products</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link <?= isActive('admin/categories') ?>" href="/admin/categories">
                    <i class="bi bi-tags"></i>
                    <span>Categories</span>
                </a>
            </li>

            <li class="nav-divider"></li>

            <li class="nav-item">
                <a class="nav-link <?= isActive('admin/orders') ?>" href="/admin/orders">
                    <i class="bi bi-cart"></i>
                    <span>Orders</span>
                    <?php
                    $pendingCount = $this->db->query("SELECT COUNT(*) as total FROM orders WHERE order_status = 'pending'")->fetch()['total'];
                    if ($pendingCount > 0):
                        ?>
                        <span class="badge bg-danger rounded-pill"><?= $pendingCount ?></span>
                    <?php endif; ?>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link <?= isActive('admin/payments') ?>" href="/admin/payments">
                    <i class="bi bi-credit-card"></i>
                    <span>Payments</span>
                </a>
            </li>

            <li class="nav-divider"></li>

            <li class="nav-item">
                <a class="nav-link <?= isActive('admin/customers') ?>" href="/admin/customers">
                    <i class="bi bi-people"></i>
                    <span>Customers</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link <?= isActive('admin/reviews') ?>" href="/admin/reviews">
                    <i class="bi bi-star"></i>
                    <span>Reviews</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link <?= isActive('admin/banners') ?>" href="/admin/banners">
                    <i class="bi bi-images"></i>
                    <span>Banners</span>
                </a>
            </li>

            <li class="nav-divider"></li>

            <li class="nav-item">
                <a class="nav-link <?= isActive('admin/reports') ?>" href="/admin/reports">
                    <i class="bi bi-file-earmark-text"></i>
                    <span>Reports</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link <?= isActive('admin/settings') ?>" href="/admin/settings">
                    <i class="bi bi-gear"></i>
                    <span>Settings</span>
                </a>
            </li>
        </ul>
    </nav>
</aside>