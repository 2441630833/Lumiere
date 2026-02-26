<?php
/**
 * Lumiere functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Lumiere
 * @since Lumiere 1.0
 */

declare( strict_types = 1 );

if ( ! function_exists( 'fashion_nook_unregister_patterns' ) ) :
	/**
	 * Unregister Jetpack patterns and core patterns bundled in WordPress.
	 */
	function fashion_nook_unregister_patterns() {
		$pattern_names = array(
			// Jetpack form patterns.
			'contact-form',
			'newsletter-form',
			'rsvp-form',
			'registration-form',
			'appointment-form',
			'feedback-form',
			// Patterns bundled in WordPress core.
			// These would be removed by remove_theme_support( 'core-block-patterns' )
			// if it's called on the init action with priority 9 from a plugin, not from a theme.
			'core/query-standard-posts',
			'core/query-medium-posts',
			'core/query-small-posts',
			'core/query-grid-posts',
			'core/query-large-title-posts',
			'core/query-offset-posts',
			'core/social-links-shared-background-color',
		);
		foreach ( $pattern_names as $pattern_name ) {
			$pattern = \WP_Block_Patterns_Registry::get_instance()->get_registered( $pattern_name );
			if ( $pattern ) {
				unregister_block_pattern( $pattern_name );
			}
		}
	}

endif;

if ( ! function_exists( 'fashion_nook_setup' ) ) :
	/**
	 * Sets up theme defaults and registers support for various WordPress features.
	 *
	 * @since Lumiere 1.0
	 *
	 * @return void
	 */
	function fashion_nook_setup() {
		/**
		 * About Theme Function
		 */
		require get_theme_file_path( '/admin/about-theme.php' );
		add_editor_style( array( 'admin/style.css' ) );

		// Enqueue editor styles.
		add_editor_style( 'style.css' );
		// Unregister Jetpack form patterns and core patterns bundled in WordPress.
		// Simple sites
		fashion_nook_unregister_patterns();
		add_filter( 'wp_loaded', function () {
			// Atomic sites
			fashion_nook_unregister_patterns();
		} );
		// Remove theme support for the core and featured patterns coming from the Dotorg pattern directory.
		remove_theme_support( 'core-block-patterns' );
	}

endif;

add_action( 'after_setup_theme', 'fashion_nook_setup' );

if ( ! function_exists( 'fashion_nook_styles' ) ) :
	/**
	 * Enqueue styles.
	 *
	 * @since Lumiere 1.0
	 *
	 * @return void
	 */
	function fashion_nook_styles() {

		// Register theme stylesheet.
		wp_register_style(
			'fashion-nook-style',
			get_stylesheet_directory_uri() . '/style.css',
			array(),
			wp_get_theme()->get( 'Version' )
		);

		// Enqueue theme stylesheet.
		wp_enqueue_style( 'fashion-nook-style' );

	}

endif;

add_action( 'wp_enqueue_scripts', 'fashion_nook_styles' );

if ( ! function_exists( 'lumiere_enqueue_extra_styles' ) ) :
	/**
	 * Enqueue Lumière custom styles — Google Fonts + lumiere-custom.css
	 *
	 * @since Lumière 1.0
	 * @return void
	 */
	function lumiere_enqueue_extra_styles() {

		// 1. Google Fonts — Playfair Display (Inter is already bundled as a local font)
		wp_enqueue_style(
			'lumiere-google-fonts',
			'https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&display=swap',
			array(),
			null
		);

		// 2. Lumière custom CSS (loads after the main theme stylesheet)
		wp_enqueue_style(
			'lumiere-custom',
			get_stylesheet_directory_uri() . '/assets/css/lumiere-custom.css',
			array( 'fashion-nook-style', 'lumiere-google-fonts' ),
			filemtime( get_stylesheet_directory() . '/assets/css/lumiere-custom.css' )
		);
	}
endif;

add_action( 'wp_enqueue_scripts', 'lumiere_enqueue_extra_styles', 20 );


if ( ! function_exists( 'fashion_nook_remove_upsells' ) ) :
	/**
	 * Remove upsells from product description.
	 *
	 * @since Lumiere 1.0
	 *
	 * @return void
	 */
	function fashion_nook_remove_upsells() {
		remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_upsell_display', 15 );
	}

endif;

add_action( 'init', 'fashion_nook_remove_upsells' );

if ( ! function_exists( 'lumiere_ensure_policy_pages' ) ) :
	function lumiere_ensure_policy_pages() {
		if ( ! function_exists( 'get_page_by_path' ) || ! function_exists( 'wp_insert_post' ) ) {
			return;
		}

		$pages = array(
			array(
				'post_title' => 'Privacy Policy',
				'post_name'  => 'privacy-policy',
			),
			array(
				'post_title' => 'Terms of Service',
				'post_name'  => 'terms-of-service',
			),
			array(
				'post_title' => 'Refund & Returns Policy',
				'post_name'  => 'refund-returns-policy',
			),
		);

		foreach ( $pages as $page ) {
			$existing = get_page_by_path( $page['post_name'] );
			if ( $existing instanceof \WP_Post ) {
				continue;
			}

			wp_insert_post(
				array(
					'post_title'   => $page['post_title'],
					'post_name'    => $page['post_name'],
					'post_status'  => 'publish',
					'post_type'    => 'page',
					'post_content' => '',
				)
			);
		}
	}
endif;

add_action( 'after_switch_theme', 'lumiere_ensure_policy_pages' );
add_action( 'admin_init', 'lumiere_ensure_policy_pages' );
