<?php
<a href="signup.php"></a>
$host = "localhost";
$user = "root";
$pass = ""; // default for XAMPP/WAMP
$db   = "alumni_platform";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>
<?php
$conn = new mysqli("localhost", "root", "", "alumni_platform");
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
?>
