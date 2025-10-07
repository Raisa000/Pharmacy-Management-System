<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>
<!doctype html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Philanthropic Pharmacy</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="/public/style.css" />
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
<div class="container-fluid">
<a class="navbar-brand" href="../public/dashboard.php">Philanthropic Pharmacy</a>
<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-controls="nav" aria-expanded="false" aria-label="Toggle navigation">
<span class="navbar-toggler-icon"></span>
</button>
<div class="collapse navbar-collapse" id="nav">
<ul class="navbar-nav me-auto">
<li class="nav-item"><a class="nav-link" href="../public/medications_index.php">Medications</a></li>
<li class="nav-item"><a class="nav-link" href="../public/sales_index.php">Sales</a></li>
<li class="nav-item"><a class="nav-link" href="../public/prescriptions_index.php">Prescriptions</a></li>
</ul>
<div class="text-white">
<?php if(isset($_SESSION['name'])): ?>
Hello, <strong><?php echo htmlspecialchars($_SESSION['name']); ?></strong>
<a class="btn btn-outline-light btn-sm ms-2" href="../public/logout.php">Logout</a>
<?php else: ?>
<a class="btn btn-outline-light btn-sm" href="/public/login.php">Login</a>
<?php endif; ?>
</div>
</div>
</div>
</nav>
<div class="container my-4">

