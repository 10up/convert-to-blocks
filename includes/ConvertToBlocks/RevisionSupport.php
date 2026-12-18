<?php
/**
 * RevisionSupport
 *
 * @package convert-to-blocks
 */

namespace ConvertToBlocks;

/**
 * RevisionSupport ensures that User navigation across the WordPress Revision
 * Screens.
 */
class RevisionSupport {

	/**
	 * Parent plugin object
	 *
	 * @var Plugin
	 */
	public $container;

	/**
	 * Registers the revision support with WordPress.
	 *
	 * @return void
	 */
	public function register() {
		add_filter( 'wp_redirect', array( $this, 'update_redirect' ) );
		add_filter( 'wp_prepare_revision_for_js', array( $this, 'update_revision_js' ) );
	}

	/**
	 * Only register in admin context.
	 *
	 * @return bool
	 */
	public function can_register() {
		return is_admin();
	}

	/**
	 * If referer was from classic editor or on CE forward back to classic editor.
	 *
	 * @param string $location The redirect location.
	 * @return string
	 */
	public function update_redirect( $location ) {
		if ( $this->container->is_classic_referer() || $this->container->has_classic_param() ) {
			$location = add_query_arg( array( 'classic' => 1 ), $location );
		}

		return $location;
	}

	/**
	 * Ensures that restoring revision from Classic Editor takes user back to CE.
	 *
	 * @param array<string, mixed> $revision_data The revision data array.
	 * @return array<string, mixed>
	 */
	public function update_revision_js( $revision_data ) {
		if ( $this->container->is_classic_referer() || $this->container->has_classic_param() ) {
			$revision_data['restoreUrl'] = add_query_arg( array( 'classic' => 1 ), $revision_data['restoreUrl'] );
		}

		return $revision_data;
	}
}
