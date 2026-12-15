<?php include  TEMPLATE_PATH . "/includes/header.php" ?>
<div class="container">
	<div class="game-container">
		<div class="error-page">
			<img src="<?php echo DOMAIN . TEMPLATE_PATH . "/images/404.png" ?>" alt="">
			<h1 class="sr-only"><?php _e('Page not found') ?></h1>
			<p><?php _e('The page you are looking for does not exist or has moved.') ?></p>
			<a class="btn btn-primary" href="<?php echo esc_url(DOMAIN); ?>"><i class="fa fa-home" aria-hidden="true"></i><span><?php _e('Back to home') ?></span></a>
		</div>
	</div>
</div>
<?php include  TEMPLATE_PATH . "/includes/footer.php" ?>
