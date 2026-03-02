<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $ime = $_POST['ime'];
    $prezime = $_POST['prezime'];
    $email = $_POST['email'];
    $posao = $_POST['posao'];
    $adresa = $_POST['adresa'];

    $stmt = $conn->prepare("INSERT INTO users (ime, prezime, email, posao, adresa) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $ime, $prezime, $email, $posao, $adresa);

    if ($stmt->execute()) {
        header("Location: index.php");
        exit();
    } else {
        echo "Greška: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>