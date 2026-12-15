<?php
// Category navigation bar.
$ca_categories = fetch_all_categories();
$ca_current_category = '';
if (isset($url_params[0]) && $url_params[0] === 'category' && isset($url_params[1])) {
	$ca_current_category = (string)$url_params[1];
} elseif (isset($_GET['viewpage']) && $_GET['viewpage'] === 'category' && isset($_GET['slug'])) {
	$ca_current_category = (string)$_GET['slug'];
} elseif (isset($_GET['slug']) && isset($category) && is_object($category) && isset($category->slug)) {
	$ca_current_category = (string)$category->slug;
}
?>
<nav class="category-nav" aria-label="<?php echo esc_attr(_t('Game categories')); ?>">
	<a href="<?php echo esc_url(ca_home_url()); ?>" class="category-nav-link"><?php echo esc_html(_t('All games')); ?></a>
	<?php foreach ($ca_categories as $ca_cat) {
		$ca_is_active = ($ca_current_category !== '' && $ca_current_category === $ca_cat->slug);
		?>
	<a href="<?php echo esc_url(get_permalink('category', $ca_cat->slug)); ?>" class="category-nav-link<?php echo $ca_is_active ? ' is-active' : ''; ?>"<?php echo $ca_is_active ? ' aria-current="page"' : ''; ?>><?php echo esc_html($ca_cat->name); ?></a>
	<?php } ?>
</nav>
