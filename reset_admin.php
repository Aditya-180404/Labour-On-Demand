<?php
if (php_sapi_name() !== 'cli') {
    http_response_code(403);
    exit('Forbidden: Run this script from the command line.');
}
define('EXECUTION_ALLOWED', true);
require_once __DIR__ . '/config/db.php';
// Reset Admin Password to 'password'
$password = 'password';
$hashed_password = password_hash($password, PASSWORD_DEFAULT);
$stmt = $pdo->prepare("UPDATE admin SET password = ? WHERE username = 'admin'");
if ($stmt->execute([$hashed_password])) {
    echo "Admin password reset successfully to 'password'.";
} else {
    echo "Failed to reset password.";
}
?>
