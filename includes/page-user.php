<?php

$username = '';
if (isset($_GET['slug']) && $_GET['slug'] !== '') {
	$username = (string)$_GET['slug'];
} elseif (isset($url_params[1])) {
	$username = (string)$url_params[1];
}

$profile = ($username !== '') ? User::getByUsername($username) : null;

if (!$profile) {
	require(ABSPATH . 'includes/page-404.php');
	return;
}

$is_self = ($login_user && (int)$login_user->id === (int)$profile->id);
$ca_edit_mode = ($is_self && isset($_GET['edit']));
$ca_profile_errors = array();
$ca_profile_success = isset($_GET['updated']);

if ($ca_edit_mode && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ca_profile_update'])) {
	$ca_email = isset($_POST['email']) ? trim((string)$_POST['email']) : '';
	$ca_bio = isset($_POST['bio']) ? trim((string)$_POST['bio']) : '';
	$ca_birth_date = isset($_POST['birth_date']) ? trim((string)$_POST['birth_date']) : '';
	$ca_gender = isset($_POST['gender']) ? (string)$_POST['gender'] : '';
	$ca_avatar = isset($_POST['avatar']) ? (int)$_POST['avatar'] : (int)$profile->avatar;
	$ca_password = isset($_POST['password']) ? (string)$_POST['password'] : '';
	$ca_password2 = isset($_POST['password_confirm']) ? (string)$_POST['password_confirm'] : '';

	if (!csrf_verify()) {
		$ca_profile_errors[] = 'Your session expired. Please try again.';
	}
	if ($ca_email === '' || !filter_var($ca_email, FILTER_VALIDATE_EMAIL)) {
		$ca_profile_errors[] = 'Please enter a valid email address.';
	} else {
		$ca_email_user = User::getByEmail($ca_email);
		if ($ca_email_user && (int)$ca_email_user->id !== (int)$profile->id) {
			$ca_profile_errors[] = 'This email address is already registered.';
		}
	}
	if (strlen($ca_bio) > 500) {
		$ca_profile_errors[] = 'The bio must be 500 characters or fewer.';
	}
	if ($ca_birth_date !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $ca_birth_date)) {
		$ca_profile_errors[] = 'Please enter a valid birth date.';
	}
	if (!in_array($ca_gender, array('', 'male', 'female', 'other'), true)) {
		$ca_gender = '';
	}
	if ($ca_avatar < 1 || $ca_avatar > 20) {
		$ca_avatar = (int)$profile->avatar;
	}
	if ($ca_password !== '') {
		if (strlen($ca_password) < 8) {
			$ca_profile_errors[] = 'Password must be at least 8 characters.';
		}
		if ($ca_password !== $ca_password2) {
			$ca_profile_errors[] = 'The two passwords do not match.';
		}
	}

	if (!count($ca_profile_errors)) {
		$profile->email = $ca_email;
		$profile->bio = $ca_bio;
		$profile->birth_date = ($ca_birth_date !== '') ? $ca_birth_date : $profile->birth_date;
		$profile->gender = $ca_gender;
		$profile->avatar = $ca_avatar;
		if ($ca_password !== '') {
			$profile->password = password_hash($ca_password, PASSWORD_DEFAULT);
		}
		$profile->update();
		header('Location: ' . get_permalink('user', $profile->username) . '?updated=1');
		exit;
	}
}

$page_title = $profile->username . ' | ' . SITE_TITLE;
$meta_description = _t('%a profile', $profile->username);
$ca_seo_type = 'account';
$ca_robots = 'noindex, follow';
$ca_canonical_url = get_permalink('user', $profile->username);

$favorites = $profile->favoriteGames();
if (!is_array($favorites)) {
	$favorites = array();
}

include TEMPLATE_PATH . '/includes/header.php';
?>
<div class="container">
	<div class="game-container">
		<div class="content-wrapper">
			<div class="user-profile-header mb-4">
				<img src="<?php echo esc_url(get_user_avatar($profile->username)); ?>" alt="<?php echo esc_attr($profile->username); ?>" class="rounded-circle" style="width:80px;height:80px;object-fit:cover;">
				<h2 class="d-inline-block ml-3 align-middle"><?php echo esc_html($profile->username); ?></h2>
				<p class="mt-2">
					<span class="badge badge-secondary"><?php echo esc_html($profile->rank); ?></span>
					<span class="badge badge-info"><?php echo esc_html($profile->xp); ?> XP</span>
					<span class="badge badge-light"><?php echo esc_html(_t('Joined') . ': ' . esc_html((string)$profile->join_date)); ?></span>
				</p>
				<?php if ($profile->bio) { ?><p><?php echo esc_html($profile->bio); ?></p><?php } ?>
				<?php if ($is_self) { ?>
				<p>
					<?php if (defined('USER_ADMIN') && USER_ADMIN) { ?>
					<a class="btn btn-sm btn-primary" href="<?php echo esc_url(DOMAIN . 'admin/dashboard.php'); ?>"><?php echo esc_html(_t('Admin Dashboard')); ?></a>
					<?php } ?>
					<a class="btn btn-sm btn-danger" href="<?php echo esc_url(DOMAIN . 'admin.php?action=logout'); ?>"><?php echo esc_html(_t('Log Out')); ?></a>
				</p>
				<?php } ?>
			</div>

			<?php if ($ca_profile_success) { ?>
			<div class="alert alert-success" role="alert"><?php echo esc_html(_t('Your profile has been updated.')); ?></div>
			<?php } ?>

			<?php if ($ca_edit_mode) { ?>
			<div class="section mb-4">
				<h3 class="item-title"><?php echo esc_html(_t('Edit Profile')); ?></h3>
				<?php if (count($ca_profile_errors)) { ?>
				<div class="alert alert-danger" role="alert">
					<?php foreach ($ca_profile_errors as $ca_profile_error) { echo '<div>' . esc_html($ca_profile_error) . '</div>'; } ?>
				</div>
				<?php } ?>
				<form method="post" action="<?php echo esc_url(get_permalink('user', $profile->username, array('edit' => 'edit'))); ?>" autocomplete="off">
					<?php echo csrf_field(); ?>
					<input type="hidden" name="ca_profile_update" value="1">
					<div class="mb-3">
						<label class="form-label" for="profile-email"><?php echo esc_html(_t('Email')); ?>:</label>
						<input type="email" class="form-control" id="profile-email" name="email" value="<?php echo esc_attr($profile->email); ?>" required>
					</div>
					<div class="mb-3">
						<label class="form-label" for="profile-birth-date"><?php echo esc_html(_t('Birth date')); ?>:</label>
						<input type="date" class="form-control" id="profile-birth-date" name="birth_date" value="<?php echo esc_attr($profile->birth_date); ?>">
					</div>
					<div class="mb-3">
						<label class="form-label" for="profile-gender"><?php echo esc_html(_t('Gender')); ?>:</label>
						<select class="form-select" id="profile-gender" name="gender">
							<option value=""<?php if ($profile->gender === '') echo ' selected'; ?>><?php echo esc_html(_t('Not specified')); ?></option>
							<option value="male"<?php if ($profile->gender === 'male') echo ' selected'; ?>><?php echo esc_html(_t('Male')); ?></option>
							<option value="female"<?php if ($profile->gender === 'female') echo ' selected'; ?>><?php echo esc_html(_t('Female')); ?></option>
							<option value="other"<?php if ($profile->gender === 'other') echo ' selected'; ?>><?php echo esc_html(_t('Other')); ?></option>
						</select>
					</div>
					<div class="mb-3">
						<label class="form-label" for="profile-avatar"><?php echo esc_html(_t('Avatar')); ?>:</label>
						<select class="form-select" id="profile-avatar" name="avatar">
							<?php for ($ca_avatar_i = 1; $ca_avatar_i <= 20; $ca_avatar_i++) { ?>
							<option value="<?php echo esc_attr($ca_avatar_i); ?>"<?php if ((int)$profile->avatar === $ca_avatar_i) echo ' selected'; ?>><?php echo esc_html($ca_avatar_i); ?></option>
							<?php } ?>
						</select>
					</div>
					<div class="mb-3">
						<label class="form-label" for="profile-bio"><?php echo esc_html(_t('Bio')); ?>:</label>
						<textarea class="form-control" id="profile-bio" name="bio" rows="4" maxlength="500"><?php echo esc_html($profile->bio); ?></textarea>
					</div>
					<div class="mb-3">
						<label class="form-label" for="profile-password"><?php echo esc_html(_t('New password')); ?>:</label>
						<input type="password" class="form-control" id="profile-password" name="password" minlength="8" autocomplete="new-password">
						<div class="form-text"><?php echo esc_html(_t('Leave empty to keep your current password.')); ?></div>
					</div>
					<div class="mb-3">
						<label class="form-label" for="profile-password2"><?php echo esc_html(_t('Confirm new password')); ?>:</label>
						<input type="password" class="form-control" id="profile-password2" name="password_confirm" minlength="8" autocomplete="new-password">
					</div>
					<button type="submit" class="btn btn-primary btn-md"><?php echo esc_html(_t('Save changes')); ?></button>
					<a class="btn btn-link" href="<?php echo esc_url(get_permalink('user', $profile->username)); ?>"><?php echo esc_html(_t('Cancel')); ?></a>
				</form>
			</div>
			<?php } else { ?>
			<h3 class="item-title"><?php echo esc_html(_t('Favorite games')); ?></h3>
			<?php if (count($favorites)) { ?>
			<div class="grid-layout grid-wrapper">
				<?php
				foreach ($favorites as $fav) {
					$game = Game::getById((int)$fav['game_id']);
					if ($game && $game->published) {
						include TEMPLATE_PATH . '/includes/grid.php';
					}
				}
				?>
			</div>
			<?php } else { ?>
			<p><?php echo esc_html(_t('No favorite games yet.')); ?></p>
			<?php } ?>
			<?php } ?>
		</div>
	</div>
</div>
<?php include TEMPLATE_PATH . '/includes/footer.php'; ?>
