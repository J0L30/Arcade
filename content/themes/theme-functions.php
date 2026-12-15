<?php

// Theme helper functions used by the bundled theme (dark-grid).
// Loaded by index.php before the theme functions.php file.

if (!function_exists('fetch_games_by_type')) {
	function fetch_games_by_type($type = 'new', $amount = 12, $page = 0, $count = true) {
		$data = get_game_list($type, (int)$amount, (int)$page, $count);
		if (!is_array($data)) {
			return array('results' => array(), 'totalRows' => 0, 'totalPages' => 0);
		}
		if (!isset($data['results']) || !is_array($data['results'])) {
			$data['results'] = array();
		}
		if (!isset($data['totalRows'])) $data['totalRows'] = count($data['results']);
		if (!isset($data['totalPages'])) $data['totalPages'] = 0;
		return $data;
	}
}

if (!function_exists('fetch_all_categories')) {
	function fetch_all_categories() {
		$categories = get_all_categories();
		return is_array($categories) ? $categories : array();
	}
}

if (!function_exists('fetch_similar_games')) {
	function fetch_similar_games($game, $amount = 12) {
		$amount = max(1, (int)$amount);
		$results = array();
		$exclude = (isset($game->id)) ? (int)$game->id : 0;
		$cat_ids = array();
		if (isset($game->id) && method_exists($game, 'getCategoryList')) {
			foreach ($game->getCategoryList() as $cat) {
				$cat_ids[] = (int)$cat['id'];
			}
		}
		if (count($cat_ids)) {
			$data = Category::getListByCategories($cat_ids, $amount + 1, 0, true);
			if (isset($data['results']) && is_array($data['results'])) {
				foreach ($data['results'] as $item) {
					if ($item && (int)$item->id !== $exclude) {
						$results[] = $item;
					}
					if (count($results) >= $amount) {
						break;
					}
				}
			}
		}
		if (!count($results)) {
			$data = fetch_games_by_type('random', $amount + 1, 0, false);
			foreach ($data['results'] as $item) {
				if ((int)$item->id !== $exclude) {
					$results[] = $item;
				}
				if (count($results) >= $amount) {
					break;
				}
			}
		}
		return array(
			'results' => $results,
			'totalRows' => count($results),
			'totalPages' => 1
		);
	}
}

if (!function_exists('render_pagination')) {
	function render_pagination($total_page, $cur_page, $show = 8, $type = 'category', $slug = '') {
		$total_page = (int)$total_page;
		$cur_page = (int)$cur_page;
		$show = max(1, (int)$show);
		if ($cur_page < 1) $cur_page = 1;
		if ($total_page <= 1) {
			return;
		}
		if ($cur_page > $total_page) $cur_page = $total_page;

		$start = max(1, $cur_page - intdiv($show, 2));
		$end = min($total_page, $start + $show - 1);
		$start = max(1, $end - $show + 1);

		echo '<ul class="pagination justify-content-center">';
		if ($cur_page > 1) {
			echo '<li class="page-item"><a class="page-link" href="' . esc_url(get_permalink($type, $slug, array('page' => $cur_page - 1))) . '">&laquo;</a></li>';
		}
		for ($i = $start; $i <= $end; $i++) {
			$active = ($i === $cur_page) ? ' active' : '';
			echo '<li class="page-item' . $active . '"><a class="page-link" href="' . esc_url(get_permalink($type, $slug, array('page' => $i))) . '">' . $i . '</a></li>';
		}
		if ($cur_page < $total_page) {
			echo '<li class="page-item"><a class="page-link" href="' . esc_url(get_permalink($type, $slug, array('page' => $cur_page + 1))) . '">&raquo;</a></li>';
		}
		echo '</ul>';
	}
}

if (!function_exists('get_page_title')) {
	function get_page_title() {
		global $page_title;
		if (isset($page_title) && $page_title !== '') {
			return $page_title;
		}
		return SITE_TITLE;
	}
}

if (!function_exists('the_html_attrs')) {
	function the_html_attrs() {
		global $lang_code;
		$lang = 'en';
		if (isset($_GET['lang']) && preg_match('/^[a-zA-Z]{2,3}$/', (string)$_GET['lang'])) {
			$lang = strtolower((string)$_GET['lang']);
		} elseif (!empty($lang_code) && preg_match('/^[a-zA-Z]{2,3}$/', (string)$lang_code)) {
			$lang = strtolower((string)$lang_code);
		}
		$attrs = 'lang="' . esc_attr($lang) . '"';
		$rtl_langs = array('ar', 'he', 'fa', 'ur');
		if (in_array($lang, $rtl_langs, true) && (!defined('DISABLE_RTL') || !DISABLE_RTL)) {
			$attrs .= ' dir="rtl"';
		}
		echo $attrs;
	}
}

if (!function_exists('the_canonical_link')) {
	function the_canonical_link() {
		$url = ca_seo_canonical_url();
		if ($url !== '') {
			echo '<link rel="canonical" href="' . esc_attr($url) . '">' . "\n";
		}
	}
}

if (!function_exists('can_show_leaderboard')) {
	function can_show_leaderboard() {
		// The leaderboard script uses includes/api.php get_scoreboard.
		return true;
	}
}

if (!function_exists('render_game_comments')) {
	function render_game_comments($game_id) {
		global $login_user;
		$game_id = (int)$game_id;
		$logged = $login_user ? '1' : '0';
		echo '<div class="comment-system" id="comment-system" data-game-id="' . $game_id . '" data-logged="' . $logged . '" data-endpoint="' . esc_url(DOMAIN . 'includes/comment.php') . '">';
		if ($login_user) {
			echo '<form class="comment-form" id="comment-form">';
			echo '<input type="hidden" name="game_id" value="' . $game_id . '">';
			echo '<input type="hidden" name="parent_id" value="0">';
			echo '<textarea class="form-control comment-input" name="content" rows="3" maxlength="400" placeholder="' . esc_attr(_t('Write a comment...')) . '" required></textarea>';
			echo '<button type="submit" class="btn btn-primary btn-sm mt-2">' . esc_html(_t('Post comment')) . '</button>';
			echo '<div class="comment-status small mt-1"></div>';
			echo '</form>';
		} else {
			echo '<p class="comment-login-note">' . esc_html(_t('Please log in to post a comment.')) . ' <a href="' . esc_url(get_permalink('login')) . '">' . esc_html(_t('Login')) . '</a></p>';
		}
		echo '<div class="comment-list" id="comment-list"><p class="text-muted small">' . esc_html(_t('Loading comments...')) . '</p></div>';
		echo '</div>';
	}
}

// ---------------------------------------------------------------------------
// SEO helpers
// ---------------------------------------------------------------------------

if (!function_exists('ca_current_lang')) {
	function ca_current_lang() {
		global $lang_code;
		if (isset($_GET['lang']) && preg_match('/^[a-zA-Z]{2,3}$/', (string)$_GET['lang'])) {
			return strtolower((string)$_GET['lang']);
		}
		if (!empty($lang_code) && preg_match('/^[a-zA-Z]{2,3}$/', (string)$lang_code)) {
			return strtolower((string)$lang_code);
		}
		return 'en';
	}
}

if (!function_exists('ca_home_url')) {
	function ca_home_url() {
		global $lang_code;
		if (PRETTY_URL && get_setting_value('lang_code_in_url') && !empty($lang_code)) {
			return DOMAIN . rawurlencode((string)$lang_code) . '/';
		}
		return DOMAIN;
	}
}

if (!function_exists('ca_seo_summary')) {
	function ca_seo_summary($text, $limit = 160) {
		$text = trim(preg_replace('/\s+/u', ' ', strip_tags((string)$text)));
		if ($text === '') {
			return '';
		}
		$limit = max(20, (int)$limit);
		$length = function_exists('mb_strlen') ? mb_strlen($text, 'UTF-8') : strlen($text);
		if ($length <= $limit) {
			return $text;
		}
		$cut = function_exists('mb_substr') ? mb_substr($text, 0, $limit - 1, 'UTF-8') : substr($text, 0, $limit - 1);
		$cut = preg_replace('/\s+\S*$/u', '', $cut);
		if ($cut === '') {
			$cut = function_exists('mb_substr') ? mb_substr($text, 0, $limit - 1, 'UTF-8') : substr($text, 0, $limit - 1);
		}
		return rtrim($cut, " \t\n\r\0\x0B.,;:-") . '…';
	}
}

if (!function_exists('ca_seo_locale')) {
	function ca_seo_locale() {
		$map = array(
			'en' => 'en_US', 'ar' => 'ar_AR', 'fr' => 'fr_FR', 'es' => 'es_ES',
			'de' => 'de_DE', 'it' => 'it_IT', 'pt' => 'pt_PT', 'nl' => 'nl_NL',
			'tr' => 'tr_TR', 'id' => 'id_ID', 'ru' => 'ru_RU', 'ja' => 'ja_JP', 'zh' => 'zh_CN'
		);
		$lang = ca_current_lang();
		return isset($map[$lang]) ? $map[$lang] : 'en_US';
	}
}

if (!function_exists('ca_seo_absolute_url')) {
	function ca_seo_absolute_url($path) {
		$path = trim((string)$path);
		if ($path === '') {
			return '';
		}
		if (preg_match('#^https?://#i', $path)) {
			return $path;
		}
		if (substr($path, 0, 2) === '//') {
			return URL_PROTOCOL . substr($path, 2);
		}
		return DOMAIN . ltrim($path, '/');
	}
}

if (!function_exists('ca_seo_canonical_url')) {
	function ca_seo_canonical_url() {
		global $ca_canonical_url, $ca_no_canonical;
		if (!empty($ca_no_canonical)) {
			return '';
		}
		if (!empty($ca_canonical_url)) {
			return $ca_canonical_url;
		}
		if (!PRETTY_URL) {
			return get_cur_url();
		}
		$parts = parse_url(get_cur_url());
		if (!$parts || empty($parts['host'])) {
			return DOMAIN;
		}
		$url = (isset($parts['scheme']) ? $parts['scheme'] : URL_PROTOCOL) . '://' . $parts['host'];
		if (isset($parts['port'])) {
			$url .= ':' . $parts['port'];
		}
		$url .= isset($parts['path']) ? $parts['path'] : '/';
		return $url;
	}
}

if (!function_exists('ca_seo_meta_description')) {
	function ca_seo_meta_description() {
		global $meta_description, $ca_seo_type, $game;
		$text = ca_seo_summary(isset($meta_description) ? $meta_description : '', 160);
		if ($text === '' && isset($ca_seo_type) && $ca_seo_type === 'game' && isset($game) && !empty($game->title)) {
			$text = ca_seo_summary(sprintf('Play %s online for free on %s. No download needed, works in your browser.', $game->title, SITE_TITLE), 160);
		}
		if ($text === '') {
			$fallback = (defined('META_DESCRIPTION') && META_DESCRIPTION) ? META_DESCRIPTION : SITE_DESCRIPTION;
			$text = ca_seo_summary($fallback, 160);
		}
		if ($text === '') {
			$text = SITE_TITLE;
		}
		return $text;
	}
}

if (!function_exists('ca_seo_image')) {
	function ca_seo_image() {
		global $ca_seo_type, $game;
		$path = '';
		if (isset($ca_seo_type) && $ca_seo_type === 'game' && isset($game)) {
			foreach (array('thumb_1', 'thumb_2', 'thumb_small') as $field) {
				if (!empty($game->$field)) {
					$path = $game->$field;
					break;
				}
			}
		}
		if ($path === '') {
			$path = 'images/og-default.png';
		}
		return ca_seo_absolute_url($path);
	}
}

if (!function_exists('ca_seo_robots')) {
	function ca_seo_robots() {
		global $ca_robots;
		if (!empty($ca_robots)) {
			return $ca_robots;
		}
		return 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1';
	}
}

if (!function_exists('ca_schema_breadcrumb')) {
	function ca_schema_breadcrumb($items) {
		$list = array();
		$last = '';
		foreach ($items as $i => $item) {
			$last = isset($item['url']) ? $item['url'] : $last;
			$list[] = array(
				'@type' => 'ListItem',
				'position' => $i + 1,
				'name' => $item['name'],
				'item' => isset($item['url']) ? $item['url'] : ''
			);
		}
		return array(
			'@type' => 'BreadcrumbList',
			'@id' => $last . '#breadcrumb',
			'itemListElement' => $list
		);
	}
}

if (!function_exists('ca_render_seo_schema')) {
	function ca_render_seo_schema() {
		global $ca_seo_type, $game, $category, $archive_title, $games;
		$lang = ca_current_lang();
		$home = ca_home_url();
		$org_id = $home . '#organization';
		$web_id = $home . '#website';
		$type = isset($ca_seo_type) ? $ca_seo_type : '';
		$canonical = ca_seo_canonical_url();
		$graph = array();
		if (stripos(ca_seo_robots(), 'noindex') !== false) {
			return;
		}

		$org = array(
			'@type' => 'Organization',
			'@id' => $org_id,
			'name' => SITE_TITLE,
			'url' => $home,
			'logo' => array('@type' => 'ImageObject', 'url' => DOMAIN . 'images/cloudarcade-logo.png')
		);
		$search_target = PRETTY_URL
			? get_permalink('search') . '{search_term_string}'
			: DOMAIN . 'index.php?viewpage=search&key={search_term_string}';
		$website = array(
			'@type' => 'WebSite',
			'@id' => $web_id,
			'url' => $home,
			'name' => SITE_TITLE,
			'description' => SITE_DESCRIPTION,
			'inLanguage' => $lang,
			'publisher' => array('@id' => $org_id),
			'potentialAction' => array(
				'@type' => 'SearchAction',
				'target' => array('@type' => 'EntryPoint', 'urlTemplate' => $search_target),
				'query-input' => 'required name=search_term_string'
			)
		);

		if ($type === 'game' && isset($game) && is_object($game)) {
			$url = get_permalink('game', $game->slug);
			$genres = array();
			$first_cat = null;
			if (method_exists($game, 'getCategoryList')) {
				foreach ($game->getCategoryList() as $cat_row) {
					$cat_obj = Category::getById(isset($cat_row['id']) ? $cat_row['id'] : 0);
					if ($cat_obj) {
						$genres[] = $cat_obj->name;
						if (!$first_cat) {
							$first_cat = $cat_obj;
						}
					}
				}
			}
			$desc = trim(strip_tags((string)$game->description));
			if ($desc === '') {
				$desc = sprintf('Play %s online for free on %s.', $game->title, SITE_TITLE);
			}
			$video = array(
				'@type' => 'VideoGame',
				'@id' => $url . '#videogame',
				'name' => $game->title,
				'url' => $url,
				'description' => ca_seo_summary($desc, 500),
				'image' => ca_seo_image(),
				'gamePlatform' => array('Web browser', 'HTML5'),
				'applicationCategory' => 'Game',
				'operatingSystem' => 'Any',
				'isAccessibleForFree' => true,
				'offers' => array('@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'USD'),
				'publisher' => array('@id' => $org_id),
				'inLanguage' => $lang
			);
			if (count($genres)) {
				$video['genre'] = $genres;
			}
			if (!empty($game->createddate)) {
				$ts = strtotime((string)$game->createddate);
				if ($ts) {
					$video['datePublished'] = date('c', $ts);
				}
			}
			$up = (int)$game->upvote;
			$down = (int)$game->downvote;
			$count = $up + $down;
			if ($count > 0) {
				$rating = round(($up / $count) * 5, 1);
				if ($rating < 1) {
					$rating = 1;
				}
				$video['aggregateRating'] = array(
					'@type' => 'AggregateRating',
					'ratingValue' => $rating,
					'bestRating' => 5,
					'worstRating' => 1,
					'ratingCount' => $count
				);
			}
			$graph[] = $video;
			$crumbs = array(array('name' => _t('Home'), 'url' => $home));
			if ($first_cat) {
				$crumbs[] = array('name' => $first_cat->name, 'url' => get_permalink('category', $first_cat->slug));
			}
			$crumbs[] = array('name' => $game->title, 'url' => $url);
			$graph[] = ca_schema_breadcrumb($crumbs);
			$graph[] = $org;
			$graph[] = $website;
		} elseif (($type === 'category' || $type === 'tag') && $canonical !== '') {
			$graph[] = array(
				'@type' => 'CollectionPage',
				'@id' => $canonical . '#webpage',
				'url' => $canonical,
				'name' => get_page_title(),
				'description' => ca_seo_meta_description(),
				'isPartOf' => array('@id' => $web_id),
				'inLanguage' => $lang
			);
			$crumbs = array(array('name' => _t('Home'), 'url' => $home));
			if ($type === 'category' && isset($category) && is_object($category)) {
				$crumbs[] = array('name' => $category->name, 'url' => get_permalink('category', $category->slug));
			} elseif ($type === 'tag' && !empty($archive_title)) {
				$crumbs[] = array('name' => _t('Tag') . ': ' . $archive_title, 'url' => $canonical);
			}
			if (count($crumbs) > 1) {
				$graph[] = ca_schema_breadcrumb($crumbs);
			}
			if (isset($games) && is_array($games) && count($games)) {
				$items = array();
				$pos = 1;
				foreach (array_slice($games, 0, 20) as $item) {
					if (!is_object($item) || empty($item->slug)) {
						continue;
					}
					$items[] = array(
						'@type' => 'ListItem',
						'position' => $pos++,
						'url' => get_permalink('game', $item->slug),
						'name' => $item->title
					);
				}
				if (count($items)) {
					$graph[] = array('@type' => 'ItemList', '@id' => $canonical . '#games', 'itemListElement' => $items);
				}
			}
			$graph[] = $org;
			$graph[] = $website;
		} elseif ($type === 'home' || $type === '') {
			$graph[] = $org;
			$graph[] = $website;
			if ($type === 'home') {
				$graph[] = array(
					'@type' => 'WebPage',
					'@id' => $home . '#webpage',
					'url' => $home,
					'name' => get_page_title(),
					'description' => ca_seo_meta_description(),
					'isPartOf' => array('@id' => $web_id),
					'about' => array('@id' => $org_id),
					'inLanguage' => $lang
				);
			}
		} elseif ($canonical !== '') {
			$graph[] = array(
				'@type' => 'WebPage',
				'@id' => $canonical . '#webpage',
				'url' => $canonical,
				'name' => get_page_title(),
				'description' => ca_seo_meta_description(),
				'isPartOf' => array('@id' => $web_id),
				'inLanguage' => $lang
			);
		}

		if (!count($graph)) {
			return;
		}
		$data = array('@context' => 'https://schema.org', '@graph' => $graph);
		echo '<script type="application/ld+json">' . json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) . '</script>' . "\n";
	}
}

if (!function_exists('ca_seo_head')) {
	function ca_seo_head() {
		$title = get_page_title();
		$desc = ca_seo_meta_description();
		$canonical = ca_seo_canonical_url();
		$image = ca_seo_image();
		$locale = ca_seo_locale();

		echo '<meta name="description" content="' . esc_attr($desc) . '">' . "\n";
		echo '<meta name="robots" content="' . esc_attr(ca_seo_robots()) . '">' . "\n";
		if ($canonical !== '') {
			echo '<link rel="canonical" href="' . esc_attr($canonical) . '">' . "\n";
		}
		echo '<meta name="theme-color" content="#090b11">' . "\n";
		echo '<meta property="og:site_name" content="' . esc_attr(SITE_TITLE) . '">' . "\n";
		echo '<meta property="og:locale" content="' . esc_attr($locale) . '">' . "\n";
		echo '<meta property="og:type" content="website">' . "\n";
		echo '<meta property="og:title" content="' . esc_attr($title) . '">' . "\n";
		echo '<meta property="og:description" content="' . esc_attr($desc) . '">' . "\n";
		if ($canonical !== '') {
			echo '<meta property="og:url" content="' . esc_attr($canonical) . '">' . "\n";
		}
		echo '<meta property="og:image" content="' . esc_attr($image) . '">' . "\n";
		echo '<meta property="og:image:alt" content="' . esc_attr($title) . '">' . "\n";
		echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
		echo '<meta name="twitter:title" content="' . esc_attr($title) . '">' . "\n";
		echo '<meta name="twitter:description" content="' . esc_attr($desc) . '">' . "\n";
		echo '<meta name="twitter:image" content="' . esc_attr($image) . '">' . "\n";
		if ($canonical !== '') {
			echo '<meta name="twitter:url" content="' . esc_attr($canonical) . '">' . "\n";
		}
		ca_render_seo_schema();
	}
}

if (!function_exists('ca_breadcrumbs')) {
	function ca_breadcrumbs($items) {
		if (!count($items)) {
			return;
		}
		echo '<nav class="breadcrumbs" aria-label="' . esc_attr(_t('Breadcrumb')) . '"><ol>';
		$last = count($items) - 1;
		foreach (array_values($items) as $i => $item) {
			echo '<li>';
			if ($i < $last && !empty($item['url'])) {
				echo '<a href="' . esc_attr($item['url']) . '">' . esc_html($item['name']) . '</a>';
			} else {
				echo '<span aria-current="page">' . esc_html($item['name']) . '</span>';
			}
			echo '</li>';
		}
		echo '</ol></nav>';
	}
}

?>
