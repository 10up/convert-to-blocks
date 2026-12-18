<?php
/**
 * JS & CSS Assets
 *
 * @package convert-to-blocks
 */

namespace ConvertToBlocks;

/**
 * Assets is the central location to manage script & style dependencies
 * of the plugin.
 */
class Assets {

	/**
	 * Flag stores whether the assets have been registered with WordPress.
	 *
	 * @var bool
	 */
	public $registered = false;

	/**
	 * Registers the plugin scripts and styles.
	 *
	 * @return void
	 */
	public function register() {
		wp_register_script(
			'convert_to_blocks_editor',
			plugins_url( 'build/editor.js', CONVERT_TO_BLOCKS_PLUGIN ),
			array(
				'wp-blocks',
				'wp-element',
				'wp-data',
				'lodash',
			),
			CONVERT_TO_BLOCKS_VERSION,
			true
		);

		add_action(
			'enqueue_block_editor_assets',
			array( $this, 'do_assets' ),
			1000
		);
	}

	/**
	 * Enqueues the plugin scripts and styles.
	 *
	 * @return void
	 */
	public function do_assets() {
		wp_enqueue_script( 'convert_to_blocks_editor' );
	}

	/**
	 * Checks if the current request needs Gutenberg Migration Assets.
	 * Only checks for Admin here because the Screen hasn't initialized
	 * yet.
	 *
	 * @return bool
	 */
	public function can_register() {
		return is_admin();
	}

	/* helpers */

	/**
	 * Checks if current screen is for the Block Editor. Duck typed for
	 * unit testing.
	 *
	 * Props: wp-includes/script-loader.php
	 *
	 * @return bool
	 */
	public function is_block_editor() {
		global $current_screen;

		return ! empty( $current_screen ) &&
			is_object( $current_screen ) &&
			method_exists( $current_screen, 'is_block_editor' ) &&
			$current_screen->is_block_editor();
	}
}
