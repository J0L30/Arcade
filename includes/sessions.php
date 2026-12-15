<?php

// Resolve the logged-in user for this request and define USER_ADMIN.
// Included from init.php after the User class and the helpers are loaded.

$login_user = null;

if (isset($_SESSION['username']) && $_SESSION['username'] !== '') {
	$ca_session_user = User::getByUsername($_SESSION['username']);
	if ($ca_session_user) {
		$login_user = $ca_session_user;
	} else {
		// The user was removed from the database.
		unset($_SESSION['username']);
	}
}

if (!defined('USER_ADMIN')) {
	$ca_is_admin = ($login_user && isset($login_user->role) && $login_user->role === 'admin');
	define('USER_ADMIN', $ca_is_admin);
}

?>
