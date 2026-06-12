<?php
session_start();
include "config/db.php";

/* ================= ADMIN PAGE PROTECTION ================= */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != "admin") {
    header("Location: login.php");
    exit;
}

/* ================= DASHBOARD COUNTS ================= */

/* Total products */
$product_query = mysqli_query($conn, "SELECT COUNT(*) AS total FROM products");
$product_data  = mysqli_fetch_assoc($product_query);
$product_count = $product_data['total'] ?? 0;

/* Total approved staff */
$staff_query = mysqli_query($conn, "SELECT COUNT(*) AS total FROM users WHERE role='staff' AND status='approved'");
$staff_data  = mysqli_fetch_assoc($staff_query);
$staff_count = $staff_data['total'] ?? 0;

/* Low stock items (quantity < 10) */
$low_query = mysqli_query($conn, "SELECT COUNT(*) AS total FROM products WHERE quantity < 10");
$low_data  = mysqli_fetch_assoc($low_query);
$low_stock = $low_data['total'] ?? 0;

/* Inventory total value (price × quantity) */
$value_query = mysqli_query($conn, "SELECT SUM(price * quantity) AS total FROM products");
$value_data  = mysqli_fetch_assoc($value_query);
$inventory_value = $value_data['total'] ?? 0;
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>IMS Admin Portal | Pro</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="admindashboard.css">
    <style>
        @keyframes spin { 100% { transform: rotate(360deg); } }
        .spin { display: inline-block; animation: spin 0.6s linear infinite; }
        .live-dot {
            width: 8px;
            height: 8px;
            background: #198754;
            border-radius: 50%;
            display: inline-block;
            animation: pulse 1.5s infinite;
        }
        @keyframes pulse { 0%, 100% { opacity: 1; } 50% { opacity: .35; } }
    </style>
</head>
<body>

    <div class="wrapper">
        <aside id="sidebar" class="sidebar">
            <div class="sidebar-header">
                <div class="brand d-flex align-items-center gap-2">
                    <div class="logo-icon bg-primary text-white rounded p-1"><i class="bi bi-shield-lock-fill"></i></div>
                    <span class="brand-text fw-bold">Invexa Admin</span>
                </div>
                <button class="btn btn-sm btn-icon d-lg-none" onclick="toggleSidebar()">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <ul class="sidebar-nav list-unstyled">
                <li class="nav-label">Overview</li>
                <li><a class="nav-link active" onclick="switchTab('dashboard', this)"><i class="bi bi-speedometer2"></i> <span>Dashboard</span></a></li>
                
                <li class="nav-label mt-3">Management</li>
                <li><a class="nav-link" onclick="switchTab('products', this)"><i class="bi bi-box-seam-fill"></i> <span>Inventory</span></a></li>
                <li><a class="nav-link" onclick="switchTab('users', this)"><i class="bi bi-people-fill"></i> <span>Staff & Roles</span></a></li>
                <li>
    <a class="nav-link" onclick="switchTab('pending', this)">
        <i class="bi bi-person-check-fill"></i>
        <span>Pending Staff Approval</span>
    </a>
</li>

                <li><a class="nav-link" onclick="switchTab('orders', this)">
    <i class="bi bi-cart-check-fill"></i>
    <span>Orders</span>

    <!-- 🔴 Pending badge -->
    <span id="pendingOrdersBadge" class="badge bg-danger ms-2">0</span>
</a>
</li>
                <li class="nav-label mt-3">System</li>
                <li><a class="nav-link" onclick="switchTab('reports', this)"><i class="bi bi-file-earmark-text-fill"></i> <span>Reports</span></a></li>
                <li><a class="nav-link" onclick="switchTab('settings', this)"><i class="bi bi-sliders"></i> <span>Settings</span></a></li>
            </ul>

            <div class="sidebar-footer">
                <div class="user-mini-profile d-flex align-items-center gap-2 mb-3">
                    <div class="avatar bg-primary text-white rounded-circle d-flex justify-content-center align-items-center fw-bold">AD</div>
                    <div class="user-info">
                        <small class="d-block text-muted" style="font-size: 0.75rem;">Logged in as</small>
                        <span class="fw-semibold">Super Admin</span>
                    </div>
                </div>
                <a href="logout.php" class="btn btn-outline-danger w-100 logout-btn">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>

            </div>
        </aside>

        <main class="main-content">
            <header class="topbar d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-3">
                    <button class="btn btn-icon d-lg-none" onclick="toggleSidebar()">
                        <i class="bi bi-list fs-4"></i>
                    </button>
                    <h5 class="mb-0 fw-bold" id="page-title">Dashboard Overview</h5>
 
                </div>

                <div class="d-flex align-items-center gap-3 right-actions">
                    <div class="search-group d-none d-md-block">
                        <i class="bi bi-search"></i>
                        <input type="text" id="global-search" class="form-control" placeholder="Search inventory..." oninput="runGlobalSearch()" onkeyup="runGlobalSearch()">
                    </div>

                    <button class="btn btn-icon border-0" onclick="toggleTheme()" title="Switch Theme">
                        <i class="bi bi-moon-stars" id="theme-icon"></i>
                    </button>

                    <button type="button" id="admin-manual-refresh-btn" class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-1" onclick="window.manualAdminRefresh ? manualAdminRefresh(this) : window.location.reload()">
                        <i class="bi bi-arrow-clockwise"></i> Refresh
                    </button>

                    <span class="d-inline-flex align-items-center gap-1 small text-muted">
                        <span class="live-dot"></span>
                        Live &nbsp;|&nbsp; Refresh in <span id="admin-refresh-countdown" class="fw-semibold text-primary">30s</span>
                    </span>

                    <div class="dropdown">
                        <button class="btn btn-icon border-0 position-relative" data-bs-toggle="dropdown">
                            <i class="bi bi-bell"></i>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger border border-light p-1">
                                <span class="visually-hidden">New alerts</span>
                            </span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                            <li><h6 class="dropdown-header">System Notifications</h6></li>
                            <li><a class="dropdown-item" href="#">Server Load High (92%)</a></li>
                            <li><a class="dropdown-item" href="#">5 Low Stock Items</a></li>
                        </ul>
                    </div>
                </div>
            </header>

            <div class="container-fluid p-4">
                
                <div id="tab-dashboard" class="tab-section active-tab fade-in">


                    <div class="row g-4 mb-4">
                        <div class="col-12 col-sm-6 col-xl-3">
                            <div class="stat-card hover-lift">
                                <div class="icon-box bg-success-subtle text-success"><i class="bi bi-wallet2"></i></div>
                                <div>
                                    <p class="text-muted mb-0 small text-uppercase fw-bold">Inventory Value</p>
                                    <h3 class="fw-bold mb-0" id="dash-revenue">$0</h3>
                                    <div id="revenue-trend" class="small mt-1"></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-6 col-xl-3">
                            <div class="stat-card hover-lift">
                                <div class="icon-box bg-primary-subtle text-primary"><i class="bi bi-box-seam"></i></div>
                                <div>
                                    <p class="text-muted mb-0 small text-uppercase fw-bold">Total Products</p>
                                    <h3 class="fw-bold mb-0" id="dash-total-products">0</h3>
                                    <div id="products-trend" class="small mt-1"></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-6 col-xl-3">
                            <div class="stat-card hover-lift">
                                <div class="icon-box bg-warning-subtle text-warning"><i class="bi bi-people"></i></div>
                                <div>
                                    <p class="text-muted mb-0 small text-uppercase fw-bold">Staff Members</p>
                                    <h3 class="fw-bold mb-0" id="dash-total-users">0</h3>
                                    <div id="users-trend" class="small mt-1"></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-6 col-xl-3">
                            <div class="stat-card hover-lift border-danger-subtle">
                                <div class="icon-box bg-danger-subtle text-danger"><i class="bi bi-exclamation-triangle"></i></div>
                                <div>
                                    <p class="text-muted mb-0 small text-uppercase fw-bold">Low Stock Items</p>
                                    <h3 class="fw-bold text-danger mb-0" id="dash-low-stock">0</h3>
                                    <div id="lowstock-trend" class="small mt-1"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-transparent border-0 py-3">
                            <!-- ===== DASHBOARD CHART ===== -->
<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-transparent border-0 py-3">
        <h6 class="mb-0 fw-bold">
            <i class="bi bi-bar-chart-fill me-2"></i>
            Products by Category
        </h6>
    </div>

    <div class="card-body">
        <canvas id="categoryChart" height="100"></canvas>
    </div>
</div>

                            <h6 class="mb-0 fw-bold"><i class="bi bi-activity me-2"></i>Live System Activity</h6>
                        </div>
                        <div class="table-responsive">
                            <table class="table align-middle table-hover mb-0">
                                <thead class="table-light"><tr><th class="ps-4">Action</th><th>Details</th><th>Time</th><th>Status</th></tr></thead>
                                <tbody id="activity-log-body">
<?php
$log = mysqli_query($conn, "SELECT * FROM activity_log ORDER BY id DESC LIMIT 50");

if (mysqli_num_rows($log) > 0) {
    while ($row = mysqli_fetch_assoc($log)) {
?>
<tr>
    <td class="ps-4"><?= htmlspecialchars($row['action']) ?></td>
    <td><?= htmlspecialchars($row['user']) ?></td>
    <td><?= $row['created_at'] ?? '-' ?></td>
    <td>
        <span class="badge bg-success"><?= htmlspecialchars($row['status']) ?></span>
    </td>
</tr>
<?php
    }
} else {
?>
<tr>
    <td colspan="4" class="text-center text-muted py-3">
        No activity found
    </td>
</tr>
<?php } ?>
</tbody>

                            </table>
                        </div>
                    </div>
                </div>

                <div id="tab-products" class="tab-section fade-in">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-transparent border-0 d-flex flex-wrap justify-content-between align-items-center py-3 gap-3">
                            <h5 class="mb-0 fw-bold">Inventory Management</h5>
                            <div class="d-flex gap-2">
                                <input type="text" id="product-search-local" class="form-control form-control-sm" placeholder="Filter list..." oninput="handleLocalSearch(this.value)" onkeyup="handleLocalSearch(this.value)">
                                <button class="btn btn-primary btn-sm d-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#addProductModal">
                                    <i class="bi bi-plus-lg"></i> Add Product
                                </button>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr><th class="ps-4">ID</th><th>Image</th><th>Product Name</th><th>Category</th><th>Price</th><th>Stock</th><th>Status</th><th>Action</th></tr>
                                    </thead>
                                    <tbody id="product-table-body">
                                        </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="card-footer bg-transparent border-0 py-3 text-end">
                            <small class="text-muted">Real-time inventory data</small>
                        </div>
                    </div>
                </div>

                <div id="tab-users" class="tab-section fade-in">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-transparent border-0 d-flex justify-content-between align-items-center py-3">
                            <h5 class="mb-0 fw-bold">Staff & Access Control</h5>
                            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addUserModal">
                                <i class="bi bi-person-plus-fill"></i> Add Staff
                            </button>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr><th class="ps-4">Staff Name</th><th>Role</th><th>Email</th><th>Status</th><th>Action</th></tr>
                                    </thead>
                                    <tbody id="user-table-body">
                                        </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="tab-orders" class="tab-section fade-in">
    <div class="card shadow-sm border-0">

        <div class="card-header bg-transparent py-3 d-flex justify-content-between">
            <h6 class="mb-0 fw-bold">Recent Orders</h6>
            <a href="pos.php" class="btn btn-sm btn-primary">
                New Order
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">

                <!-- ✅ Added Action column -->
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Order ID</th>
                        <th>Customer</th>
                        <th>Total</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <!-- ✅ Empty tbody for JS render -->
                <tbody id="orders-table-body"></tbody>

            </table>
        </div>

    </div>
</div>


                <div id="tab-reports" class="tab-section fade-in">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-bold mb-0">Report Center</h5>
                        <button class="btn btn-outline-secondary btn-sm" onclick="refreshReports()"><i class="bi bi-arrow-clockwise"></i> Refresh</button>
                    </div>
                    
                    <div class="row g-4">
                        <div class="col-lg-8">
                            <div class="card shadow-sm border-0">
                                <div class="card-header bg-transparent py-3"><h6 class="mb-0 fw-bold">Available Reports</h6></div>
                                <div class="card-body p-0">
                                    <div class="list-group list-group-flush">
                                        <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="icon-box bg-light text-primary rounded"><i class="bi bi-file-earmark-spreadsheet"></i></div>
                                                <div>
                                                    <h6 class="mb-0">Daily Sales Report</h6>
                                                    <small class="text-muted">Generated: Today, 8:00 AM</small>
                                                </div>
                                            </div>
                                            <a href="admin/reports/daily_sales.php" class="btn btn-sm btn-outline-primary">
                                                         <i class="bi bi-download"></i> CSV
                                            </a>

                                        </div>
                                        <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="icon-box bg-light text-danger rounded"><i class="bi bi-file-earmark-pdf"></i></div>
                                                <div>
                                                    <h6 class="mb-0">Low Stock Alert</h6>
                                                    <small class="text-muted">Generated: Today, 9:30 AM</small>
                                                </div>
                                            </div>
                                            <a href="admin/reports/low_stock.php" class="btn btn-sm btn-outline-danger">
                                               <i class="bi bi-download"></i> PDF
                                            </a>

                                        </div>
                                        <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="icon-box bg-light text-success rounded"><i class="bi bi-people"></i></div>
                                                <div>
                                                    <h6 class="mb-0">Staff Performance</h6>
                                                    <small class="text-muted">Generated: Yesterday</small>
                                                </div>
                                            </div>
                                            <a href="admin/reports/staff_performance.php" class="btn btn-sm btn-outline-primary">
                                              <i class="bi bi-download"></i> CSV
                                            </a>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4">
    <div class="card shadow-sm border-0 h-100 bg-primary text-white">
        <div class="card-body">
            <h5 class="fw-bold mb-3">Generate Custom Report</h5>
            <p class="opacity-75 mb-4">Select parameters to generate a new report instantly.</p>
            
            <label class="form-label">Report Type</label>
            <select id="reportType" class="form-select mb-3 bg-white text-dark border-0">
                <option value="inventory">Inventory Valuation</option>
                <option value="sales">Sales Summary</option>
                <option value="activity">User Activity Log</option>
            </select>

            <label class="form-label">Date Range</label>
            <select id="dateRange" class="form-select mb-4 bg-white text-dark border-0">
                <option value="7">Last 7 Days</option>
                <option value="30">Last 30 Days</option>
                <option value="365">This Year</option>
            </select>

            <button class="btn btn-light w-100 fw-bold text-primary" onclick="generateReport()">
                Generate Now
            </button>
        </div>
    </div>
</div>

                    </div><!-- /col-lg-4 -->
                </div><!-- /row -->
                </div><!-- /tab-reports -->

                <div id="tab-settings" class="tab-section fade-in">
                    <div class="row justify-content-center">
                        <div class="col-md-8">
                            <div class="card shadow-sm border-0 hover-lift">
                                <div class="card-header bg-transparent border-0 py-3"><h6 class="mb-0 fw-bold">Configuration</h6></div>
                                <div class="card-body">
                                    <form onsubmit="event.preventDefault(); alert('Settings Saved Successfully!');">
                                        <div class="mb-3">
                                            <label class="form-label">System Name</label>
                                            <input type="text" class="form-control" value="Invexa Admin Portal">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Support Email</label>
                                            <input type="email" class="form-control" value="admin@invexa.com">
                                        </div>
                                        <div class="form-check form-switch mb-4">
                                            <input class="form-check-input" type="checkbox" id="maintenanceMode">
                                            <label class="form-check-label" for="maintenanceMode">Enable Maintenance Mode</label>
                                            <div class="form-text">Prevents staff login while enabled.</div>
                                        </div>
                                        <button class="btn btn-primary px-4">Save Changes</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ================= PENDING STAFF TAB ================= -->
                <div id="tab-pending" class="tab-section fade-in">

    <div class="card shadow-sm border-0">
        <div class="card-header bg-transparent py-3">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-person-check-fill me-2 text-primary"></i>
                Pending Staff Approval
            </h5>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>

                <tbody>
                <?php
                $pending = mysqli_query($conn, "SELECT * FROM users WHERE status='pending'");

                $i = 1; // serial number

                while ($row = mysqli_fetch_assoc($pending)) {
                ?>
                    <tr>
                        <!-- SERIAL NUMBER -->
                        <td class="ps-4 fw-bold text-muted"><?= $i++ ?></td>

                        <!-- NAME -->
                        <td><?= htmlspecialchars($row['name']) ?></td>

                        <!-- EMAIL -->
                        <td><?= htmlspecialchars($row['email']) ?></td>

                        <!-- ACTION BUTTONS -->
                        <td class="text-center">
                            <button class="btn btn-success btn-sm"
                                    onclick="approveUser(<?= $row['id'] ?>)">
                                Approve
                            </button>

                            <button class="btn btn-danger btn-sm"
                                    onclick="rejectUser(<?= $row['id'] ?>)">
                                Reject
                            </button>
                        </td>
                    </tr>
                <?php } ?>

                <!-- IF NO DATA -->
                <?php if ($i === 1) { ?>
                    <tr>
                        <td colspan="4" class="text-center text-muted py-4">
                            No pending staff requests
                        </td>
                    </tr>
                <?php } ?>
                </tbody>

            </table>
        </div>
    </div>

</div><!-- /tab-pending -->

            </div><!-- /container-fluid -->
        </main><!-- /main-content -->
    </div><!-- /wrapper -->

    <div class="modal fade" id="addProductModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold">Add New Product</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="addProductForm">
                        <div class="mb-3">
                            <label class="form-label">Product Name</label>
                            <input type="text" id="newProdName" class="form-control" placeholder="e.g. Wireless Headphones">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Category</label>
                            <select id="newProdCat" class="form-select">
                                <option value="Mobile">Mobile</option>
                                <option value="Laptops">Laptops</option>
                                <option value="Monitors">Monitors</option>
                                <option value="Watches">Watches</option>
                                <option value="Accessories">Accessories</option>
                                
                            </select>
                        </div>
                        <div class="row">
                            <div class="col-6 mb-3">
                                <label class="form-label">Price ($)</label>
                                <input type="number" id="newProdPrice" class="form-control" placeholder="0.00">
                            </div>
                            <div class="col-6 mb-3">
                                <label class="form-label">Initial Stock</label>
                                <input type="number" id="newProdStock" class="form-control" placeholder="0">
                            </div>
                        </div>
                        <div class="mb-3">
                           <label class="form-label">Product Image</label>
                            <input type="file" id="newProdImage" class="form-control">
                         </div>

                    </form>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" onclick="addProduct()">Save Product</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="addUserModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold">Add New Staff</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
 <form id="addUserForm">
    <div class="mb-3">
        <label class="form-label">Full Name</label>
        <input type="text" id="newUserName" name="name" class="form-control" placeholder="e.g. Sarah Connor" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Email Address</label>
        <input type="email" id="newUserEmail" name="email" class="form-control" placeholder="user@company.com" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Role</label>
        <select id="newUserRole" name="role" class="form-select">
            <option value="staff">Staff</option>
            <option value="manager">Manager</option>
            <option value="admin">Admin</option>
        </select>
    </div>
</form>

                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" onclick="addUser()">Create User</button>
                </div>
            </div>
        </div>
    </div>
  <!-- ⭐ ADD EDIT PRODUCT MODAL HERE ⭐ -->
<div class="modal fade" id="editProductModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Edit Product</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <input type="hidden" id="editProdId">

        <input type="text" id="editProdName" class="form-control mb-2" placeholder="Product Name">
        <input type="text" id="editProdCat" class="form-control mb-2" placeholder="Category">
        <input type="number" id="editProdPrice" class="form-control mb-2" placeholder="Price">
        <input type="number" id="editProdStock" class="form-control mb-2" placeholder="Stock">

        <input type="file" id="editProdImage" class="form-control">
      </div>

      <div class="modal-footer">
        <button class="btn btn-primary" onclick="updateProduct()">Update</button>
      </div>

    </div>
  </div>
</div>
<!-- Edit Order Modal -->
<div class="modal fade" id="editOrderModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Edit Order</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">

        <input type="hidden" id="editOrderId">

        <div class="mb-3">
          <label class="form-label">Customer Name</label>
          <input type="text" id="editOrderCustomer" class="form-control">
        </div>

        <div class="mb-3">
          <label class="form-label">Total Amount</label>
          <input type="number" id="editOrderTotal" class="form-control">
        </div>

      </div>

      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button class="btn btn-primary" onclick="updateOrder()">Save Changes</button>
      </div>

    </div>
  </div>
</div>

<!-- EXISTING SCRIPT (already in your file) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="js/admindashboard.js?v=1002"></script>

</body>
</html>
