<?php include 'includes/db.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ClinicCare | Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg-main: #f7faf5;          
            --bg-sidebar: #e8f5e3;       
            --girly-green: #65a30d;      
            --text-dark: #1e293b;        
            --text-leaf: #3f6212;        
            --text-muted: #84cc16;       
            --border-clean: #d9f99d;     
            --success-bg: #dcfce7;       
            --success-text: #15803d;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-main);
            color: var(--text-dark);
            overflow-x: hidden;
            margin: 0;
        }

        h1, h2, h3, .brand-title, .value {
            font-family: 'Fredoka', sans-serif;
            font-weight: 600;
        }

        /* ================= 🍏 FRESH LIME SIDEBAR ================= */
        .sidebar {
            width: 280px;
            height: calc(100vh - 40px);
            position: fixed;
            top: 20px;
            left: 20px;
            background-color: var(--bg-sidebar);
            border: 2px solid var(--border-clean);
            border-radius: 30px;
            padding: 2.2rem 1.1rem;
            display: flex;
            flex-direction: column;
            z-index: 1000;
            box-shadow: 0 12px 35px rgba(132, 204, 22, 0.06);
        }

        .sidebar .brand-title {
            color: var(--text-leaf);
            font-size: 1.5rem;
            margin-bottom: 1.8rem;
            display: flex;
            align-items: center;
            gap: 12px;
            padding-left: 0.5rem;
        }

        .sidebar .brand-title i {
            color: #ffffff;
            background: var(--girly-green);
            padding: 8px 12px;
            border-radius: 16px;
            box-shadow: 0 6px 15px rgba(163, 230, 53, 0.3);
        }

        .sidebar-menu {
            display: flex;
            flex-direction: column;
            gap: 0.4rem;
            flex-grow: 1;
            overflow-y: auto;
            padding-right: 4px;
        }

        .sidebar a {
            color: var(--text-leaf);
            text-decoration: none;
            padding: 0.75rem 1rem;
            border-radius: 16px;
            font-weight: 500;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: all 0.2s ease;
        }
        
        .sidebar a i {
            font-size: 1.15rem;
            color: var(--text-muted);
        }

        .sidebar a:hover {
            background: rgba(255, 255, 255, 0.6);
            color: var(--girly-green);
            transform: translateX(5px);
        }

        .sidebar a.dash-active {
            background: var(--girly-green) !important;
            color: #ffffff !important;
            font-weight: 600;
            box-shadow: 0 6px 18px rgba(101, 163, 13, 0.25);
        }

        .sidebar a.dash-active i { color: #ffffff !important; }

        .student-credit {
            background-color: rgba(255, 255, 255, 0.5);
            padding: 1rem;
            border-radius: 20px;
            margin-top: 1rem;
            border: 2px dashed var(--border-clean);
        }

        /* ================= ⚡ MAIN LAYOUT MATRIX ================= */
        .main {
            margin-left: 320px; /* Adjusted to prevent sidebar overlap */
            padding: 2.5rem 2.5rem 2.5rem 0;
            min-height: 100vh;
        }

        .aesthetic-banner {
            background: linear-gradient(135deg, #f0fdf4 0%, #d9f99d 100%);
            border-radius: 32px;
            padding: 2.5rem;
            margin-bottom: 2.5rem;
            border: 2px solid var(--border-clean);
            position: relative;
        }

        .aesthetic-banner h1 {
            color: var(--text-leaf);
            font-size: 2.2rem;
            margin-bottom: 0.5rem;
        }

        .cute-card {
            background-color: #ffffff;
            border: 2px solid var(--border-clean);
            border-radius: 24px;
            padding: 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 8px 25px rgba(63, 98, 18, 0.01);
            transition: all 0.25s ease;
            height: 100%;
        }

        .cute-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 25px rgba(101, 163, 13, 0.12);
        }

        .cute-card .value { font-size: 1.9rem; color: var(--text-dark); }
        .cute-card .label { color: var(--text-muted); font-size: 0.85rem; font-weight: 700; text-transform: uppercase; }

        .icon-bubble {
            width: 52px;
            height: 52px;
            border-radius: 18px;
            background-color: var(--bg-sidebar);
            color: var(--text-leaf);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
        }

        .content-panel {
            background-color: #ffffff;
            border: 2px solid var(--border-clean);
            border-radius: 28px;
            padding: 2rem;
        }

        .table thead th {
            background-color: var(--bg-sidebar) !important;
            color: var(--text-leaf) !important;
            font-weight: 700;
            font-size: 0.85rem;
            border-bottom: none !important;
            padding: 1rem;
        }

        .table tbody td { padding: 1.1rem 1rem; border-bottom: 2px solid var(--bg-main) !important; }
        .badge-soft-mint { background-color: var(--success-bg); color: var(--success-text); padding: 0.4rem 0.9rem; border-radius: 14px; font-weight: 700; font-size: 0.8rem; }

        @media (max-width: 992px) {
            .sidebar { width: 80px; padding: 2rem 0.4rem; align-items: center; left: 10px; top: 10px; height: calc(100vh - 20px); border-radius: 22px;}
            .sidebar h1 span, .sidebar a span, .student-credit { display: none; }
            .main { margin-left: 100px; padding: 1.5rem; }
            .sidebar .brand-title { justify-content: center; margin-bottom: 1.5rem; padding-left: 0; }
            .sidebar a { justify-content: center; padding: 0.9rem; }
        }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="brand-title">
        <i class="bi bi-capsule-drop-fill"></i> <span>ClinicCare</span>
    </div>

    <div class="sidebar-menu">
        <a href="index.php" class="dash-active">
            <i class="bi bi-grid-1x2-fill"></i> <span>Dashboard</span>
        </a>
        <a href="customers/index.php"><i class="bi bi-person-heart"></i> <span>Customers</span></a>
        <a href="categories/index.php"><i class="bi bi-tags-fill"></i> <span>Categories</span></a>
        <a href="employees/index.php"><i class="bi bi-person-workspace"></i> <span>Employees</span></a>
        <a href="products/index.php"><i class="bi bi-capsule"></i> <span>Products</span></a>
        <a href="orders/index.php"><i class="bi bi-receipt"></i> <span>Orders</span></a>
        <a href="orderdetails/index.php"><i class="bi bi-list-stars"></i> <span>Order Details</span></a>
        <a href="shippers/index.php"><i class="bi bi-speedometer2"></i> <span>Shippers</span></a>
        <a href="suppliers/index.php"><i class="bi bi-truck"></i> <span>Suppliers</span></a>
    </div>

    <div class="student-credit">
        <span class="d-block small fw-bold text-uppercase mb-1" style="font-size: 0.65rem; color: var(--text-muted);">Active Registry:</span>
        <p class="mb-0 fw-bold small" style="color: var(--text-leaf);">clinicdatabasesystem</p>
    </div>
</div>

<div class="main">
    <div class="container-fluid">
        <div class="aesthetic-banner">
            <h1>Clinic Dashboard 🍏</h1>
            <p class="mb-0 opacity-90" style="max-width: 650px; font-size: 0.98rem; line-height: 1.5;">
            </p>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-xl-3 col-sm-6">
                <div class="cute-card">
                    <div>
                        <span class="label">Total Products</span>
                        <span class="value d-block mt-1">1,420</span>
                    </div>
                    <div class="icon-bubble"><i class="bi bi-capsule"></i></div>
                </div>
            </div>
            <div class="col-xl-3 col-sm-6">
                <div class="cute-card">
                    <div>
                        <span class="label">Total Orders</span>
                        <span class="value d-block mt-1">842</span>
                    </div>
                    <div class="icon-bubble"><i class="bi bi-receipt-cutoff"></i></div>
                </div>
            </div>
            <div class="col-xl-3 col-sm-6">
                <div class="cute-card">
                    <div>
                        <span class="label">Active Suppliers</span>
                        <span class="value d-block mt-1">18</span>
                    </div>
                    <div class="icon-bubble"><i class="bi bi-truck"></i></div>
                </div>
            </div>
            <div class="col-xl-3 col-sm-6">
                <div class="cute-card">
                    <div>
                        <span class="label">Our Shippers</span>
                        <span class="value d-block mt-1">5</span>
                    </div>
                    <div class="icon-bubble"><i class="bi bi-shield-shaded"></i></div>
                </div>
            </div>
        </div>

        <div class="content-panel">
            <h3 class="mb-4" style="font-size: 1.2rem; color: var(--text-dark);">
                <i class="bi bi-activity text-success me-1"></i> Recent Operational Invoices
            </h3>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Target Customer</th>
                            <th>Shipper Selected</th>
                            <th>Workflow Status</th>
                            <th class="text-end">Billing Valuation</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="fw-bold" style="color: var(--text-muted);">#ORD-4029</td>
                            <td class="fw-bold">Sophia Garcia</td>
                            <td>FastSprout Delivery</td>
                            <td><span class="badge-soft-mint">Dispatched</span></td>
                            <td class="text-end fw-bold">₱1,450.00</td>
                        </tr>
                        <tr>
                            <td class="fw-bold" style="color: var(--text-muted);">#ORD-4030</td>
                            <td class="fw-bold">Chloe Alcantara</td>
                            <td>LimeCargo Express</td>
                            <td><span class="badge-soft-mint">Dispatched</span></td>
                            <td class="text-end fw-bold">₱680.00</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>