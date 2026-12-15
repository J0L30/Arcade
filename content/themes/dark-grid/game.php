<?php include  TEMPLATE_PATH . "/includes/header.php" ?>
<div class="container">
	<div class="game-container">
		<?php widget_aside('top-content') ?>
		<div class="content-wrapper game-page">
			<?php
			$ca_crumb_cats = $game->category ? $game->getCategoryList() : array();
			$ca_first_crumb_cat = null;
			foreach ($ca_crumb_cats as $ca_crumb_row) {
				$ca_crumb_obj = Category::getById(isset($ca_crumb_row['id']) ? $ca_crumb_row['id'] : 0);
				if ($ca_crumb_obj) {
					$ca_first_crumb_cat = $ca_crumb_obj;
					break;
				}
			}
			$ca_crumbs = array(array('name' => _t('Home'), 'url' => ca_home_url()));
			if ($ca_first_crumb_cat) {
				$ca_crumbs[] = array('name' => $ca_first_crumb_cat->name, 'url' => get_permalink('category', $ca_first_crumb_cat->slug));
			}
			$ca_crumbs[] = array('name' => $game->title, 'url' => get_permalink('game', $game->slug));
			ca_breadcrumbs($ca_crumbs);
			?>
			<div class="game-layout">
				<div class="game-content">
					<?php
					$ca_game_w = max(200, (int)$game->width);
					$ca_game_h = max(150, (int)$game->height);
					?>
					<div class="game-stage">
						<div class="game-iframe-container" style="aspect-ratio: <?php echo $ca_game_w; ?> / <?php echo $ca_game_h; ?>;">
							<iframe class="game-iframe" id="game-area" src="<?php echo get_game_url($game); ?>" width="<?php echo $ca_game_w; ?>" height="<?php echo $ca_game_h; ?>" frameborder="0" allowfullscreen title="<?php echo esc_attr($game->title); ?>"></iframe>
						</div>
					</div>

					<?php
					$ca_votes_total = (int)$game->upvote + (int)$game->downvote;
					$vote_percentage = '-';
					if ($ca_votes_total > 0) {
						$vote_percentage = floor(((int)$game->upvote / $ca_votes_total) * 100);
					}
					$favorited_class = ($login_user && is_favorited_game($game->id)) ? 'color-red' : '';
					?>
					<div class="game-head">
						<div class="game-head-main">
							<h1 class="single-title"><?php echo htmlspecialchars( $game->title )?></h1>
							<p class="game-meta"><i class="fa fa-play-circle" aria-hidden="true"></i><span><?php _e('Played %a times.', esc_int($game->views)) ?></span></p>
						</div>
						<div class="game-votes" aria-label="<?php echo esc_attr(_t('Game rating')); ?>">
							<div class="vote-summary">
								<strong class="vote-percent"><?php echo $vote_percentage ?>%</strong>
								<span><?php _e('liked') ?></span>
							</div>
							<div class="vote-buttons">
								<button type="button" class="icon-vote <?php echo $favorited_class ?>" id="favorite" data-id="<?php echo $game->id ?>" aria-label="<?php echo esc_attr(_t('Favorite')); ?>" title="<?php echo esc_attr(_t('Favorite')); ?>">
									<i class="fa fa-heart" aria-hidden="true"></i><span><?php _e('Favorite') ?></span>
								</button>
								<button type="button" class="icon-vote" id="upvote" data-id="<?php echo $game->id ?>" aria-label="<?php echo esc_attr(_t('Like')); ?>" title="<?php echo esc_attr(_t('Like')); ?>">
									<i class="fa fa-thumbs-up" aria-hidden="true"></i><span><?php _e('Like') ?></span>
								</button>
								<button type="button" class="icon-vote" id="downvote" data-id="<?php echo $game->id ?>" aria-label="<?php echo esc_attr(_t('Dislike')); ?>" title="<?php echo esc_attr(_t('Dislike')); ?>">
									<i class="fa fa-thumbs-down" aria-hidden="true"></i><span><?php _e('Dislike') ?></span>
								</button>
							</div>
							<span class="vote-status" role="status" aria-live="polite"></span>
						</div>
					</div>

					<div class="action-btn">
						<div class="single-icon">
							<a href="<?php echo get_permalink('full', $game->slug); ?>" target="_blank" rel="noopener">
								<i class="fa fa-external-link-square" aria-hidden="true"></i><span><?php _e('Open in new window') ?></span>
							</a>
						</div>
						<div class="single-icon">
							<a href="#" onclick="open_fullscreen(); return false;">
								<i class="fa fa-expand" aria-hidden="true"></i><span><?php _e('Fullscreen') ?></span>
							</a>
						</div>
						<?php if(defined('GAME_REPORTS')){ ?>
						<div class="single-icon">
							<a href="#" id="report-game"><i class="fa fa-bug" aria-hidden="true"></i><span><?php _e('Report') ?></span></a>
						</div>
						<?php } ?>
						<div class="social-share">
							<a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo htmlspecialchars(get_cur_url()); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr(_t('Share on Facebook')); ?>" title="<?php echo esc_attr(_t('Share on Facebook')); ?>">
								<img src="<?php echo DOMAIN . TEMPLATE_PATH . '/images/facebook.png' ?>" alt="" class="social-icon">
							</a>
						</div>
						<div class="social-share">
							<a href="https://twitter.com/intent/tweet?url=<?php echo htmlspecialchars(get_cur_url()); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr(_t('Share on X')); ?>" title="<?php echo esc_attr(_t('Share on X')); ?>">
								<img src="<?php echo DOMAIN . TEMPLATE_PATH . '/images/twitter.png' ?>" alt="" class="social-icon">
							</a>
						</div>
					</div>

					<?php
					$ca_has_description = (trim((string)$game->description) !== '');
					$ca_has_instructions = (trim((string)$game->instructions) !== '');
					if ($ca_has_description || $ca_has_instructions) {
					?>
					<div class="game-info-grid<?php echo ($ca_has_description && $ca_has_instructions) ? ' two-col' : ''; ?>">
						<?php if ($ca_has_description) { ?>
						<section class="game-panel">
							<h2 class="panel-title"><?php _e('Description') ?></h2>
							<div class="single-description"><?php echo nl2br( $game->description )?></div>
						</section>
						<?php } ?>
						<?php if ($ca_has_instructions) { ?>
						<section class="game-panel">
							<h2 class="panel-title"><?php _e('Instructions') ?></h2>
							<div class="single-instructions"><?php echo nl2br( $game->instructions )?></div>
						</section>
						<?php } ?>
					</div>
					<?php } ?>

					<?php if(can_show_leaderboard()) { ?>
					<div class="game-panel single-leaderboard">
						<div id="content-leaderboard" class="table-responsive" data-id="<?php echo $game->id ?>"></div>
					</div>
					<?php } ?>

					<?php
					$categories = $game->category ? $game->getCategoryList() : array();
					$tag_string = $game->get_tags();
					if ((is_array($categories) && count($categories)) || $tag_string != '') {
					?>
					<section class="game-panel" style="margin-top: 14px;">
						<?php if (is_array($categories) && count($categories)) { ?>
							<h2 class="panel-title"><?php _e('Categories') ?></h2>
							<div class="cat-list">
								<?php foreach ($categories as $cat) {
									$category = Category::getById($cat['id']);
									?>
								<a href="<?php echo get_permalink('category', $category->slug) ?>" class="cat-link"><?php echo esc_string($category->name) ?></a>
								<?php } ?>
							</div>
						<?php } ?>
						<?php if ($tag_string != '') { ?>
							<h2 class="panel-title"<?php echo (is_array($categories) && count($categories)) ? ' style="margin-top: 16px;"' : ''; ?>><?php _e('Tags') ?></h2>
							<div class="game-tag-list">
								<?php
								$tags = explode(',', $tag_string);
								foreach ($tags as $tag_name) {
									echo '<a href="'. get_permalink('tag', $tag_name) .'" class="tag-item">';
									echo esc_string($tag_name);
									echo '</a>';
								}
								?>
							</div>
						<?php } ?>
					</section>
					<?php } ?>

					<?php if(get_setting_value('comments')){ ?>
					<section class="game-panel comments-panel" aria-labelledby="comments-title">
						<h2 class="panel-title" id="comments-title"><?php _e('Comments') ?></h2>
						<?php render_game_comments($game->id); ?>
					</section>
					<?php } ?>
				</div>

				<aside class="game-sidebar" aria-label="<?php echo esc_attr(_t('More games')); ?>">
					<?php include  TEMPLATE_PATH . "/parts/sidebar.php" ?>
				</aside>
			</div>
		</div>
		<?php widget_aside('bottom-content') ?>
	</div>
	<?php
	$ca_similar_games = fetch_similar_games($game, 12);
	$ca_similar_games = isset($ca_similar_games['results']) ? $ca_similar_games['results'] : array();
	if (count($ca_similar_games)) {
	?>
	<div class="bottom-container">
		<h2 class="item-title"><i class="fa fa-thumbs-up" aria-hidden="true"></i><span><?php _e('SIMILAR GAMES') ?></span></h2>
		<div class="grid-layout grid-wrapper">
			<?php
			foreach ( $ca_similar_games as $game ) {
				include  TEMPLATE_PATH . "/includes/grid.php";
			}
			?>
		</div>
	</div>
	<?php } ?>
</div>
<?php include  TEMPLATE_PATH . "/includes/footer.php" ?>
