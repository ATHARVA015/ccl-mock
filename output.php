<?php
// Check if POST data exists
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $username = $_POST['username'];

    echo "<html><head><link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css' rel='stylesheet'></head><body class='container mt-5'>";
    echo "<div class='alert alert-success'><h1>Registration Data (via AJAX)</h1></div>";
    echo "<table class='table table-bordered'>";
    echo "<tr><th>Field</th><th>Value</th></tr>";
    echo "<tr><td>Name</td><td>$name</td></tr>";
    echo "<tr><td>Email</td><td>$email</td></tr>";
    echo "<tr><td>Username</td><td>$username</td></tr>";
    echo "</table>";
    echo "<button class='btn btn-secondary' onclick='window.close()'>Close Window</button>";
    echo "</body></html>";
}
?>