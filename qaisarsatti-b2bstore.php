<?php
/**
 * Plugin Name: Qaisar Satti B2B Store
 * Plugin URI: https://store.qaisarsatti.com
 * Description: Free WooCommerce B2B store plugin. Empower you restrict your website to login user.
 * Version: 1.0.0
 * Text Domain: Qaisar Satti Store
 * Author: Qaisar Satti
 * Author URI: https://store.qaisarsatti.com
 */
if (!is_multisite() && !in_array('woocommerce/woocommerce.php', apply_filters('active_plugins', get_option('active_plugins'))) ) {

	function qaisarsatti_b2bstore_admin_notice() {
		$b2bstore_allowed_tags = array(
			'a' => array(
				'class' => array(),
				'href'  => array(),
				'rel'   => array(),
				'title' => array(),
			),
			'b' => array(),
			'div' => array(
				'class' => array(),
				'title' => array(),
				'style' => array(),
			),
			'p' => array(
				'class' => array(),
			),
			'strong' => array(),
		);
		// Deactivate the plugin
		deactivate_plugins(__FILE__);
		$b2bstore_woo_check = '<div id="message" class="error">
			<p><strong>B2B Store plugin is inactive.</strong> The <a href="http://wordpress.org/extend/plugins/woocommerce/">WooCommerce plugin</a> must be active for this plugin to work. Please install &amp; activate WooCommerce »</p></div>';
		echo wp_kses( __( $b2bstore_woo_check, 'qaisarsatti-b2bstore' ), $b2bstore_allowed_tags);
	}
	add_action('admin_notices', 'qaisarsatti_b2bstore_admin_notice');

	
}
add_action( 'init', 'qaisarsatti_store_redirect' );


	function qaisarsatti_store_redirect() {

	if ( !is_user_logged_in() ) {
		  	$loginUrl = wp_login_url();
		  	$currentUrl = home_url($_SERVER['REQUEST_URI']); 
		  	if($loginUrl!=$currentUrl) {
	      		wp_redirect( wp_login_url()); 
	   			exit;
			}
	   }
	}
