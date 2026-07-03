<?php
/**
 * Portfolio presentation service.
 *
 * Provides portfolio-specific block style variations built entirely on top of
 * native WordPress blocks. By design this service does NOT register a custom
 * post type or any plugin-territory functionality — portfolios are composed
 * from standard pages, the Query Loop and the bundled block patterns. This
 * keeps content portable and compliant with the Theme Review Guidelines.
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
 * Registers portfolio-oriented block styles.
 */
final class Portfolio implements ServiceInterface {

	/**
	 * {@inheritDoc}
	 */
	public function register(): void {
		add_action( 'init', array( $this, 'register_block_styles' ) );
	}

	/**
	 * Register block styles used to compose portfolio layouts.
	 *
	 * @return void
	 */
	public function register_block_styles(): void {
		register_block_style(
			'core/image',
			array(
				'name'  => 'portfolio-overlay',
				'label' => __( 'روکش نمونه‌کار', 'portfolio-one' ),
			)
		);

		register_block_style(
			'core/group',
			array(
				'name'  => 'portfolio-card',
				'label' => __( 'کارت نمونه‌کار', 'portfolio-one' ),
			)
		);

		register_block_style(
			'core/columns',
			array(
				'name'  => 'portfolio-masonry',
				'label' => __( 'چیدمان آجری نمونه‌کار', 'portfolio-one' ),
			)
		);
	}
}
