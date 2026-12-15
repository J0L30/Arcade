<?php include  TEMPLATE_PATH . "/includes/header.php" ?>
<div class="container">
	<div class="game-container">
		<h1 class="sr-only"><?php echo esc_html(SITE_TITLE); ?></h1>
		<?php widget_aside('top-content') ?>
		<h2 class="item-title"><i class="fa fa-bolt" aria-hidden="true"></i><span><?php _e('NEW GAMES') ?></span></h2>
		<div class="grid-layout grid-wrapper" id="section-new-games">
			<?php
			$index = 0;
			$games = fetch_games_by_type('new', 30, 0, false)['results'];
			foreach ( $games as $game ) { $index++; ?>
				<?php include  TEMPLATE_PATH . "/includes/grid-masonry.php" ?>
			<?php } ?>
		</div>
		<!-- Load more games -->
		<div class="load-more-games-wrapper">
			<!-- Template -->
			<div class="item-append-template" style="display: none;">
				<div class="grid-item item-grid">
					<a href="<?php echo get_permalink('game') ?>{{slug}}">
					<div class="list-game">
						<div class="list-thumbnail">
							<img src="<?php echo get_template_path(); ?>/images/thumb-placeholder1.png" data-src="{{thumbnail}}" class="small-thumb lazyload" alt="{{title}}">
							<span class="play-badge" aria-hidden="true"><i class="fa fa-play"></i></span>
						</div>
						<div class="list-title">
							<div class="star-rating text-center"><img src="<?php echo DOMAIN . TEMPLATE_PATH . '/images/star-3.png' ?>" data-rating-src="<?php echo DOMAIN . TEMPLATE_PATH . '/images/star-{{rating}}.png' ?>" alt=""></div>
							<span class="list-title-text">{{title}}</span>
						</div>
					</div>
					</a>
				</div>
			</div>
			<!-- The button -->
			<?php if (count($games) >= 30) { ?>
			<button type="button" class="btn btn-primary btn-load-more-games">
				<?php _e('Load more games') ?> <i class="fa fa-chevron-down" aria-hidden="true"></i>
			</button>
			<?php } ?>
		</div>
		<h2 class="item-title"><i class="fa fa-certificate" aria-hidden="true"></i><span><?php _e('POPULAR GAMES') ?></span></h2>
		<div class="grid-layout grid-wrapper">
			<?php
			$games = fetch_games_by_type('popular', 14, 0, false)['results'];
			foreach ( $games as $game ) { ?>
				<?php include  TEMPLATE_PATH . "/includes/grid.php" ?>
			<?php } ?>
		</div>
		<h2 class="item-title"><i class="fa fa-gamepad" aria-hidden="true"></i><span><?php _e('YOU MAY LIKE') ?></span></h2>
		<div class="grid-layout grid-wrapper">
			<?php
			$games = fetch_games_by_type('random', 14, 0, false)['results'];
			foreach ( $games as $game ) { ?>
				<?php include  TEMPLATE_PATH . "/includes/grid.php" ?>
			<?php } ?>
		</div>
		<?php widget_aside('bottom-content') ?>
	</div>
	<div class="mb-4 mt-4 hp-bottom-container">
		<?php widget_aside('homepage-bottom') ?>
	</div>
</div>
<?php include  TEMPLATE_PATH . "/includes/footer.php" ?>
