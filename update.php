<?php
include 'config.php';

$id = $_GET['id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $ime = $_POST['ime'];
    $prezime = $_POST['prezime'];
    $email = $_POST['email'];
    $posao = $_POST['posao'];
    $adresa = $_POST['adresa'];

    $stmt = $conn->prepare("UPDATE users SET ime=?, prezime=?, email=?, posao=?, adresa=? WHERE id=?");
    $stmt->bind_param("sssssi", $ime, $prezime, $email, $posao, $adresa, $id);
    $stmt->execute();

    header("Location: index.php");
    exit();
}

$result = $conn->query("SELECT * FROM users WHERE id=$id");
$row = $result->fetch_assoc();
?>

<form method="POST" class="container mt-5">
<div class="card p-4 shadow">
<h3 class="mb-3">Update User</h3>

<div class="mb-3">
<input type="text" name="ime" class="form-control" value="<?php echo $row['ime']; ?>" required>
</div>

<div class="mb-3">
<input type="text" name="prezime" class="form-control" value="<?php echo $row['prezime']; ?>" required>
</div>

<div class="mb-3">
<input type="email" name="email" class="form-control" value="<?php echo $row['email']; ?>" required>
</div>

<div class="mb-3">
<input type="text" name="posao" class="form-control" value="<?php echo $row['posao']; ?>" required>
</div>

<div class="mb-3">
<input type="text" name="adresa" class="form-control" value="<?php echo $row['adresa']; ?>" required>
</div>

<button type="submit" class="btn btn-primary">Update</button>
</div>
</form>