<?php
/**
 * Block pattern registration.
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
 * Registers the Portfolio One pattern category and bundled patterns.
 */
final class Patterns implements ServiceInterface {

	/**
	 * Pattern category slug.
	 */
	private const CATEGORY = 'portfolio-one';

	/**
	 * {@inheritDoc}
	 */
	public function register(): void {
		add_action( 'init', array( $this, 'register_category' ) );
		add_action( 'init', array( $this, 'register_patterns' ) );
	}

	/**
	 * Register the Portfolio One pattern category.
	 *
	 * @return void
	 */
	public function register_category(): void {
		register_block_pattern_category(
			self::CATEGORY,
			array(
				'label' => __( 'پورتفولیو وان', 'portfolio-one' ),
			)
		);
	}

	/**
	 * Load and register every pattern file in /patterns.
	 *
	 * @return void
	 */
	public function register_patterns(): void {
		$directory = PORTFOLIO_ONE_PATH . 'patterns/';

		if ( ! is_dir( $directory ) ) {
			return;
		}

		$files = glob( $directory . '*.php' );

		if ( false === $files ) {
			return;
		}

		foreach ( $files as $file ) {
			if ( 'index.php' === basename( $file ) ) {
				continue;
			}

			$pattern = require $file;

			if ( ! is_array( $pattern ) || empty( $pattern['content'] ) ) {
				continue;
			}

			$pattern['categories'] = $pattern['categories'] ?? array( self::CATEGORY );

			register_block_pattern(
				'portfolio-one/' . basename( $file, '.php' ),
				$pattern
			);
		}
	}
}
