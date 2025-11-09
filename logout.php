<?php
require_once __DIR__ . '/init.php';
// Clear remember cookie if present
if (function_exists('delete_cookie')) {
	delete_cookie('remember');
} else {
	// fallback
	setcookie('remember', '', time() - 3600, '/');
	unset($_COOKIE['remember']);
}

// Unset all session values and destroy the session
$_SESSION = [];
if (ini_get('session.use_cookies')) {
	$params = session_get_cookie_params();
	setcookie(session_name(), '', time() - 42000,
		$params['path'], $params['domain'], $params['secure'], $params['httponly']
	);
}
session_destroy();
header('Location: index.php');
exit();
?>
