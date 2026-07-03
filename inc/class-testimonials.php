<?php
/**
 * Testimonials presentation service.
 *
 * Registers testimonial-oriented block styles built on native blocks
 * (core/quote and core/group). No custom post type or storage layer is
 * introduced — testimonials are authored with standard blocks and the
 * bundled testimonials pattern.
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
 * Registers testimonial block styles.
 */
final class Testimonials implements ServiceInterface {

	/**
	 * {@inheritDoc}
	 */
	public function register(): void {
		add_action( 'init', array( $this, 'register_block_styles' ) );
	}

	/**
	 * Register testimonial block styles.
	 *
	 * @return void
	 */
	public function register_block_styles(): void {
		register_block_style(
			'core/quote',
			array(
				'name'  => 'testimonial',
				'label' => __( 'نظر مشتری', 'portfolio-one' ),
			)
		);

		register_block_style(
			'core/group',
			array(
				'name'  => 'testimonial-card',
				'label' => __( 'کارت نظر مشتری', 'portfolio-one' ),
			)
		);
	}
}
