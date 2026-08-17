<?php
// profile_vulnerable.php
// UNSAFE VERSION, for demonstration only.
// Displays a student's name without any output encoding.

$fullName = $_POST['full_name'] ?? 'Guest';

echo "<div class='user_profile'>";
echo "<h3>Welcome, " . $fullName . "</h3>"; // UNSAFE: raw output, no encoding
echo "</div>";
