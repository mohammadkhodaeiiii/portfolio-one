<?php
/**
 * Portfolio One bootstrap.
 *
 * This file intentionally contains no business logic. It defines the core
 * constants, registers the autoloader and boots the {@see \PortfolioOne\Theme}
 * application container, which in turn registers every theme service.
 *
 * @package PortfolioOne
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'PORTFOLIO_ONE_VERSION' ) ) {
	/**
	 * Theme version, used for asset cache busting.
	 */
	define( 'PORTFOLIO_ONE_VERSION', '1.0.0' );
}

if ( ! defined( 'PORTFOLIO_ONE_PATH' ) ) {
	/**
	 * Absolute filesystem path to the theme root, with a trailing slash.
	 */
	define( 'PORTFOLIO_ONE_PATH', trailingslashit( get_template_directory() ) );
}

if ( ! defined( 'PORTFOLIO_ONE_URI' ) ) {
	/**
	 * Public URL to the theme root, with a trailing slash.
	 */
	define( 'PORTFOLIO_ONE_URI', trailingslashit( get_template_directory_uri() ) );
}

require_once PORTFOLIO_ONE_PATH . 'inc/autoload.php';

/**
 * Boot the theme once the environment is ready so integrations
 * (e.g. WooCommerce) can be detected reliably.
 *
 * @return void
 */
function portfolio_one(): void {
	\PortfolioOne\Theme::instance()->register();
}

add_action( 'after_setup_theme', 'portfolio_one', 0 );
