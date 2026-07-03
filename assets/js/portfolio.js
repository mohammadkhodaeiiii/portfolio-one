/**
 * Portfolio grid progressive enhancements.
 *
 * Adds keyboard support and ARIA attributes to portfolio cards. The layout
 * itself is pure CSS/HTML from block patterns — this script only improves
 * interaction for assistive technology and keyboard users.
 *
 * @package PortfolioOne
 */
( function () {
	'use strict';

	var reducedMotion = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

	/**
	 * Enhance a portfolio card group for keyboard navigation.
	 *
	 * @param {HTMLElement} card Portfolio card element.
	 * @return {void}
	 */
	function enhanceCard( card ) {
		var link = card.querySelector( 'a[href]' );
		var heading = card.querySelector( 'h2, h3, h4' );

		if ( ! link && ! heading ) {
			return;
		}

		card.setAttribute( 'tabindex', '0' );
		card.setAttribute( 'role', 'article' );

		if ( heading && ! card.getAttribute( 'aria-label' ) ) {
			card.setAttribute( 'aria-label', heading.textContent.trim() );
		}

		card.addEventListener( 'keydown', function ( event ) {
			if ( event.key !== 'Enter' && event.key !== ' ' ) {
				return;
			}

			if ( link ) {
				event.preventDefault();
				link.click();
			}
		} );

		if ( ! reducedMotion ) {
			card.addEventListener( 'mouseenter', function () {
				card.classList.add( 'is-hovered' );
			} );

			card.addEventListener( 'mouseleave', function () {
				card.classList.remove( 'is-hovered' );
			} );
		}
	}

	document.addEventListener( 'DOMContentLoaded', function () {
		document
			.querySelectorAll( '.is-style-portfolio-card' )
			.forEach( enhanceCard );
	} );
} )();
