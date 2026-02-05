<?php
/**
 * Plugin Name:       Tiny Markdown Editor
 * Plugin URI:        https://github.com/benitolopez/tiny-markdown-editor
 * Description:       A simple makdown editor for WordPress. This replaces both the classic and block editors to a simple textarea editor with no controls or TinyMCE buttons and no preview.
 * Version:           1.0.0
 * Author:            Benito Lopez
 * Author URI:        https://lopezb.com/
 * Requires at least: 5.3
 * Tested up to:      6.9
 * License:           GPLv3
 * License URI:       http://www.gnu.org/licenses/gpl-3.0.html
 * Text Domain:       tiny-markdown-editor
 * Domain Path:       languages
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

if ( ! class_exists( 'TinyMarkdownEditor' ) ) :

/**
 * Main TinyMarkdownEditor Class
 */
final class TinyMarkdownEditor {

	/**
	 * @var string
	 */
	public $version = '1.0.0';

	/**
	 * @var TinyMarkdownEditor The single instance of the class
	 */
	private static $_instance = null;

	/**
	 * Main TinyMarkdownEditor Instance
	 *
	 * Insures that only one instance of TinyMarkdownEditor exists in memory at any one time.
	 *
	 * @static
	 * @see TME()
	 * @return TinyMarkdownEditor - Main instance
	 */
	public static function instance() {
		if ( is_null( self::$_instance ) ) {
			self::$_instance = new self();
		}

		return self::$_instance;
	}

	/**
	 * Cloning is forbidden.
	 */
	public function __clone() {
		_doing_it_wrong( __FUNCTION__, esc_html__( 'Cheatin&#8217; huh?', 'tiny-markdown-editor' ), '1.0.0' );
	}

	/**
	 * Unserializing instances of this class is forbidden.
	 */
	public function __wakeup() {
		_doing_it_wrong( __FUNCTION__, esc_html__( 'Cheatin&#8217; huh?', 'tiny-markdown-editor' ), '1.0.0' );
	}

	/**
	 * TinyMarkdownEditor Constructor.
	 */
	public function __construct() {
		// Load Composer autoloader
		if ( file_exists( __DIR__ . '/vendor/autoload.php' ) ) {
			require_once __DIR__ . '/vendor/autoload.php';
		}

		$this->setup_constants();
		add_action( 'plugins_loaded', array( $this, 'init' ), 0 );
	}

	/**
	 * Setup plugin constants
	 *
	 * @access private
	 * @return void
	 */
	private function setup_constants() {
		// Plugin Folder Path
		if ( ! defined( 'TME_PLUGIN_DIR' ) ) {
			define( 'TME_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
		}

		// Plugin Basename
		if ( ! defined( 'TME_PLUGIN_BASENAME' ) ) {
			define( 'TME_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );
		}
	}

	/**
	 * Hook into actions and filters
	 */
	public function init() {
		// Include required files
		$this->includes();

		// Set up localisation
		$this->load_textdomain();
	}

	/**
	 * Include required files.
	 *
	 * @access private
	 * @return void
	 */
	private function includes() {
		include_once TME_PLUGIN_DIR . 'includes/tme-disable-block-editor.php';
		include_once TME_PLUGIN_DIR . 'includes/tme-plain-editor.php';
		include_once TME_PLUGIN_DIR . 'includes/tme-markdown-output.php';
	}

	/**
	 * Loads the plugin language files
	 *
	 * @access public
	 * @return void
	 */
	public function load_textdomain() {
		// Set filter for plugin's languages directory
		$tiny_markdown_editor_lang_dir = dirname( TME_PLUGIN_BASENAME ) . '/languages/';
		$tiny_markdown_editor_lang_dir = apply_filters( 'tiny_markdown_editor_languages_directory', $tiny_markdown_editor_lang_dir );

		// Traditional WordPress plugin locale filter
		$locale = apply_filters( 'plugin_locale', get_locale(), 'tiny-markdown-editor' );
		$mofile = sprintf( '%1$s-%2$s.mo', 'tiny-markdown-editor', $locale );

		// Setup paths to current locale file
		$mofile_local  = $tiny_markdown_editor_lang_dir . $mofile;
		$mofile_global = WP_LANG_DIR . '/tiny-markdown-editor/' . $mofile;

		if ( file_exists( $mofile_global ) ) {
			// Look in global /wp-content/languages/tiny-markdown-editor folder
			load_textdomain( 'tiny-markdown-editor', $mofile_global );
		} elseif ( file_exists( $mofile_local ) ) {
			// Look in local /wp-content/plugins/tiny-markdown-editor/languages/ folder
			load_textdomain( 'tiny-markdown-editor', $mofile_local );
		} else {
			// Load the default language files
			load_plugin_textdomain( 'tiny-markdown-editor', false, $tiny_markdown_editor_lang_dir );
		}
	}
}

endif;

/**
 * Returns the main instance of TME to prevent the need to use globals.
 *
 * @return TinyMarkdownEditor
 */
function TME() {
	return TinyMarkdownEditor::instance();
}

// Get TME Running
TME();
