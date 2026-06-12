<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'staff') {
    header("Location: login.php");
    exit;
}
include "config/db.php";

$uid  = (int) $_SESSION['user_id'];

// Fetch full user profile from DB
$stmt = $conn->prepare("SELECT id, name, email, phone, address, department, dob, role, status FROM users WHERE id = ?");
$stmt->bind_param("i", $uid);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

$staffName     = htmlspecialchars($user['name']       ?? 'Staff');
$staffEmail    = htmlspecialchars($user['email']      ?? '');
$staffPhone    = htmlspecialchars($user['phone']      ?? '');
$staffAddress  = htmlspecialchars($user['address']    ?? '');
$staffDept     = htmlspecialchars($user['department'] ?? 'General');
$staffDob      = htmlspecialchars($user['dob']        ?? '');
$staffInitials = strtoupper(substr($staffName, 0, 1));
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>IMS Staff Portal</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="staffdashboard.css?v=1001">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <style>
        @keyframes spin { 100% { transform: rotate(360deg); } }
        .spin { display: inline-block; animation: spin 0.6s linear infinite; }
        .live-dot {
            width: 8px; height: 8px; background: #198754;
            border-radius: 50%; display: inline-block;
            animation: pulse 1.5s infinite;
        }
        @keyframes pulse { 0%,100%{opacity:1} 50%{opacity:.3} }
        .stat-refreshing { opacity: 0.5; transition: opacity .3s; }
    </style>
</head>
<body>

<div class="wrapper">
    <aside id="sidebar" class="sidebar">
        <div class="sidebar-header">
            <div class="brand d-flex align-items-center gap-2">
                <div class="logo-icon bg-success text-white rounded p-1"><i class="bi bi-box-seam"></i></div>
                <span class="brand-text fw-bold">Invexa Staff</span>
            </div>
            <button class="btn btn-sm btn-icon d-lg-none" onclick="toggleSidebar()">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <ul class="sidebar-nav list-unstyled">
            <li class="nav-label">Workspace</li>
            <li><a class="nav-link active" onclick="switchTab('dashboard', this)"><i class="bi bi-grid-1x2-fill"></i> <span>Overview</span></a></li>
            <li><a class="nav-link" onclick="switchTab('tasks', this)"><i class="bi bi-list-check"></i> <span>My Tasks</span> <span class="badge bg-danger ms-auto" id="nav-task-badge">0</span></a></li>
            <li><a class="nav-link" onclick="switchTab('inventory', this)"><i class="bi bi-box-seam-fill"></i> <span>Inventory</span></a></li>
            <li><a class="nav-link" onclick="switchTab('orders', this)"><i class="bi bi-cart-check-fill"></i> <span>Orders</span> <span class="badge bg-danger ms-auto" id="nav-order-badge">0</span></a></li>
            <li><a class="nav-link" onclick="switchTab('reports', this)"><i class="bi bi-bar-chart-fill"></i> <span>Reports</span></a></li>
            <li class="nav-label mt-3">Personal</li>
            <li><a class="nav-link" onclick="switchTab('profile', this)"><i class="bi bi-person-circle"></i> <span>My Profile</span></a></li>
            <li><a class="nav-link" onclick="switchTab('help', this)"><i class="bi bi-question-circle-fill"></i> <span>Help & Support</span></a></li>
        </ul>

        <div class="sidebar-footer">
            <div class="user-mini-profile d-flex align-items-center gap-2 mb-3">
                <div class="avatar bg-success text-white rounded-circle d-flex justify-content-center align-items-center fw-bold" style="width:35px;height:35px"><?= $staffInitials ?></div>
                <div class="user-info">
                    <small class="d-block text-muted">Logged in as</small>
                    <span class="fw-semibold"><?= $staffName ?></span>
                </div>
            </div>
            <a href="logout.php" class="btn btn-outline-danger w-100">
                <i class="bi bi-box-arrow-right"></i> <span class="ms-1">Logout</span>
            </a>
        </div>
    </aside>

    <main class="main-content">
        <header class="topbar d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-icon d-lg-none" onclick="toggleSidebar()">
                    <i class="bi bi-list fs-4"></i>
                </button>
                <h5 class="mb-0 fw-semibold" id="page-title">Staff Overview</h5>
            </div>

            <div class="d-flex align-items-center gap-3 right-actions">
                <div class="search-bar d-none d-md-block">
                    <div class="input-group">
                        <input type="text" class="form-control" id="global-search"
                               placeholder="Quick find product..."
                               oninput="handleGlobalSearch()" onkeyup="handleGlobalSearch()">
                        <button class="btn btn-outline-secondary" onclick="handleGlobalSearch()" title="Search">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </div>

                <!-- Live indicator -->
                <span class="d-none d-md-flex align-items-center gap-1 small text-muted">
                    <span class="live-dot"></span> Live &nbsp;|&nbsp; Refresh in <span id="refresh-countdown" class="fw-semibold text-success">30s</span>
                </span>

                <button class="btn btn-icon border-0" onclick="toggleTheme()" title="Switch Theme">
                    <i class="bi bi-moon-stars" id="theme-icon"></i>
                </button>
            </div>
        </header>

        <div class="container-fluid p-4">

            <!-- ==================== OVERVIEW TAB ==================== -->
            <div id="tab-dashboard" class="tab-section active-tab fade-in">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0">Live Overview</h6>
                    <small class="text-muted">Last updated: <span id="last-updated">—</span></small>
                </div>

                <div class="row g-4 mb-4">
                    <div class="col-12 col-sm-6 col-xl-3">
                        <div class="stat-card">
                            <div class="icon-box bg-primary-subtle text-primary"><i class="bi bi-box-seam"></i></div>
                            <div>
                                <p class="text-muted mb-0 small">Total Products</p>
                                <h3 class="fw-bold mb-0" id="dash-total-products">—</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 col-xl-3">
                        <div class="stat-card">
                            <div class="icon-box bg-success-subtle text-success"><i class="bi bi-receipt"></i></div>
                            <div>
                                <p class="text-muted mb-0 small">Today's Orders</p>
                                <h3 class="fw-bold mb-0" id="dash-today-orders">—</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 col-xl-3">
                        <div class="stat-card">
                            <div class="icon-box bg-warning-subtle text-warning"><i class="bi bi-clock-history"></i></div>
                            <div>
                                <p class="text-muted mb-0 small">Pending Orders</p>
                                <h3 class="fw-bold mb-0" id="dash-pending-orders">—</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 col-xl-3">
                        <div class="stat-card">
                            <div class="icon-box bg-danger-subtle text-danger"><i class="bi bi-exclamation-circle"></i></div>
                            <div>
                                <p class="text-muted mb-0 small">Low / Out of Stock</p>
                                <h3 class="fw-bold text-danger mb-0" id="dash-low-stock">—</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 col-xl-3">
             <div class="stat-card">
                <div class="icon-box bg-success-subtle text-success">
                    <i class="bi bi-currency-rupee"></i>
                </div>
              <div>
                  <p class="text-muted mb-0 small">Today's Revenue</p>
                <h3 class="fw-bold text-success mb-0" id="dash-today-revenue">—</h3>
             </div>
          </div>
</div>
                </div>

                <!-- Recent Orders -->
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-transparent border-0 py-3 d-flex justify-content-between align-items-center">
                        <h6 class="mb-0 fw-bold">Recent Orders</h6>
                        <button class="btn btn-sm btn-outline-secondary" onclick="loadStats()">
                            <i class="bi bi-arrow-clockwise"></i> Refresh
                        </button>
                    </div>
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr><th class="ps-4">Order ID</th><th>Customer</th><th>Amount</th><th>Date</th><th>Status</th></tr>
                            </thead>
                            <tbody id="recent-orders-body">
                              <tr>
                                   <td colspan="5" class="text-center text-muted py-4">
                                        Loading orders...
                                     </td>
                                 </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Charts Row -->
                <div class="row g-4 mt-2">
                    <div class="col-12 col-lg-8">
                        <div class="card shadow-sm border-0">
                            <div class="card-header bg-transparent border-0 py-3 d-flex justify-content-between align-items-center">
                                <h6 class="mb-0 fw-bold"><i class="bi bi-bar-chart-line me-2 text-primary"></i>Orders – Last 30 Days</h6>
                                <small class="text-muted" id="chart-updated">—</small>
                            </div>
                            <div class="card-body">
                                <canvas id="ordersChart" height="100"></canvas>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-lg-4">
                        <div class="card shadow-sm border-0">
                            <div class="card-header bg-transparent border-0 py-3">
                                <h6 class="mb-0 fw-bold"><i class="bi bi-currency-rupee me-2 text-success"></i>Revenue – Last 30 Days</h6>
                            </div>
                            <div class="card-body">
                                <canvas id="revenueChart" height="200"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ==================== TASKS TAB ==================== -->
            <div id="tab-tasks" class="tab-section fade-in">
                <!-- Filter + header row -->
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
                    <div>
                        <h5 class="mb-0 fw-bold">My Tasks</h5>
                        <small class="text-muted" id="task-subtitle">Loading...</small>
                    </div>
                    <div class="d-flex gap-2 flex-wrap align-items-center">
                        <!-- Filter buttons -->
                        <div class="btn-group btn-group-sm" role="group">
                            <button class="btn btn-outline-secondary active" id="filter-all"    onclick="setTaskFilter('all')">All</button>
                            <button class="btn btn-outline-secondary"        id="filter-pending" onclick="setTaskFilter('pending')">Pending</button>
                            <button class="btn btn-outline-secondary"        id="filter-done"    onclick="setTaskFilter('done')">Done</button>
                        </div>
                        <!-- Search tasks -->
                        <div class="input-group input-group-sm" style="max-width:200px">
                            <span class="input-group-text"><i class="bi bi-search"></i></span>
                            <input type="text" class="form-control" id="task-search"
                                   placeholder="Search tasks..."
                                   oninput="renderTaskList()" onkeyup="renderTaskList()">
                        </div>
                        <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addTaskModal">
                            <i class="bi bi-plus-lg"></i> Add Task
                        </button>
                    </div>
                </div>

                <div class="card shadow-sm border-0">
                    <div id="task-list" class="list-group list-group-flush">
                        <div class="text-center text-muted py-5"><div class="spinner-border spinner-border-sm me-2"></div>Loading tasks...</div>
                    </div>
                </div>
            </div>

            <!-- ==================== ADD TASK MODAL ==================== -->
            <div class="modal fade" id="addTaskModal" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title fw-bold"><i class="bi bi-plus-circle me-2"></i>Add New Task</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Task Title <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="new-task-title" placeholder="What needs to be done?">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Description</label>
                                <textarea class="form-control" id="new-task-desc" rows="2" placeholder="Optional details..."></textarea>
                            </div>
                            <div class="row g-3">
                                <div class="col-6">
                                    <label class="form-label fw-semibold">Priority</label>
                                    <select class="form-select" id="new-task-priority">
                                        <option value="High">🔴 High</option>
                                        <option value="Medium" selected>🟡 Medium</option>
                                        <option value="Low">🟢 Low</option>
                                    </select>
                                </div>
                                <div class="col-6">
                                    <label class="form-label fw-semibold">Due</label>
                                    <input type="text" class="form-control" id="new-task-due" placeholder="e.g. 5:00 PM, EOD, Tomorrow">
                                </div>
                            </div>
                            <div id="add-task-error" class="alert alert-danger d-none mt-3 py-2"></div>
                        </div>
                        <div class="modal-footer">
                            <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button class="btn btn-primary" id="btn-add-task" onclick="addTask()">
                                <i class="bi bi-check-lg"></i> Add Task
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ==================== EDIT TASK MODAL ==================== -->
            <div class="modal fade" id="editTaskModal" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title fw-bold"><i class="bi bi-pencil me-2"></i>Edit Task</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <input type="hidden" id="edit-task-id">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Task Title <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="edit-task-title">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Description</label>
                                <textarea class="form-control" id="edit-task-desc" rows="2"></textarea>
                            </div>
                            <div class="row g-3">
                                <div class="col-6">
                                    <label class="form-label fw-semibold">Priority</label>
                                    <select class="form-select" id="edit-task-priority">
                                        <option value="High">🔴 High</option>
                                        <option value="Medium">🟡 Medium</option>
                                        <option value="Low">🟢 Low</option>
                                    </select>
                                </div>
                                <div class="col-6">
                                    <label class="form-label fw-semibold">Due</label>
                                    <input type="text" class="form-control" id="edit-task-due">
                                </div>
                            </div>
                            <div id="edit-task-error" class="alert alert-danger d-none mt-3 py-2"></div>
                        </div>
                        <div class="modal-footer">
                            <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button class="btn btn-primary" onclick="saveTaskEdit()">
                                <i class="bi bi-check-lg"></i> Save Changes
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ==================== ORDERS TAB ==================== -->
            <div id="tab-orders" class="tab-section fade-in">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-transparent py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <h6 class="mb-0 fw-bold">Recent Orders</h6>
                        <div class="d-flex gap-2">
                            <button class="btn btn-sm btn-outline-secondary" onclick="renderOrders()">
                                <i class="bi bi-arrow-clockwise"></i> Refresh
                            </button>
                            <a href="pos.php" class="btn btn-sm btn-primary">
                                <i class="bi bi-plus-lg"></i> New Order
                            </a>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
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
                            <tbody id="orders-table-body">
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        Loading orders...
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- ==================== INVENTORY TAB ==================== -->
            <div id="tab-inventory" class="tab-section fade-in">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-transparent border-0 d-flex flex-wrap justify-content-between align-items-center py-3 gap-2">
                        <h5 class="mb-0 fw-bold">Inventory Lookup</h5>
                        <div class="input-group" style="max-width:300px">
                            <span class="input-group-text"><i class="bi bi-search"></i></span>
                            <input type="text" class="form-control" id="inventory-search"
                                   placeholder="Search product, SKU..."
                                   oninput="filterInventory()" onkeyup="filterInventory()">
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-striped align-middle mb-0">
                                <thead class="table-dark small">
                                    <tr><th class="ps-4">SKU</th><th>Product</th><th>Category</th><th>Qty</th><th>Price</th><th>Status</th></tr>
                                </thead>
                                <tbody id="inventory-table-body">
                                    <tr><td colspan="6" class="text-center text-muted py-4">Loading...</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ==================== PROFILE TAB ==================== -->
            <div id="tab-profile" class="tab-section fade-in">
                <div class="row g-4">
                    <!-- Left card -->
                    <div class="col-md-4">
                        <div class="card shadow-sm border-0 text-center p-4">
                            <div class="position-relative d-inline-block">
                                <div class="avatar bg-success text-white mx-auto mb-3 rounded-circle d-flex align-items-center justify-content-center fw-bold"
                                     style="width:100px;height:100px;font-size:2.5rem"><?= $staffInitials ?></div>
                                <span class="position-absolute bottom-0 end-0 bg-success p-2 border border-light rounded-circle"></span>
                            </div>
                            <h4 class="fw-bold mb-0" id="profile-display-name"><?= $staffName ?></h4>
                            <p class="text-muted mb-2" id="profile-display-dept"><?= $staffDept ?></p>
                            <div class="d-flex justify-content-center gap-2 mb-3">
                                <span class="badge bg-secondary-subtle text-secondary-emphasis">ID: <?= $uid ?></span>
                                <span class="badge bg-success-subtle text-success-emphasis">Active</span>
                            </div>

                            <hr class="my-3">

                            <!-- Activity log -->
                            <div class="text-start">
                                <p class="fw-bold small text-uppercase text-muted mb-2">Recent Activity</p>
                                <div id="profile-activity-log" class="small">
                                    <span class="text-muted">Loading...</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right card -->
                    <div class="col-md-8">
                        <div class="card shadow-sm border-0">
                            <div class="card-header bg-transparent border-0 py-3 d-flex justify-content-between align-items-center">
                                <h6 class="mb-0 fw-bold">Personal Information</h6>
                                <div class="d-flex gap-2">
                                    <button class="btn btn-sm btn-outline-secondary" onclick="toggleProfileEdit()">
                                        <i class="bi bi-pencil"></i> <span id="btn-edit-text">Edit</span>
                                    </button>
                                    <button class="btn btn-sm btn-success d-none" id="btn-save-profile" onclick="saveProfile()">
                                        <i class="bi bi-check-lg"></i> Save Changes
                                    </button>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row mb-3">
                                    <div class="col-md-6 mb-3 mb-md-0">
                                        <label class="form-label text-muted small">Full Name</label>
                                        <input type="text" class="form-control" id="p-name" value="<?= $staffName ?>" readonly>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label text-muted small">Email Address</label>
                                        <input type="email" class="form-control bg-light" value="<?= $staffEmail ?>" readonly disabled>
                                        <small class="text-muted">Email cannot be changed</small>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-md-6 mb-3 mb-md-0">
                                        <label class="form-label text-muted small">Phone Number</label>
                                        <input type="text" class="form-control" id="p-phone" value="<?= $staffPhone ?>" readonly>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label text-muted small">Department</label>
                                        <input type="text" class="form-control bg-light" value="<?= $staffDept ?>" readonly disabled>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-md-6 mb-3 mb-md-0">
                                        <label class="form-label text-muted small">Address</label>
                                        <input type="text" class="form-control" id="p-address" value="<?= $staffAddress ?>" readonly>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label text-muted small">Date of Birth</label>
                                        <input type="text" class="form-control bg-light" value="<?= $staffDob ?>" readonly disabled>
                                    </div>
                                </div>
                                <!-- Save feedback -->
                                <div id="profile-save-msg" class="d-none"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ==================== REPORTS TAB ==================== -->
            <div id="tab-reports" class="tab-section fade-in">
                <!-- Header -->
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
                    <div>
                        <h5 class="mb-0 fw-bold">Reports & Analytics</h5>
                        <small class="text-muted">Monthly summary, charts and data export</small>
                    </div>
                    <div class="d-flex gap-2 align-items-center flex-wrap">
                        <label class="fw-semibold small me-1">Month:</label>
                        <input type="month" class="form-control form-control-sm" id="report-month" style="width:170px">
                        <button class="btn btn-sm btn-outline-primary" onclick="loadMonthlySummary()">
                            <i class="bi bi-search me-1"></i>Load
                        </button>
                        <button class="btn btn-sm btn-danger" onclick="exportReport('pdf')">
                            <i class="bi bi-file-earmark-pdf me-1"></i>Export PDF
                        </button>
                        <button class="btn btn-sm btn-success" onclick="exportReport('excel')">
                            <i class="bi bi-file-earmark-spreadsheet me-1"></i>Export Excel
                        </button>
                    </div>
                </div>

                <!-- Summary Cards -->
                <div class="row g-3 mb-4" id="report-summary-cards">
                    <div class="col-12 text-center text-muted py-4">Select a month and click Load.</div>
                </div>

                <!-- Charts Row -->
                <div class="row g-4 mb-4" id="report-charts-row" style="display:none!important">
                    <div class="col-12 col-lg-8">
                        <div class="card shadow-sm border-0">
                            <div class="card-header bg-transparent border-0 py-3">
                                <h6 class="mb-0 fw-bold"><i class="bi bi-graph-up me-2 text-primary"></i>Daily Orders This Month</h6>
                            </div>
                            <div class="card-body">
                                <canvas id="reportOrdersChart" height="100"></canvas>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-lg-4">
                        <div class="card shadow-sm border-0">
                            <div class="card-header bg-transparent border-0 py-3">
                                <h6 class="mb-0 fw-bold"><i class="bi bi-pie-chart me-2 text-success"></i>Order Status Mix</h6>
                            </div>
                            <div class="card-body d-flex justify-content-center">
                                <canvas id="reportStatusChart" height="200" style="max-width:220px"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Monthly Orders Table -->
                <div class="card shadow-sm border-0" id="report-table-card" style="display:none">
                    <div class="card-header bg-transparent border-0 py-3 d-flex justify-content-between align-items-center">
                        <h6 class="mb-0 fw-bold">Daily Breakdown</h6>
                        <span class="badge bg-secondary-subtle text-secondary-emphasis" id="report-month-label">—</span>
                    </div>
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">Date</th>
                                    <th>Orders</th>
                                    <th>Revenue (Paid)</th>
                                </tr>
                            </thead>
                            <tbody id="report-daily-body">
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- ==================== HELP TAB ==================== -->
            <div id="tab-help" class="tab-section fade-in">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="text-center mb-5">
                            <i class="bi bi-life-preserver display-4 text-primary mb-3"></i>
                            <h3 class="fw-bold">How can we help?</h3>
                            <p class="text-muted">Search the knowledge base or contact admin support.</p>
                            <div class="input-group mb-4 mx-auto shadow-sm" style="max-width:500px">
                                <input type="text" class="form-control" id="help-search-input"
                                       placeholder="Try: stock, shift, login, task..."
                                       onkeyup="if(event.key==='Enter') handleHelpSearch()">
                                <button class="btn btn-primary" onclick="handleHelpSearch()">Search</button>
                            </div>
                            <div id="help-results" class="text-start"></div>
                        </div>

                        <div class="row g-4 mb-5">
                            <div class="col-md-4">
                                <div class="card h-100 border-0 shadow-sm text-center p-3" onclick="window.location.href='staff/user_guide.php'">
                                    <div class="card-body">
                                        <i class="bi bi-book fs-1 text-info mb-2"></i>
                                        <h6 class="fw-bold">User Guide</h6>
                                        <p class="small text-muted mb-0">Learn how to use the IMS system.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card h-100 border-0 shadow-sm text-center p-3" 
                                                         onclick="window.location.href='staff/submit_ticket.php'">
                                    <div class="card-body">
                                        <i class="bi bi-ticket-perforated fs-1 text-warning mb-2"></i>
                                        <h6 class="fw-bold">Submit Ticket</h6>
                                        <p class="small text-muted mb-0">Report a technical issue to IT support.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
    <div class="card h-100 border-0 shadow-sm text-center p-3"
         onclick="window.location.href='staff/contact_hr.php'">
        <div class="card-body">
            <i class="bi bi-people fs-1 text-success mb-2"></i>
            <h6 class="fw-bold">Contact HR</h6>
            <p class="small text-muted mb-0">Questions about shifts or payroll.</p>
        </div>
    </div>
</div>
                        </div>

                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-transparent border-0 py-3">
                                <h6 class="mb-0 fw-bold">Frequently Asked Questions</h6>
                            </div>
                            <div class="accordion accordion-flush" id="faqAccordion">
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                            How do I request a shift change?
                                        </button>
                                    </h2>
                                    <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">Contact your Shift Manager directly or submit a support ticket above.</div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                            The inventory count looks wrong. What do I do?
                                        </button>
                                    </h2>
                                    <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">Search for the item in the Inventory tab and report it to the Admin. Do not adjust stock manually without approval.</div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                            How do I update my phone or address?
                                        </button>
                                    </h2>
                                    <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">Go to My Profile tab, click the Edit button, update your details, and click Save Changes.</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div><!-- /container-fluid -->
    </main>
</div>

<!-- ==================== EDIT ORDER MODAL ==================== -->
<div class="modal fade" id="editOrderModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Edit Order</h5>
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
                    <input type="number" id="editOrderTotal" class="form-control" min="0" step="0.01">
                </div>
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button class="btn btn-primary" onclick="updateOrder()">Save Changes</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- ADD THIS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script src="js/staffdashboard.js?v=1001"></script>
</body>
</html>
