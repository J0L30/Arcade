<?php

// SUB_FOLDER is '' when the CMS is installed at the web root.
// When it lives in a sub-folder, SUB_FOLDER is 'folder-name/'.
if (!defined('SUB_FOLDER')) {
	$ca_sub_folder = '';
	if (defined('ABSPATH') && !empty($_SERVER['SCRIPT_NAME'])) {
		$ca_doc_root = isset($_SERVER['DOCUMENT_ROOT']) ? realpath($_SERVER['DOCUMENT_ROOT']) : '';
		$ca_app_root = realpath(ABSPATH);
		if ($ca_doc_root && $ca_app_root && strpos($ca_app_root, $ca_doc_root) === 0) {
			$ca_rel = str_replace('\\', '/', substr($ca_app_root, strlen($ca_doc_root)));
			$ca_rel = trim($ca_rel, '/');
			if ($ca_rel !== '') {
				$ca_sub_folder = $ca_rel . '/';
			}
		}
	}
	define('SUB_FOLDER', $ca_sub_folder);
}

?>
