<?php

// Plugin loader for CloudArcade.
// Plugins live in content/plugins/<dir-name>/ and are inactive when the folder
// name starts with an underscore.

if (!defined('PLUGIN_PATH')) {
	define('PLUGIN_PATH', 'content/plugins/');
}

$plugin_list = array();
$loaded_plugins = array();

if (!function_exists('ca_plugin_read_info')) {
	function ca_plugin_read_info($dir_name) {
		$dir_name = basename((string)$dir_name);
		$full = ABSPATH . PLUGIN_PATH . $dir_name;
		$info = array();
		$info_file = $full . '/info.json';
		if (file_exists($info_file)) {
			$decoded = json_decode(file_get_contents($info_file), true);
			if (is_array($decoded)) {
				$info = $decoded;
			}
		}
		$info['dir_name'] = $dir_name;
		$info['path'] = $full;
		if (!isset($info['name']) || $info['name'] === '') $info['name'] = $dir_name;
		if (!isset($info['version'])) $info['version'] = '';
		if (!isset($info['author'])) $info['author'] = '';
		if (!isset($info['website'])) $info['website'] = '';
		if (!isset($info['description'])) $info['description'] = '';
		if (!isset($info['documentation'])) $info['documentation'] = '';
		return $info;
	}

	function ca_plugin_scan() {
		global $plugin_list;
		$plugin_list = array();
		$base = ABSPATH . PLUGIN_PATH;
		if (!is_dir($base)) {
			return;
		}
		$dirs = scandir($base);
		if (!is_array($dirs)) {
			return;
		}
		foreach ($dirs as $dir) {
			if ($dir === '.' || $dir === '..') {
				continue;
			}
			if (!is_dir($base . $dir)) {
				continue;
			}
			$plugin_list[] = ca_plugin_read_info($dir);
		}
	}
}

ca_plugin_scan();

function is_plugin_exist($dir_name) {
	$dir_name = basename((string)$dir_name);
	if ($dir_name === '' || $dir_name === '.' || $dir_name === '..') {
		return false;
	}
	return is_dir(ABSPATH . PLUGIN_PATH . $dir_name);
}

function get_plugin_info($dir_name) {
	$dir_name = basename((string)$dir_name);
	if (!is_plugin_exist($dir_name)) {
		return null;
	}
	return ca_plugin_read_info($dir_name);
}

function ca_plugin_is_active($dir_name) {
	return substr((string)$dir_name, 0, 1) !== '_';
}

function ca_plugin_include($dir_name, $files) {
	$path = ABSPATH . PLUGIN_PATH . $dir_name;
	foreach ($files as $file) {
		if (file_exists($path . '/' . $file)) {
			include_once $path . '/' . $file;
			return true;
		}
	}
	return false;
}

function load_plugins($hook = 'index') {
	global $plugin_list, $loaded_plugins;
	if (!is_array($plugin_list)) {
		return;
	}
	foreach ($plugin_list as $plugin) {
		$dir_name = $plugin['dir_name'];
		if (!ca_plugin_is_active($dir_name)) {
			continue;
		}
		if (isset($loaded_plugins[$dir_name])) {
			continue;
		}
		$loaded_plugins[$dir_name] = true;
		// A plugin may ship a bootstrap file. header.php and footer.php are
		// loaded separately through load_plugin_headers/load_plugin_footers.
		ca_plugin_include($dir_name, array('plugin.php', 'main.php', 'index.php'));
	}
}

function load_plugin_headers() {
	global $plugin_list;
	if (!is_array($plugin_list)) {
		return;
	}
	foreach ($plugin_list as $plugin) {
		$dir_name = $plugin['dir_name'];
		if (!ca_plugin_is_active($dir_name)) {
			continue;
		}
		ca_plugin_include($dir_name, array('header.php'));
	}
}

function load_plugin_footers() {
	global $plugin_list;
	if (!is_array($plugin_list)) {
		return;
	}
	foreach ($plugin_list as $plugin) {
		$dir_name = $plugin['dir_name'];
		if (!ca_plugin_is_active($dir_name)) {
			continue;
		}
		ca_plugin_include($dir_name, array('footer.php'));
	}
}

?>
