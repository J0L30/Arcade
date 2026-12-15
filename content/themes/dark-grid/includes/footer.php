			</main>
			<footer class="footer">
				<div class="footer-inner">
					<div class="footer-brand">
						<a href="<?php echo DOMAIN ?>" aria-label="<?php echo esc_attr(SITE_TITLE); ?>">
							<img src="<?php echo DOMAIN . SITE_LOGO ?>" alt="<?php echo esc_attr(SITE_TITLE); ?>">
						</a>
						<?php if (SITE_DESCRIPTION) { ?><p><?php echo esc_html(SITE_DESCRIPTION); ?></p><?php } ?>
					</div>
					<div class="footer-widgets">
						<?php
						for ($ca_footer_i = 1; $ca_footer_i <= 3; $ca_footer_i++) {
							ob_start();
							widget_aside('footer-' . $ca_footer_i);
							$ca_footer_html = trim(ob_get_clean());
							if ($ca_footer_html !== '') {
								echo '<div>' . $ca_footer_html . '</div>';
							}
						}
						?>
					</div>
				</div>
			</footer>
			<div class="copyright">
				<div class="container">
					<span>
						<?php
						if(isset($stored_widgets['footer-copyright'])){
							widget_aside('footer-copyright');
						} else {
							echo esc_html(SITE_TITLE . ' © '.date('Y').'. All rights reserved.');
						}
						?>
					</span>
					<span class="dsb-panel">
						<?php
						if(is_login() && USER_ADMIN ){
							echo '<a href="'.DOMAIN.'admin.php">Admin Dashboard</a>';
						} else {
							echo 'V-'.VERSION;
						}
						?>
					</span>
				</div>
			</div>
		</div>
		<script type="text/javascript">
			var CA_DOMAIN = <?php echo json_encode(DOMAIN); ?>;
			var CA_LOGGED_IN = <?php echo $login_user ? 'true' : 'false'; ?>;
			var CA_LOGIN_URL = <?php echo json_encode(get_permalink('login')); ?>;
		</script>
		<script type="text/javascript" src="<?php echo DOMAIN . TEMPLATE_PATH ?>/js/jquery-3.6.2.min.js"></script>
		<script type="text/javascript" src="<?php echo DOMAIN . TEMPLATE_PATH ?>/js/lazysizes.min.js"></script>
		<script type="text/javascript" src="<?php echo DOMAIN . TEMPLATE_PATH ?>/js/bootstrap.min.js"></script>
		<script type="text/javascript" src="<?php echo DOMAIN ?>js/comment-system.js"></script>
		<script type="text/javascript" src="<?php echo DOMAIN . TEMPLATE_PATH ?>/js/script.js"></script>
		<script type="text/javascript" src="<?php echo DOMAIN . TEMPLATE_PATH ?>/js/custom.js"></script>
		<?php load_plugin_footers() ?>
  </body>
</html>
