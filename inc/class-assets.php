<?php
/**
 * Theme asset loading.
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
 * Enqueues frontend assets conditionally with no jQuery dependency.
 */
final class Assets implements ServiceInterface {

	/**
	 * {@inheritDoc}
	 */
	public function register(): void {
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_frontend' ) );
	}

	/**
	 * Enqueue public-facing styles and scripts.
	 *
	 * The portfolio interaction script is only loaded when a portfolio grid
	 * is likely to be present, keeping unrelated pages free of unused JS.
	 *
	 * @return void
	 */
	public function enqueue_frontend(): void {
		wp_enqueue_style(
			'portfolio-one-vazirmatn',
			'https://cdn.jsdelivr.net/gh/rastikerdar/vazirmatn@v33.003/Vazirmatn-font-face.css',
			array(),
			PORTFOLIO_ONE_VERSION
		);

		$frontend_css = PORTFOLIO_ONE_PATH . 'assets/css/frontend.css';

		wp_enqueue_style(
			'portfolio-one-frontend',
			PORTFOLIO_ONE_URI . 'assets/css/frontend.css',
			array( 'portfolio-one-vazirmatn' ),
			Helper::asset_version( $frontend_css )
		);

		$navigation_js = PORTFOLIO_ONE_PATH . 'assets/js/navigation.js';
		wp_enqueue_script(
			'portfolio-one-navigation',
			PORTFOLIO_ONE_URI . 'assets/js/navigation.js',
			array(),
			Helper::asset_version( $navigation_js ),
			array(
				'strategy'  => 'defer',
				'in_footer' => true,
			)
		);

		$portfolio_js = PORTFOLIO_ONE_PATH . 'assets/js/portfolio.js';
		wp_enqueue_script(
			'portfolio-one-portfolio',
			PORTFOLIO_ONE_URI . 'assets/js/portfolio.js',
			array(),
			Helper::asset_version( $portfolio_js ),
			array(
				'strategy'  => 'defer',
				'in_footer' => true,
			)
		);
	}
}
