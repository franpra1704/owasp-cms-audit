<?php
echo "<h1>Current Email</h1>";
if(file_exists("current_email.txt")){
    echo htmlspecialchars(file_get_contents("current_email.txt"));
} else {
    echo "No email set.";
}
?>
