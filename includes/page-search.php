<?php

$keyword = '';
if (isset($_GET['slug']) && $_GET['slug'] !== '') {
	$keyword = trim((string)$_GET['slug']);
} elseif (isset($_GET['key']) && $_GET['key'] !== '') {
	$keyword = trim((string)$_GET['key']);
} elseif (isset($url_params[1])) {
	$keyword = trim((string)$url_params[1]);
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
if ($keyword !== '') {
	$data = Game::searchGame($keyword, $items_per_page, $items_per_page * ($cur_page - 1));
	$games = $data['results'];
	$total_games = (int)$data['totalRows'];
	$total_page = (int)$data['totalPages'];
}

$page_title = _t('Search') . ': ' . $keyword . ' | ' . SITE_TITLE;
$meta_description = _t('Search results for') . ' ' . $keyword;

include TEMPLATE_PATH . '/includes/header.php';
?>
<div class="container">
	<div class="game-container">
		<?php widget_aside('top-content'); ?>
		<div class="content-wrapper">
			<h3 class="item-title"><?php echo esc_html(_t('Search')); ?></h3>
			<form class="mb-4" action="<?php echo esc_url(get_permalink('search')); ?>" method="get">
				<?php if (!PRETTY_URL) { ?>
				<input type="hidden" name="viewpage" value="search">
				<input type="hidden" name="key" value="">
				<?php } ?>
				<div class="input-group">
					<input type="text" class="form-control" name="<?php echo PRETTY_URL ? 'slug' : 'key'; ?>" value="<?php echo esc_attr($keyword); ?>" placeholder="<?php echo esc_attr(_t('Search games...')); ?>" required>
					<span class="input-group-append"><button class="btn btn-primary" type="submit"><?php echo esc_html(_t('Search')); ?></button></span>
				</div>
			</form>
			<?php if ($keyword !== '') { ?>
			<p><?php echo esc_html(_t('%a games in total.', $total_games)); ?> <?php echo esc_html(_t('Page %a of %b', $cur_page, max(1, $total_page))); ?></p>
			<div class="grid-layout grid-wrapper">
				<?php foreach ($games as $game) {
					include TEMPLATE_PATH . '/includes/grid.php';
				} ?>
			</div>
			<div class="pagination-wrapper">
				<nav aria-label="Page navigation">
					<?php render_pagination($total_page, $cur_page, 8, 'search', $keyword); ?>
				</nav>
			</div>
			<?php } ?>
		</div>
		<?php widget_aside('bottom-content'); ?>
	</div>
</div>
<?php include TEMPLATE_PATH . '/includes/footer.php'; ?>
