<?php
// Self-hosted game upload handler. The upload form in core/addgame.php posts here.

if (session_status() == PHP_SESSION_NONE) {
	session_start();
}
require_once('../config.php');
require_once('../init.php');
require_once('admin-functions.php');

if (count($_POST) == 0) {
	$_POST = $_GET;
}

$username = isset($_SESSION['username']) ? $_SESSION['username'] : '';
if (!$username || !USER_ADMIN) {
	exit('logout');
}

function ca_upload_error($messages) {
	$data = urlencode(json_encode($messages));
	header('Location: dashboard.php?viewpage=addgame&status=error&error-data=' . $data);
	exit;
}

function ca_remove_dir($dir) {
	if (!is_dir($dir)) {
		return;
	}
	$items = scandir($dir);
	foreach ($items as $item) {
		if ($item === '.' || $item === '..') {
			continue;
		}
		$path = $dir . '/' . $item;
		if (is_dir($path)) {
			ca_remove_dir($path);
		} else {
			unlink($path);
		}
	}
	rmdir($dir);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
	header('Location: dashboard.php?viewpage=addgame');
	exit;
}

if (!csrf_verify()) {
	ca_upload_error(array('Security check failed. Reload the page and try again.'));
}

$errors = array();
$title = isset($_POST['title']) ? trim((string)$_POST['title']) : '';
$description = isset($_POST['description']) ? (string)$_POST['description'] : '';
$instructions = isset($_POST['instructions']) ? (string)$_POST['instructions'] : '';
$tags = isset($_POST['tags']) ? trim((string)$_POST['tags']) : '';
$width = isset($_POST['width']) ? (int)$_POST['width'] : 720;
$height = isset($_POST['height']) ? (int)$_POST['height'] : 1080;
if ($width < 1) $width = 720;
if ($height < 1) $height = 1080;

if ($title === '') {
	$errors[] = 'Game title is required.';
}

if (CUSTOM_SLUG && isset($_POST['slug']) && $_POST['slug'] !== '') {
	$slug = esc_slug((string)$_POST['slug']);
} else {
	$slug = esc_slug(strtolower(str_replace(' ', '-', $title)));
}
if ($slug === '') {
	$errors[] = 'Game slug is required.';
}

$category_names = array();
if (isset($_POST['category'])) {
	if (is_array($_POST['category'])) {
		foreach ($_POST['category'] as $cat_name) {
			$cat_name = trim((string)$cat_name);
			if ($cat_name !== '') {
				$category_names[] = $cat_name;
			}
		}
	} else {
		foreach (commas_to_array((string)$_POST['category']) as $cat_name) {
			$cat_name = trim((string)$cat_name);
			if ($cat_name !== '') {
				$category_names[] = $cat_name;
			}
		}
	}
}
if (!count($category_names)) {
	$category_names[] = 'Other';
}

if (count($errors) === 0 && Game::getBySlug($slug)) {
	header('Location: dashboard.php?viewpage=addgame&status=exist');
	exit;
}

if (count($errors) === 0 && (!isset($_FILES['gamefile']) || !is_uploaded_file($_FILES['gamefile']['tmp_name']))) {
	$errors[] = 'Game file (.zip) is required.';
}

if (count($errors) === 0) {
	$file = $_FILES['gamefile'];
	if ($file['error'] !== UPLOAD_ERR_OK) {
		$errors[] = 'Upload failed (error code ' . (int)$file['error'] . ').';
	} elseif (strtolower(pathinfo($file['name'], PATHINFO_EXTENSION)) !== 'zip') {
		$errors[] = 'Game file must be a .zip archive.';
	} elseif ($file['size'] > 200 * 1024 * 1024) {
		$errors[] = 'Game file is too large (max 200 MB).';
	}
}

$games_dir = ABSPATH . 'games';
$thumbs_dir = ABSPATH . 'thumbs';
$game_dir = $games_dir . '/' . $slug;

if (count($errors) === 0) {
	if (!is_dir($games_dir) && !mkdir($games_dir, 0755, true)) {
		$errors[] = 'Cannot create the games folder.';
	}
	if (!is_dir($thumbs_dir) && !mkdir($thumbs_dir, 0755, true)) {
		$errors[] = 'Cannot create the thumbs folder.';
	}
	if (is_dir($game_dir)) {
		$errors[] = 'The game folder already exists.';
	}
}

if (count($errors) === 0) {
	$zip = new ZipArchive;
	if ($zip->open($_FILES['gamefile']['tmp_name']) !== true) {
		$errors[] = 'Cannot open the zip file.';
	} else {
		// Reject archives that try to write outside the target folder.
		for ($i = 0; $i < $zip->numFiles; $i++) {
			$entry = $zip->getNameIndex($i);
			if ($entry === false) {
				continue;
			}
			$normalized = str_replace('\\', '/', $entry);
			if (strpos($normalized, "\0") !== false || substr($normalized, 0, 1) === '/' || preg_match('#(^|/)\.\.(/|$)#', $normalized)) {
				$errors[] = 'The zip file contains an unsafe path.';
				break;
			}
		}
		if (count($errors) === 0) {
			if (!mkdir($game_dir, 0755, true)) {
				$errors[] = 'Cannot create the game folder.';
			} elseif (!$zip->extractTo($game_dir)) {
				$errors[] = 'Cannot extract the zip file.';
			}
		}
		$zip->close();
	}
}

$thumb_exts = array('jpg', 'jpeg', 'png');
if (count($errors) === 0) {
	if (!file_exists($game_dir . '/index.html')) {
		$errors[] = 'The zip file must contain index.html in its root.';
	}
	foreach (array('thumb_1', 'thumb_2') as $thumb_name) {
		$found = '';
		foreach ($thumb_exts as $ext) {
			if (file_exists($game_dir . '/' . $thumb_name . '.' . $ext)) {
				$found = $ext;
				break;
			}
		}
		if ($found === '') {
			$errors[] = 'The zip file must contain ' . $thumb_name . '.jpg in its root.';
		}
	}
}

if (count($errors)) {
	if (is_dir($game_dir)) {
		ca_remove_dir($game_dir);
	}
	ca_upload_error($errors);
}

// Copy the thumbnails to /thumbs and build the database values.
$thumb_paths = array();
foreach (array('thumb_1', 'thumb_2') as $thumb_name) {
	$ext = '';
	foreach ($thumb_exts as $candidate) {
		if (file_exists($game_dir . '/' . $thumb_name . '.' . $candidate)) {
			$ext = $candidate;
			break;
		}
	}
	$target_name = $slug . '-' . $thumb_name . '.' . $ext;
	$target_abs = $thumbs_dir . '/' . $target_name;
	if (!copy($game_dir . '/' . $thumb_name . '.' . $ext, $target_abs)) {
		ca_remove_dir($game_dir);
		ca_upload_error(array('Cannot save the thumbnail file. Check folder permissions.'));
	}
	$thumb_paths[$thumb_name] = '/thumbs/' . $target_name;
}

$thumb_small = '';
if (SMALL_THUMB) {
	$source_abs = ABSPATH . ltrim($thumb_paths['thumb_2'], '/');
	imgResize($source_abs, 160, 160, $slug);
	$info = pathinfo($source_abs);
	$thumb_small = '/thumbs/' . $slug . '-' . $info['filename'] . '_small.' . $info['extension'];
}

$post_data = array(
	'title' => $title,
	'description' => html_purify($description),
	'instructions' => html_purify($instructions),
	'category' => implode(',', $category_names),
	'source' => 'self',
	'thumb_1' => $thumb_paths['thumb_1'],
	'thumb_2' => $thumb_paths['thumb_2'],
	'thumb_small' => $thumb_small,
	'url' => '/games/' . $slug . '/index.html',
	'width' => $width,
	'height' => $height,
	'tags' => $tags,
	'slug' => $slug,
	'published' => isset($_POST['published']) ? 1 : 0
);

$game = new Game;
$game->storeFormValues($post_data);
$game->insert();

// Create missing categories and link them to the game.
foreach ($category_names as $cat_name) {
	$category = new Category;
	$exist = $category->isCategoryExist($cat_name);
	if (!$exist) {
		$category->storeFormValues(array(
			'name' => htmlspecialchars($cat_name),
			'slug' => esc_slug($cat_name),
			'description' => '',
			'meta_description' => '',
			'priority' => 0
		));
		$category->insert();
	}
	$cat_id = Category::getIdByName(htmlspecialchars($cat_name));
	if ($cat_id) {
		$category->addToCategory($game->id, $cat_id);
	}
}

if (function_exists('_trigger_auto_sitemap')) {
	_trigger_auto_sitemap();
}

header('Location: dashboard.php?viewpage=addgame&status=added');
exit;
?>
