<?php
// Top navigation: search form and account links.
$ca_nav_action = PRETTY_URL ? get_permalink('search') : DOMAIN . 'index.php';
?>
<form class="nav-search" action="<?php echo esc_url($ca_nav_action); ?>" method="get" role="search">
	<?php if (!PRETTY_URL) { ?><input type="hidden" name="viewpage" value="search"><?php } ?>
	<label class="sr-only" for="nav-search-input"><?php echo esc_html(_t('Search games')); ?></label>
	<input class="form-control" id="nav-search-input" type="search" name="<?php echo PRETTY_URL ? 'slug' : 'key'; ?>" placeholder="<?php echo esc_attr(_t('Search games...')); ?>" aria-label="<?php echo esc_attr(_t('Search')); ?>">
	<button class="btn" type="submit"><?php echo esc_html(_t('Search')); ?></button>
</form>
<ul class="nav-links">
	<li class="nav-item"><a class="nav-link" href="<?php echo esc_url(ca_home_url()); ?>"><?php echo esc_html(_t('Home')); ?></a></li>
	<?php if (get_setting_value('show_login') && !$login_user) { ?>
		<li class="nav-item"><a class="nav-link" href="<?php echo esc_url(get_permalink('login')); ?>"><?php echo esc_html(_t('Login')); ?></a></li>
		<?php if (get_setting_value('user_register')) { ?>
		<li class="nav-item"><a class="nav-link" href="<?php echo esc_url(get_permalink('register')); ?>"><?php echo esc_html(_t('Register')); ?></a></li>
		<?php } ?>
	<?php } ?>
</ul>
