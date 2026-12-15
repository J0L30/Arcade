<?php

http_response_code(404);

require_once( TEMPLATE_PATH . '/functions.php' );

$page_title = '404 - '._t('Page not found').' | '.SITE_TITLE;
$meta_description = _t('Page not found');
$ca_seo_type = '404';
$ca_robots = 'noindex, follow';
$ca_no_canonical = true;

require( TEMPLATE_PATH . '/404.php' );

?>