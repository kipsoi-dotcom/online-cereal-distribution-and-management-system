<?php
if (session_status() === PHP_SESSION_NONE) session_start();
// safe display name
$admin_name = isset($_SESSION['admin_name']) ? htmlspecialchars($_SESSION['admin_name']) : 'Guest';
// figure active page for simple active link highlight
$cur = basename($_SERVER['PHP_SELF']);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>OCDMS — Cereal System</title>

  <!-- Bootstrap + Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

  <!-- Chart.js (available to all pages) -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <style>
    /* Agriculture theme: green + gold, soft corners */
    :root {
      --agri-green: #1f6f3a;
      --agri-gold: #d4a017;
      --card-bg: #ffffff;
    }
    body { background: linear-gradient(180deg, #f3fbf6 0%, #ffffff 100%); font-family: Inter, system-ui, -apple-system, "Segoe UI", Roboto, Arial; }
    .navbar-agri { background: linear-gradient(90deg, rgba(31,111,58,1) 0%, rgba(26,83,44,1) 100%); }
    .navbar-agri .navbar-brand { color: #fff; font-weight:700; letter-spacing: .4px; }
    .nav-link.active { color: var(--agri-gold) !important; font-weight:600; }
    .card-agri { background: var(--card-bg); border-radius: 12px; box-shadow: 0 6px 20px rgba(20,60,30,0.05); }
    .brand-badge { background: rgba(255,255,255,0.06); padding:6px 10px; border-radius:8px; color:#fff; font-weight:600; }
    .quick-btn { background: linear-gradient(90deg, #2aa14f, #1f6f3a); color:#fff; border-radius:8px; padding:8px 14px; text-decoration:none; display:inline-block; }
    footer.footer-small { font-size: .9rem; color:#6b6b6b; padding:18px 0; }
    @media (max-width:575px) { .nav-item { margin-bottom:.25rem; } }
  </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-agri shadow-sm">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="dashboard.php">
      <span style="font-size:1.25rem;">🌾</span>
      <span class="ms-2">Cereal System</span>
      <span class="ms-3 brand-badge">OCDMS</span>
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
      <span class="navbar-toggler-icon" style="color:#fff"></span>
    </button>

    <div class="collapse navbar-collapse" id="navMain">
      <ul class="navbar-nav ms-auto align-items-lg-center">
        <li class="nav-item"><a class="nav-link <?php if($cur==='dashboard.php') echo 'active'; ?>" href="dashboard.php">Dashboard</a></li>
        <li class="nav-item"><a class="nav-link <?php if($cur==='products.php') echo 'active'; ?>" href="products.php">Products</a></li>
        <li class="nav-item"><a class="nav-link <?php if($cur==='add_product.php') echo 'active'; ?>" href="add_product.php">Add Product</a></li>
        <li class="nav-item"><a class="nav-link <?php if($cur==='new_sale.php') echo 'active'; ?>" href="new_sale.php">New Sale</a></li>
        <li class="nav-item"><a class="nav-link <?php if($cur==='sales.php') echo 'active'; ?>" href="sales.php">Sales</a></li>
        <li class="nav-item"><a class="nav-link <?php if($cur==='report.php' || $cur==='export_report_pdf.php') echo 'active'; ?>" href="report.php">Reports</a></li>
        <li class="nav-item dropdown ms-3">
          <a class="nav-link dropdown-toggle text-white" href="#" id="userMenu" role="button" data-bs-toggle="dropdown">
            <i class="fa fa-user-circle"></i> <?php echo $admin_name; ?>
          </a>
          <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item" href="profile.php">Profile</a></li>
            <li><a class="dropdown-item" href="settings.php">Settings</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item text-danger" href="logout.php">Logout</a></li>
          </ul>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- page container (pages start content here) -->
<main class="container my-4">
