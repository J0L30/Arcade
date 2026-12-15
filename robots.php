<?php
// Dynamic robots.txt. Rewritten from /robots.txt by .htaccess.
require_once 'config.php';
require_once 'init.php';

header('Content-Type: text/plain; charset=UTF-8');

$base = rtrim(DOMAIN, '/');
$lines = array(
	'User-agent: *',
	'Allow: /',
	'',
	'# Admin and private code',
	'Disallow: /admin/',
	'Disallow: /admin.php',
	'Disallow: /includes/',
	'Disallow: /classes/',
	'Disallow: /db/',
	'Disallow: /vendor/',
	'Disallow: /connect.php',
	'Disallow: /connect-sample.php',
	'',
	'# Thin and account pages',
	'Disallow: /search/',
	'Disallow: /login/',
	'Disallow: /register/',
	'Disallow: /user/',
	'Disallow: /splash/',
	'',
	'Sitemap: ' . $base . '/sitemap.xml',
	''
);

echo implode("\n", $lines);
exit;
