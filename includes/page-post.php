<?php

$slug = '';
if (isset($_GET['slug']) && $_GET['slug'] !== '') {
	$slug = (string)$_GET['slug'];
} elseif (isset($url_params[1])) {
	$slug = (string)$url_params[1];
}

$post = null;
if ($slug !== '') {
	$conn = open_connection();
	$sql = 'SELECT * FROM posts WHERE slug = :slug LIMIT 1';
	$st = $conn->prepare($sql);
	$st->bindValue(':slug', $slug, PDO::PARAM_STR);
	$st->execute();
	$post = $st->fetch(PDO::FETCH_ASSOC);
}

if (!$post) {
	require(ABSPATH . 'includes/page-404.php');
	return;
}

$page_title = $post['title'] . ' | ' . SITE_TITLE;
$meta_description = trim(strip_tags((string)$post['content']));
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
			<h1 class="single-title"><?php echo esc_html($post['title']); ?></h1>
			<p class="text-muted small"><?php echo esc_html((string)$post['created_date']); ?></p>
			<?php if (!empty($post['thumbnail_url'])) { ?>
			<img src="<?php echo esc_url($post['thumbnail_url']); ?>" alt="<?php echo esc_attr($post['title']); ?>" class="img-fluid mb-3">
			<?php } ?>
			<div class="single-description">
				<?php echo $post['content']; ?>
			</div>
		</div>
		<?php widget_aside('bottom-content'); ?>
	</div>
</div>
<?php include TEMPLATE_PATH . '/includes/footer.php'; ?>
