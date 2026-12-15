<?php
// Category navigation bar.
$ca_categories = fetch_all_categories();
?>
<div class="category-nav">
	<a href="<?php echo esc_url(DOMAIN); ?>" class="category-nav-link"><?php echo esc_html(_t('All games')); ?></a>
	<?php foreach ($ca_categories as $ca_cat) { ?>
	<a href="<?php echo esc_url(get_permalink('category', $ca_cat->slug)); ?>" class="category-nav-link"><?php echo esc_html($ca_cat->name); ?></a>
	<?php } ?>
</div>
