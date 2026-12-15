<?php

$slug = '';
if (isset($_GET['slug']) && $_GET['slug'] !== '') {
	$slug = (string)$_GET['slug'];
} elseif (isset($url_params[1])) {
	$slug = (string)$url_params[1];
}

$game = ($slug !== '') ? Game::getBySlug($slug) : null;

if (!$game || !$game->published) {
	require(ABSPATH . 'includes/page-404.php');
	return;
}

$page_title = $game->title . ' | ' . SITE_TITLE;
$meta_description = trim(strip_tags((string)$game->description));
$ca_seo_type = 'splash';
$ca_robots = 'noindex, follow';
$ca_canonical_url = get_permalink('game', $game->slug);

include TEMPLATE_PATH . '/includes/header.php';
?>
<div class="container">
	<div class="game-container">
		<div class="content-wrapper text-center">
			<h1 class="single-title"><?php echo esc_html($game->title); ?></h1>
			<img src="<?php echo esc_url(get_small_thumb($game)); ?>" alt="<?php echo esc_attr($game->title); ?>" class="img-fluid mb-3" style="max-width:320px;">
			<div class="mb-3">
				<a class="btn btn-primary btn-lg" href="<?php echo esc_url(get_permalink('full', $game->slug)); ?>"><?php echo esc_html(_t('Play')); ?></a>
			</div>
		</div>
	</div>
</div>
<?php include TEMPLATE_PATH . '/includes/footer.php'; ?>
