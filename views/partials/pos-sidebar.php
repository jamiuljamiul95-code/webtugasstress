<aside class="pos-sidebar">
    <div class="sidebar-brand">
        <a href="/pos/dashboard" class="text-decoration-none">
            <span style="color: #C89B52;">Jinsei</span>
            <span class="text-white">POS</span>
        </a>
    </div>

    <nav class="sidebar-nav">
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link <?= isActive('pos/dashboard') ?>" href="/pos/dashboard">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link <?= isActive('pos/transaction') ?>" href="/pos/transaction">
                    <i class="bi bi-cash"></i>
                    <span>New Transaction</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link <?= isActive('pos/history') ?>" href="/pos/history">
                    <i class="bi bi-clock-history"></i>
                    <span>History</span>
                </a>
            </li>

            <li class="nav-divider"></li>

            <li class="nav-item">
                <a class="nav-link" href="/auth/logout">
                    <i class="bi bi-box-arrow-right"></i>
                    <span>Logout</span>
                </a>
            </li>
        </ul>
    </nav>
</aside>