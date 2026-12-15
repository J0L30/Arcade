<?php include  TEMPLATE_PATH . "/includes/header.php" ?>
<div class="container">
	<div class="game-container">
		<?php widget_aside('top-content') ?>
		<div class="content-wrapper">
			<?php ca_breadcrumbs(array(
				array('name' => _t('Home'), 'url' => ca_home_url()),
				array('name' => $archive_title, 'url' => isset($ca_canonical_url) ? $ca_canonical_url : '')
			)); ?>
			<h1 class="item-title archive-title"><?php _e('%a Games', esc_string($archive_title)) ?></h1>
			<p class="archive-meta"><?php _e('%a games in total.', esc_int($total_games)) ?> <?php _e('Page %a of %b', esc_int($cur_page), esc_int($total_page)) ?></p>
			<?php
			if($category->description != ''){
				echo '<p class="category-description">';
				echo "$category->description</p>";
			}
			?>
			<div class="game-container">
				<div class="grid-layout grid-wrapper">
					<?php foreach ( $games as $game ) { ?>
					<?php include  TEMPLATE_PATH . "/includes/grid.php" ?>
					<?php } ?>
				</div>
			</div>
			<div class="pagination-wrapper">
				<nav aria-label="<?php echo esc_attr(_t('Page navigation')); ?>">
					<?php
					$cur_page = 1;
					if(isset($_GET['page'])){
						$cur_page = esc_int($_GET['page']);
					}
					render_pagination($total_page, $cur_page, 8, 'category', $_GET['slug']);
					?>
				</nav>
			</div>
		</div>
		<?php widget_aside('bottom-content') ?>
	</div>
</div>
<?php include  TEMPLATE_PATH . "/includes/footer.php" ?>
