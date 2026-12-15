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

// Fullscreen page plays the raw game URL, without the splash screen.
$game_url = $game->url;
if (substr((string)$game_url, 0, 7) === '/games/') {
	$game_url = DOMAIN . substr($game_url, 1);
}
$game_url = esc_url($game_url);
?><!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<title><?php echo esc_html($game->title . ' | ' . SITE_TITLE); ?></title>
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
	<meta name="robots" content="noindex, follow">
	<link rel="canonical" href="<?php echo esc_attr(get_permalink('game', $game->slug)); ?>">
	<style>
		html, body { margin: 0; padding: 0; width: 100%; height: 100%; overflow: hidden; background: #000; }
		iframe { border: 0; width: 100vw; height: 100vh; display: block; }
	</style>
</head>
<body>
	<iframe id="game-area" src="<?php echo $game_url; ?>" allowfullscreen></iframe>
</body>
</html>
