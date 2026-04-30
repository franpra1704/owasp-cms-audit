<?php
// Vulnerable endpoint - NO authentication
echo "<h1>Admin Panel (Vulnerable)</h1>";

if(isset($_GET['file'])){
    $file = $_GET['file'];
    echo "<pre>";
    system("cat " . $file);
    echo "</pre>";
}
?>
