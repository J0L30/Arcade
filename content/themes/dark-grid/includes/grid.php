<?php $ca_rating_value = get_rating('5', $game); ?>
<div class="grid-item item-grid">
	<a href="<?php echo get_permalink('game', $game->slug) ?>">
	<div class="list-game">
		<div class="list-thumbnail">
			<img src="<?php echo get_template_path(); ?>/images/thumb-placeholder1.png" data-src="<?php echo get_small_thumb($game) ?>" class="small-thumb lazyload" alt="<?php echo esc_string($game->title) ?>">
			<span class="play-badge" aria-hidden="true"><i class="fa fa-play"></i></span>
		</div>
		<div class="list-title">
			<div class="star-rating text-center"><img src="<?php echo DOMAIN . TEMPLATE_PATH . '/images/star-'. $ca_rating_value .'.png' ?>" alt="<?php echo esc_attr(sprintf(_t('Rating: %s out of 5'), $ca_rating_value)); ?>"></div>
			<span><?php echo esc_string($game->title); ?></span>
		</div>
	</div>
	</a>
</div>
