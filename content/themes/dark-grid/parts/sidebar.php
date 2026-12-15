<?php
// Sidebar: registered widgets for sidebar-1, then a short popular list.
widget_aside('sidebar-1');
$ca_popular = fetch_games_by_type('popular', 6, 0, false);
?>
<?php if (isset($ca_popular['results']) && count($ca_popular['results'])) { ?>
<div class="widget sidebar-widget">
	<h4 class="widget-title"><i class="fa fa-fire" aria-hidden="true"></i> <?php echo esc_html(_t('POPULAR GAMES')); ?></h4>
	<ul class="sidebar-game-list">
		<?php foreach ($ca_popular['results'] as $ca_game) { ?>
		<li>
			<a href="<?php echo esc_url(get_permalink('game', $ca_game->slug)); ?>">
				<img src="<?php echo esc_url(get_small_thumb($ca_game)); ?>" alt="<?php echo esc_attr($ca_game->title); ?>">
				<span><?php echo esc_html($ca_game->title); ?></span>
			</a>
		</li>
		<?php } ?>
	</ul>
</div>
<?php } ?>
