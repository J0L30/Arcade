<?php

$slug = '';
if (isset($_GET['slug']) && $_GET['slug'] !== '') {
	$slug = (string)$_GET['slug'];
} elseif (isset($url_params[1])) {
	$slug = (string)$url_params[1];
}

$page = ($slug !== '') ? Page::getBySlug($slug) : null;

if (!$page) {
	require(ABSPATH . 'includes/page-404.php');
	return;
}

$page_title = $page->title . ' | ' . SITE_TITLE;
$meta_description = trim(strip_tags((string)$page->content));
if (function_exists('mb_substr')) {
	$meta_description = mb_substr($meta_description, 0, 160);
} else {
	$meta_description = substr($meta_description, 0, 160);
}

include TEMPLATE_PATH . '/includes/header.php';
?>
<div class="container">
	<div class="game-container">
		<?php widget_aside('top-content'); ?>
		<div class="content-wrapper">
			<h1 class="single-title"><?php echo esc_html($page->title); ?></h1>
			<div class="single-description">
				<?php echo $page->content; ?>
			</div>
		</div>
		<?php widget_aside('bottom-content'); ?>
	</div>
</div>
<?php include TEMPLATE_PATH . '/includes/footer.php'; ?>
