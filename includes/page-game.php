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

Game::update_views($game->slug);

// Refresh the game data so the view count is current on this page.
$game = Game::getBySlug($slug);

$ca_seo_type = 'game';
$ca_canonical_url = get_permalink('game', $game->slug);

$page_title = $game->title . ' - Play Online Free | ' . SITE_TITLE;
$meta_description = trim(strip_tags((string)$game->description));
if ($meta_description === '') {
	$meta_description = 'Play ' . $game->title . ' online for free on ' . SITE_TITLE . '. No download needed, works in your browser.';
}

require(TEMPLATE_PATH . '/game.php');

?>
