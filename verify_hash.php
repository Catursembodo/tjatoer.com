<?php
$password = 'admin';
$hash = '$2y$10$CFg4NK83Cpxb2bR5kQSH3.8FObdM.SHWuQYL7MefYzY.ggseLbg4m';

if (password_verify($password, $hash)) {
    echo "Hash is correct for 'admin'\n";
} else {
    echo "Hash is incorrect for 'admin'\n";
}

// Generate a new hash for 'admin'
$new_hash = password_hash($password, PASSWORD_DEFAULT);
echo "New hash for 'admin': " . $new_hash . "\n";
?>
