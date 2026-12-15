<?php
// Top navigation: search form and account links.
$ca_nav_action = PRETTY_URL ? get_permalink('search') : DOMAIN . 'index.php';
?>
<form class="form-inline my-2 my-lg-0 mr-auto nav-search" action="<?php echo esc_url($ca_nav_action); ?>" method="get">
	<?php if (!PRETTY_URL) { ?><input type="hidden" name="viewpage" value="search"><?php } ?>
	<input class="form-control mr-sm-2" type="search" name="<?php echo PRETTY_URL ? 'slug' : 'key'; ?>" placeholder="<?php echo esc_attr(_t('Search games...')); ?>" aria-label="Search">
	<button class="btn btn-outline-light my-2 my-sm-0" type="submit"><?php echo esc_html(_t('Search')); ?></button>
</form>
<ul class="navbar-nav nav-links">
	<li class="nav-item"><a class="nav-link" href="<?php echo esc_url(DOMAIN); ?>"><?php echo esc_html(_t('Home')); ?></a></li>
	<?php if (get_setting_value('show_login')) {
		if ($login_user) { ?>
	<li class="nav-item"><a class="nav-link" href="<?php echo esc_url(get_permalink('user', $login_user->username)); ?>"><?php echo esc_html($login_user->username); ?></a></li>
		<?php } else { ?>
	<li class="nav-item"><a class="nav-link" href="<?php echo esc_url(get_permalink('login')); ?>"><?php echo esc_html(_t('Login')); ?></a></li>
			<?php if (get_setting_value('user_register')) { ?>
	<li class="nav-item"><a class="nav-link" href="<?php echo esc_url(get_permalink('register')); ?>"><?php echo esc_html(_t('Register')); ?></a></li>
			<?php }
		}
	} ?>
</ul>
