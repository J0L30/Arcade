<!DOCTYPE html>
<html <?php the_html_attrs() ?>>
	<head>
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
		<title><?php echo get_page_title() ?></title>
		<?php the_canonical_link() ?>
		<meta name="description" content="<?php echo substr(esc_string($meta_description), 0, 160) ?>">
		<?php
			if(isset($game)){ //Game page
				?>
				<meta name="twitter:card" content="summary_large_image" />
				<meta name="twitter:title" content="<?php echo htmlspecialchars( $page_title )?>" />
				<meta name="twitter:description" content="<?php echo substr(esc_string($meta_description), 0, 200) ?>" />
				<?php
				if(isset($game->thumb_1)){
					$thumb = $game->thumb_1;
					if(substr($thumb, 0, 1) == '/'){
						$thumb = DOMAIN . substr($thumb, 1);
					}
					echo('<meta name="twitter:image:src" content="'.$thumb.'">');
					echo('<meta property="og:image" content="'.$thumb.'">');
				}
			}
		?>
		<?php load_plugin_headers() ?>
		<link rel="preconnect" href="https://fonts.googleapis.com">
		<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
		<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet" type="text/css" />
		<link rel="stylesheet" type="text/css" href="<?php echo DOMAIN . TEMPLATE_PATH; ?>/style/bootstrap.min.css" />
		<link rel="stylesheet" type="text/css" href="<?php echo DOMAIN . TEMPLATE_PATH; ?>/style/jquery-comments.css" />
		<link rel="stylesheet" type="text/css" href="<?php echo DOMAIN . TEMPLATE_PATH; ?>/style/style.css" />
		<link rel="stylesheet" type="text/css" href="<?php echo DOMAIN . TEMPLATE_PATH; ?>/style/user.css" />
		<link rel="stylesheet" type="text/css" href="<?php echo DOMAIN . TEMPLATE_PATH; ?>/style/custom.css" />
		<!-- Font Awesome icons (free version)-->
		<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" />
		<?php widget_aside('head') ?>
	</head>
	<body id="page-top">
		<a class="skip-link" href="#main-content"><?php _e('Skip to content') ?></a>
		<div class="site-container">
			<header class="site-header">
				<nav class="top-nav" id="mainNav" aria-label="<?php echo esc_attr(_t('Main navigation')); ?>">
					<div class="nav-inner">
						<a class="site-brand" href="<?php echo DOMAIN ?>" aria-label="<?php echo esc_attr(SITE_TITLE); ?>">
							<img src="<?php echo DOMAIN . SITE_LOGO ?>" class="site-logo" alt="<?php echo esc_attr(SITE_TITLE); ?>">
						</a>
						<div class="collapse nav-panel" id="navb">
							<?php include TEMPLATE_PATH . "/parts/navigation-top.php" ?>
						</div>
						<?php show_user_profile_header() ?>
						<button class="menu-toggle collapsed" type="button" data-toggle="collapse" data-target="#navb" aria-controls="navb" aria-expanded="false" aria-label="<?php echo esc_attr(_t('Open menu')); ?>">
							<span class="menu-bars" aria-hidden="true"></span>
						</button>
					</div>
				</nav>
				<div class="nav-categories">
					<div class="nav-inner">
						<?php include TEMPLATE_PATH . "/parts/navigation-categories.php" ?>
					</div>
				</div>
			</header>
			<main id="main-content" class="site-content">
