<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>User Management</title>

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- SweetAlert -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="container mt-5">

<div class="card shadow p-4 mb-4">
<h3 class="mb-3">Add User</h3>

<form action="create.php" method="POST">
<div class="row g-3">
<div class="col-md-4">
<input type="text" name="ime" class="form-control" placeholder="Ime" required>
</div>
<div class="col-md-4">
<input type="text" name="prezime" class="form-control" placeholder="Prezime" required>
</div>
<div class="col-md-4">
<input type="email" name="email" class="form-control" placeholder="Email" required>
</div>
<div class="col-md-6">
<input type="text" name="posao" class="form-control" placeholder="Posao" required>
</div>
<div class="col-md-6">
<input type="text" name="adresa" class="form-control" placeholder="Adresa" required>
</div>
</div>
<button class="btn btn-primary mt-3">Add User</button>
</form>
</div>

<div class="card shadow p-4">
<h3 class="mb-3">Users List</h3>

<input type="text" id="searchInput" class="form-control mb-3" placeholder="Search user...">

<?php include 'read.php'; ?>

</div>

</div>

<script src="assets/script.js"></script>
</body>
</html>