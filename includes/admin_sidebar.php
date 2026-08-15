<div class="container" v-align="top">
    <div class="sidebar">
        <ul>
            <li>
                <a href="dashboard.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'admin.php' ? 'active' : ''; ?>">
                    <span class="item-icon">
                        <i class='bx bx-user-circle'></i>
                    </span><span class="item-text">Dashboard</span>
                </a>
            </li>
            <li>
                <a href="manage_products.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'manage_products.php' ? 'active' : ''; ?>">
                    <span class="item-icon">
                        <i class='bx bx-package'></i>
                    </span><span class="item-text">Manage Products</span>
                </a>
            </li>
            <li>
                <a href="transactions.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'transactions.php' ? 'active' : ''; ?>">
                    <span class="item-icon">
                        <i class='bx bx-money'></i>
                    </span><span class="item-text">Transactions</span>
                </a>
            </li>
            <li>
                <a href="reports.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'reports.php' ? 'active' : ''; ?>">
                    <span class="item-icon">
                        <i class='bx bx-line-chart'></i>
                    </span><span class="item-text">Reports</span>
                </a>
            </li>
            <li>
                <a href="logout.php" class="nav-link" onclick="return confirm('Are you sure you want to logout?');">
                    <span class="item-icon">
                        <i class='bx bx-log-out-circle'></i>
                    </span><span class="item-text">Logout</span>
                </a>
            </li>
        </ul>
    </div>
</div>