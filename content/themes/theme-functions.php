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
		$lang = 'en';
		if (isset($_GET['lang']) && preg_match('/^[a-zA-Z]{2,3}$/', (string)$_GET['lang'])) {
			$lang = strtolower((string)$_GET['lang']);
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
		echo '<link rel="canonical" href="' . esc_url(get_cur_url()) . '">' . "\n";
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

?>
