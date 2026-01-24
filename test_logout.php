<?php
echo "Logout successful! Session destroyed.";
echo "<br><br>";
echo "Session data: " . print_r($_SESSION, true);
echo "<br><br>";
echo '<a href="login.php">Go to Login</a>';
?>
