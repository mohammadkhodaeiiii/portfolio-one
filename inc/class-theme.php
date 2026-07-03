<?php
/**
 * Theme application container.
 *
 * @package PortfolioOne
 */

declare(strict_types=1);

namespace PortfolioOne;

use PortfolioOne\Interfaces\ServiceInterface;
use PortfolioOne\Traits\Singleton;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Boots and registers every theme service.
 */
final class Theme {

	use Singleton;

	/**
	 * Registered services.
	 *
	 * @var array<int, ServiceInterface>
	 */
	private array $services = array();

	/**
	 * Register all theme services with WordPress.
	 *
	 * @return void
	 */
	public function register(): void {
		$this->services = $this->resolve_services();

		foreach ( $this->services as $service ) {
			$service->register();
		}
	}

	/**
	 * Build the ordered list of theme services.
	 *
	 * This is the single composition root for the theme. New services are
	 * added here without touching the bootstrap or any existing service,
	 * keeping the architecture open for extension and closed for modification.
	 *
	 * @return array<int, ServiceInterface>
	 */
	private function resolve_services(): array {
		return array(
			new Setup(),
			new Assets(),
			new Navigation(),
			new Accessibility(),
			new Editor(),
			new Patterns(),
			new Portfolio(),
			new Testimonials(),
			new Styles(),
			new Performance(),
			new WooCommerce(),
		);
	}
}
