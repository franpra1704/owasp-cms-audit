<?php
echo "<h1>Change Email</h1>";

if(isset($_GET['email'])){
    $email = $_GET['email'];
    file_put_contents("current_email.txt", $email);
    echo "Email changed to: " . htmlspecialchars($email);
}
?>
