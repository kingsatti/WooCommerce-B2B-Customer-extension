<?php
/**
 * Plugin Name: Qaisar Satti B2B Store
 * Plugin URI: https://store.qaisarsatti.com
 * Description: Free WooCommerce B2B store plugin. Empower you restrict your website to login user.
 * Version: 1.1.0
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
add_action( 'template_redirect', 'qaisarsatti_store_redirect' );
function qaisarsatti_store_redirect() {
	if ( is_user_logged_in() ) {
		return;
	}
	if ( ! function_exists( 'is_account_page' ) ) {
		auth_redirect(); // WooCommerce inactive: use the WordPress login page
	}
	if ( ! is_account_page() ) { // My Account holds login, registration and lost password
		wp_safe_redirect( wc_get_page_permalink( 'myaccount' ) );
		exit;
	}
}

add_filter( 'rest_authentication_errors', 'qaisarsatti_store_redirect_rest' );
function qaisarsatti_store_redirect_rest( $result ) {
	if ( null === $result && ! is_user_logged_in() ) {
		return new WP_Error( 'rest_not_logged_in', 'You must be logged in.', array( 'status' => 401 ) );
	}
	return $result;
}

// Compatible with WooCommerce order storage (HPOS) and the cart and checkout blocks.
add_action( 'before_woocommerce_init', function () {
	if ( class_exists( \Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) {
		\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
		\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'cart_checkout_blocks', __FILE__, true );
	}
} );
