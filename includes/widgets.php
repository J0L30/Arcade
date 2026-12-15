<?php

// Built-in widgets. Themes register their own widgets in functions.php.

if (!class_exists('Widget_HTML')) {
	class Widget_HTML extends Widget {
		public function __construct() {
			$this->name = 'HTML';
			$this->id_base = 'html';
			$this->description = 'Custom HTML block.';
		}

		public function widget($instance, $args = array()) {
			$text = isset($instance['text']) ? $instance['text'] : '';
			if ($text === '') {
				return;
			}
			echo '<div class="widget widget-html">';
			echo $text;
			echo '</div>';
		}

		public function form($instance = array()) {
			$text = isset($instance['text']) ? $instance['text'] : '';
			?>
			<div class="form-group">
				<label><?php _e('HTML content') ?>:</label>
				<textarea class="form-control" name="text" rows="4"><?php echo esc_html($text); ?></textarea>
			</div>
			<?php
		}
	}
}

register_widget('Widget_HTML');

?>
