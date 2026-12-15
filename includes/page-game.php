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

$page_title = $game->title . ' | ' . SITE_TITLE;
$meta_description = trim(strip_tags((string)$game->description));
if (function_exists('mb_substr')) {
	$meta_description = mb_substr($meta_description, 0, 160);
} else {
	$meta_description = substr($meta_description, 0, 160);
}

require(TEMPLATE_PATH . '/game.php');

?>
