<?php
echo "<h1>Search</h1>";

if(isset($_GET['q'])){
    $q = $_GET['q'];
    echo "You searched: " . $q;
}
?>
