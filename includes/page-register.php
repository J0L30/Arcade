<?php

if (!get_setting_value('user_register')) {
	require(ABSPATH . 'includes/page-404.php');
	return;
}

$ca_errors = array();
$ca_old = array('username' => '', 'email' => '');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ca_register'])) {
	$ca_old['username'] = isset($_POST['username']) ? trim((string)$_POST['username']) : '';
	$ca_old['email'] = isset($_POST['email']) ? trim((string)$_POST['email']) : '';
	$ca_password = isset($_POST['password']) ? (string)$_POST['password'] : '';
	$ca_password2 = isset($_POST['password_confirm']) ? (string)$_POST['password_confirm'] : '';

	if (!csrf_verify()) {
		$ca_errors[] = 'Your session expired. Please try again.';
	}
	if ($ca_old['username'] === '' || !preg_match('/^[A-Za-z0-9_\-\.]{3,20}$/', $ca_old['username'])) {
		$ca_errors[] = 'Username must be 3 to 20 characters and use only letters, numbers, dot, dash or underscore.';
	}
	$ca_banned = array();
	if (file_exists(ABSPATH . 'includes/banned-username.json')) {
		$ca_banned_raw = json_decode(file_get_contents(ABSPATH . 'includes/banned-username.json'), true);
		if (is_array($ca_banned_raw)) {
			$ca_banned = array_map('strtolower', $ca_banned_raw);
		}
	}
	if ($ca_old['username'] !== '' && in_array(strtolower($ca_old['username']), $ca_banned, true)) {
		$ca_errors[] = 'This username is not allowed.';
	}
	if ($ca_old['username'] !== '' && User::getByUsername($ca_old['username'])) {
		$ca_errors[] = 'This username is already taken.';
	}
	if ($ca_old['email'] === '' || !filter_var($ca_old['email'], FILTER_VALIDATE_EMAIL)) {
		$ca_errors[] = 'Please enter a valid email address.';
	} elseif (User::getByEmail($ca_old['email'])) {
		$ca_errors[] = 'This email address is already registered.';
	}
	if (strlen($ca_password) < 8) {
		$ca_errors[] = 'Password must be at least 8 characters.';
	}
	if ($ca_password !== $ca_password2) {
		$ca_errors[] = 'The two passwords do not match.';
	}
	if (get_setting_value('captcha')) {
		$ca_code = isset($_POST['captcha']) ? strtolower(trim((string)$_POST['captcha'])) : '';
		$ca_expected = isset($_SESSION['captcha']) ? strtolower((string)$_SESSION['captcha']) : '';
		if ($ca_code === '' || $ca_expected === '' || !hash_equals($ca_expected, $ca_code)) {
			$ca_errors[] = 'The captcha code is not correct.';
		}
		unset($_SESSION['captcha']);
	}

	if (!count($ca_errors)) {
		$ca_user = new User;
		$ca_user->storeFormValues(array(
			'username' => $ca_old['username'],
			'password' => password_hash($ca_password, PASSWORD_DEFAULT),
			'email' => $ca_old['email'],
			'birth_date' => date('Y-m-d'),
			'join_date' => date('Y-m-d'),
			'gender' => '',
			'role' => 'user'
		));
		$ca_user->insert();
		if (session_status() === PHP_SESSION_ACTIVE) {
			session_regenerate_id(true);
		}
		$_SESSION['username'] = $ca_user->username;
		header('Location: ' . get_permalink('user', $ca_user->username));
		exit;
	}
}

$page_title = _t('Register') . ' | ' . SITE_TITLE;
$meta_description = _t('Register');
$ca_seo_type = 'account';
$ca_robots = 'noindex, follow';
$ca_canonical_url = get_permalink('register');
include TEMPLATE_PATH . '/includes/header.php';
?>
<div class="container">
	<div class="game-container">
		<div class="section">
			<h3 class="item-title"><?php echo esc_html(_t('Register')); ?></h3>
			<?php if (count($ca_errors)) { ?>
			<div class="alert alert-danger" role="alert">
				<?php foreach ($ca_errors as $ca_error) { echo '<div>' . esc_html($ca_error) . '</div>'; } ?>
			</div>
			<?php } ?>
			<form method="post" action="" autocomplete="off">
				<?php echo csrf_field(); ?>
				<input type="hidden" name="ca_register" value="1">
				<div class="mb-3">
					<label class="form-label" for="reg-username"><?php echo esc_html(_t('Username')); ?>:</label>
					<input type="text" class="form-control" id="reg-username" name="username" value="<?php echo esc_attr($ca_old['username']); ?>" required minlength="3" maxlength="20">
				</div>
				<div class="mb-3">
					<label class="form-label" for="reg-email"><?php echo esc_html(_t('Email')); ?>:</label>
					<input type="email" class="form-control" id="reg-email" name="email" value="<?php echo esc_attr($ca_old['email']); ?>" required>
				</div>
				<div class="mb-3">
					<label class="form-label" for="reg-password"><?php echo esc_html(_t('Password')); ?>:</label>
					<input type="password" class="form-control" id="reg-password" name="password" required minlength="8" autocomplete="new-password">
				</div>
				<div class="mb-3">
					<label class="form-label" for="reg-password2"><?php echo esc_html(_t('Confirm password')); ?>:</label>
					<input type="password" class="form-control" id="reg-password2" name="password_confirm" required minlength="8" autocomplete="new-password">
				</div>
				<?php if (get_setting_value('captcha')) { ?>
				<div class="mb-3">
					<label class="form-label" for="reg-captcha"><?php echo esc_html(_t('Captcha')); ?>:</label><br>
					<img src="<?php echo esc_url(DOMAIN . 'includes/captcha.php'); ?>" alt="captcha" style="margin-bottom:6px;"><br>
					<input type="text" class="form-control" id="reg-captcha" name="captcha" required autocomplete="off">
				</div>
				<?php } ?>
				<button type="submit" class="btn btn-primary btn-md"><?php echo esc_html(_t('Register')); ?></button>
				<a class="btn btn-link" href="<?php echo esc_url(get_permalink('login')); ?>"><?php echo esc_html(_t('Login')); ?></a>
			</form>
		</div>
	</div>
</div>
<?php include TEMPLATE_PATH . '/includes/footer.php'; ?>
