<?php
/**
 * Block Pattern Class
 *
 * @author Jegstudio
 * @package kitchio-lite
 */
namespace Kitchio_Lite;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Init Class
 *
 * @package kitchio-lite
 */
class Asset_Enqueue {
	/**
	 * Class constructor.
	 */
	public function __construct() {
        add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_scripts' ), 20 );
		add_action( 'enqueue_block_assets', array( $this, 'enqueue_scripts' ) );
        add_action( 'admin_enqueue_scripts', array( $this, 'admin_scripts' ), 20 );
	}

    /**
	 * Enqueue scripts and styles.
	 */
	public function enqueue_scripts() {
		wp_enqueue_style( 'kitchio-lite-style', get_stylesheet_uri(), array(), KITCHIO_LITE_VERSION );

				wp_enqueue_style( 'kitchio-lite-custom-styling', trailingslashit( get_template_directory_uri() ) . '/assets/css/kitchio-lite-custom-styling.css', array(), KITCHIO_LITE_VERSION );
		wp_enqueue_script( 'kitchio-lite-custom-script', trailingslashit( get_template_directory_uri() ) . '/assets/js/kitchio-lite-custom-script.js', array(), KITCHIO_LITE_VERSION, true );
		wp_enqueue_style( 'kitchio-lite-preset', trailingslashit( get_template_directory_uri() ) . '/assets/css/kitchio-lite-preset.css', array(), KITCHIO_LITE_VERSION );
		wp_enqueue_script( 'kitchio-lite-animation-script', trailingslashit( get_template_directory_uri() ) . '/assets/js/kitchio-lite-animation-script.js', array(), KITCHIO_LITE_VERSION, true );


        if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
			wp_enqueue_script( 'comment-reply' );
		}
    }

	/**
	 * Enqueue admin scripts and styles.
	 */
	public function admin_scripts() {
		
    }
}
