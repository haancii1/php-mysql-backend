<?php
$sql = "SELECT * FROM users";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<table class='table table-bordered table-hover' id='userTable'>
    <thead class='table-dark'>
    <tr>
    <th>ID</th>
    <th>Ime</th>
    <th>Prezime</th>
    <th>Email</th>
    <th>Posao</th>
    <th>Adresa</th>
    <th>Created At</th>
    <th>Action</th>
    </tr>
    </thead>
    <tbody>";

    while($row = $result->fetch_assoc()) {
        echo "<tr>
        <td>".$row["id"]."</td>
        <td>".$row["ime"]."</td>
        <td>".$row["prezime"]."</td>
        <td>".$row["email"]."</td>
        <td>".$row["posao"]."</td>
        <td>".$row["adresa"]."</td>
        <td>".$row["created_at"]."</td>
        <td>
            <a href='update.php?id=".$row["id"]."' class='btn btn-warning btn-sm'>Edit</a>
            <button class='btn btn-danger btn-sm deleteBtn' data-id='".$row["id"]."'>Delete</button>
        </td>
        </tr>";
    }

    echo "</tbody></table>";
} else {
    echo "<div class='alert alert-info'>No users found.</div>";
}
?>