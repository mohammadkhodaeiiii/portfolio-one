<?php
/**
 * Style variation registration.
 *
 * @package PortfolioOne
 */

declare(strict_types=1);

namespace PortfolioOne;

use PortfolioOne\Interfaces\ServiceInterface;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Surfaces the global style variations bundled under /styles.
 */
final class Styles implements ServiceInterface {

	/**
	 * {@inheritDoc}
	 */
	public function register(): void {
		add_action( 'init', array( $this, 'register_style_variations' ) );
	}

	/**
	 * Announce the bundled style variation files.
	 *
	 * WordPress automatically discovers style variations in /styles when they
	 * follow the theme.json schema. This method fires an action so extensions
	 * (e.g. a future Pro typography manager) can hook in without core changes.
	 *
	 * @return void
	 */
	public function register_style_variations(): void {
		$directory = PORTFOLIO_ONE_PATH . 'styles/';

		if ( ! is_dir( $directory ) ) {
			return;
		}

		$files = glob( $directory . '*.json' );

		if ( false === $files ) {
			return;
		}

		/**
		 * Fires after Portfolio One style variation files are discovered.
		 *
		 * @param array<int, string> $files Absolute paths to variation JSON files.
		 */
		do_action( 'portfolio_one_style_variations_loaded', $files );
	}
}
