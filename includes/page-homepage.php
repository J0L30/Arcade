<?php

$ca_seo_type = 'home';
$ca_canonical_url = ca_home_url();
$page_title = SITE_TITLE . (SITE_DESCRIPTION ? ' - ' . SITE_DESCRIPTION : '');
$meta_description = (defined('META_DESCRIPTION') && META_DESCRIPTION) ? META_DESCRIPTION : SITE_DESCRIPTION;

require(TEMPLATE_PATH . '/home.php');

?>
