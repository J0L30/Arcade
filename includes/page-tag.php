<?php

$tag = '';
if (isset($_GET['slug']) && $_GET['slug'] !== '') {
	$tag = trim((string)$_GET['slug']);
} elseif (isset($url_params[1])) {
	$tag = trim((string)$url_params[1]);
}

$cur_page = 1;
if (isset($_GET['page']) && is_numeric($_GET['page']) && (int)$_GET['page'] > 0) {
	$cur_page = (int)$_GET['page'];
} elseif (isset($url_params[2]) && is_numeric($url_params[2]) && (int)$url_params[2] > 0) {
	$cur_page = (int)$url_params[2];
}

$items_per_page = (int)get_setting_value('search_results_per_page');
if ($items_per_page < 1) $items_per_page = 36;

$games = array();
$total_games = 0;
$total_page = 0;
if ($tag !== '') {
	$data = Game::getListByTag($tag, $items_per_page, 'id DESC', $items_per_page * ($cur_page - 1), true);
	$games = $data['results'];
	$total_games = (int)$data['totalRows'];
	$total_page = (int)$data['totalPages'];
}

$archive_title = $tag;
$page_title = _t('%a Games', $tag) . ' | ' . SITE_TITLE;
$meta_description = _t('%a Games', $tag);

include TEMPLATE_PATH . '/includes/header.php';
?>
<div class="container">
	<div class="game-container">
		<?php widget_aside('top-content'); ?>
		<div class="content-wrapper">
			<h3 class="item-title"><?php echo esc_html(_t('Tag') . ': ' . $archive_title); ?></h3>
			<?php if ($tag !== '') { ?>
			<p><?php echo esc_html(_t('%a games in total.', $total_games)); ?> <?php echo esc_html(_t('Page %a of %b', $cur_page, max(1, $total_page))); ?></p>
			<div class="grid-layout grid-wrapper">
				<?php foreach ($games as $game) {
					include TEMPLATE_PATH . '/includes/grid.php';
				} ?>
			</div>
			<div class="pagination-wrapper">
				<nav aria-label="Page navigation">
					<?php render_pagination($total_page, $cur_page, 8, 'tag', $tag); ?>
				</nav>
			</div>
			<?php } else { ?>
			<p><?php echo esc_html(_t('No games found.')); ?></p>
			<?php } ?>
		</div>
		<?php widget_aside('bottom-content'); ?>
	</div>
</div>
<?php include TEMPLATE_PATH . '/includes/footer.php'; ?>
