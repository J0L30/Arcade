<?php

// Login page. Used in two places:
//  - admin.php requires it when nobody is logged in (admin area login).
//  - index.php routes the public "login" page here (theme layout).

$ca_visitor = (defined('IS_VISITOR_PAGE') && IS_VISITOR_PAGE);
$ca_seo_type = 'account';
$ca_robots = 'noindex, follow';
$ca_canonical_url = get_permalink('login');
$ca_login_error = '';
$ca_login_username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ca_login'])) {
	$ca_login_username = isset($_POST['username']) ? trim((string)$_POST['username']) : '';
	$ca_login_password = isset($_POST['password']) ? (string)$_POST['password'] : '';
	if (!csrf_verify()) {
		$ca_login_error = 'Your session expired. Please try again.';
	} elseif ($ca_login_username === '' || $ca_login_password === '') {
		$ca_login_error = 'Please enter your username and password.';
	} else {
		$ca_user = User::getByUsername($ca_login_username);
		if ($ca_user && password_verify($ca_login_password, $ca_user->password)) {
			if (session_status() === PHP_SESSION_ACTIVE) {
				session_regenerate_id(true);
			}
			$_SESSION['username'] = $ca_user->username;
			if (!empty($_POST['remember'])) {
				CA_Auth::insert(str_encrypt($ca_user->username, 'f'));
			}
			$ca_target = (isset($ca_user->role) && $ca_user->role === 'admin')
				? DOMAIN . 'admin/dashboard.php'
				: get_permalink('user', $ca_user->username);
			header('Location: ' . $ca_target);
			exit;
		}
		$ca_login_error = 'Invalid username or password.';
	}
}

// Already logged in: no need to show the form.
if (is_login()) {
	$ca_target = (defined('USER_ADMIN') && USER_ADMIN) ? DOMAIN . 'admin/dashboard.php' : DOMAIN;
	if ($ca_visitor) {
		$page_title = _t('Login') . ' | ' . SITE_TITLE;
		$meta_description = _t('Login');
		include TEMPLATE_PATH . '/includes/header.php';
		echo '<div class="container"><div class="game-container"><div class="alert alert-info">';
		echo esc_html(_t('You are already logged in.'));
		echo ' <a href="' . esc_url($ca_target) . '">' . esc_html(_t('Continue')) . '</a>';
		echo '</div></div></div>';
		include TEMPLATE_PATH . '/includes/footer.php';
	} else {
		header('Location: ' . $ca_target);
	}
	return;
}

$ca_form = '<form method="post" action="" autocomplete="off">';
$ca_form .= csrf_field();
$ca_form .= '<input type="hidden" name="ca_login" value="1">';
$ca_form .= '<div class="mb-3"><label class="form-label" for="ca-username">' . esc_html(_t('Username')) . ':</label>';
$ca_form .= '<input type="text" class="form-control" id="ca-username" name="username" value="' . esc_attr($ca_login_username) . '" required autofocus></div>';
$ca_form .= '<div class="mb-3"><label class="form-label" for="ca-password">' . esc_html(_t('Password')) . ':</label>';
$ca_form .= '<input type="password" class="form-control" id="ca-password" name="password" required autocomplete="current-password"></div>';
$ca_form .= '<div class="form-check mb-3"><input type="checkbox" class="form-check-input" id="ca-remember" name="remember" value="1">';
$ca_form .= '<label class="form-check-label" for="ca-remember">' . esc_html(_t('Remember me')) . '</label></div>';
$ca_form .= '<button type="submit" class="btn btn-primary btn-md">' . esc_html(_t('Login')) . '</button>';
if (get_setting_value('user_register')) {
	$ca_form .= ' <a class="btn btn-link" href="' . esc_url(get_permalink('register')) . '">' . esc_html(_t('Register')) . '</a>';
}
$ca_form .= '</form>';

$ca_error_html = '';
if ($ca_login_error !== '') {
	$ca_error_html = '<div class="alert alert-danger" role="alert">' . esc_html($ca_login_error) . '</div>';
}

if ($ca_visitor) {
	$page_title = _t('Login') . ' | ' . SITE_TITLE;
	$meta_description = _t('Login');
	include TEMPLATE_PATH . '/includes/header.php';
	echo '<div class="container"><div class="game-container">';
	echo '<div class="section"><h3 class="item-title">' . esc_html(_t('Login')) . '</h3>';
	echo $ca_error_html;
	echo $ca_form;
	echo '</div></div></div>';
	include TEMPLATE_PATH . '/includes/footer.php';
} else {
	$ca_logo = file_exists(ABSPATH . 'images/login-logo.png') ? DOMAIN . 'images/login-logo.png' : DOMAIN . SITE_LOGO;
	?><!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<title><?php echo esc_html(_t('Login') . ' | ' . SITE_TITLE); ?></title>
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
	<link rel="stylesheet" type="text/css" href="<?php echo esc_url(DOMAIN . 'vendor/bootstrap5/css/bootstrap.min.css'); ?>" />
	<link rel="stylesheet" type="text/css" href="<?php echo esc_url(DOMAIN . 'admin/style/admin.css?v=' . VERSION); ?>" />
</head>
<body class="login-body">
	<div class="login-container">
		<div class="login-form">
			<div class="container">
				<div class="text-center mb-4">
					<img src="<?php echo esc_url($ca_logo); ?>" alt="<?php echo esc_attr(SITE_TITLE); ?>" style="max-height: 70px;">
				</div>
				<h1 class="login-title"><?php echo esc_html(_t('Login')); ?></h1>
				<?php echo $ca_error_html; ?>
				<?php echo $ca_form; ?>
				<div class="mt-3"><a href="<?php echo esc_url(DOMAIN); ?>">&larr; <?php echo esc_html(_t('Back to site')); ?></a></div>
			</div>
		</div>
	</div>
</body>
</html><?php
}

?>
