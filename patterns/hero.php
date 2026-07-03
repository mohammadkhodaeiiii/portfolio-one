<?php
/**
 * Hero pattern.
 *
 * @package PortfolioOne
 */

return array(
	'title'       => __( 'قهرمان (Hero)', 'portfolio-one' ),
	'description' => __( 'بخش قهرمان تمام‌عرض با معرفی، عنوان و دکمه‌های فراخوان.', 'portfolio-one' ),
	'categories'  => array( 'portfolio-one', 'banner' ),
	'keywords'    => array( 'hero', 'banner', 'intro', 'cta', 'قهرمان', 'معرفی' ),
	'content'     => '<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70","left":"var:preset|spacing|30","right":"var:preset|spacing|30"}},"color":{"gradient":"var:preset|gradient|primary-to-secondary"}},"textColor":"primary-foreground","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-primary-foreground-color has-text-color" style="padding-top:var(--wp--preset--spacing--70);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--70);padding-left:var(--wp--preset--spacing--30);background:var(--wp--preset--gradient--primary-to-secondary)">
	<!-- wp:paragraph {"align":"center","fontSize":"medium"} -->
	<p class="has-text-align-center has-medium-font-size">سلام، من یک حرفه‌ای خلاق هستم</p>
	<!-- /wp:paragraph -->

	<!-- wp:heading {"textAlign":"center","level":1,"fontSize":"xx-large"} -->
	<h1 class="wp-block-heading has-text-align-center has-xx-large-font-size">تجربه‌های دیجیتال طراحی و خلق می‌کنم</h1>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"align":"center","fontSize":"large"} -->
	<p class="has-text-align-center has-large-font-size">یک قالب پورتفولیوی مدرن و سبک برای فریلنسرها، توسعه‌دهندگان، طراحان و آژانس‌های خلاق.</p>
	<!-- /wp:paragraph -->

	<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} -->
	<div class="wp-block-buttons">
		<!-- wp:button {"backgroundColor":"background","textColor":"primary"} -->
		<div class="wp-block-button"><a class="wp-block-button__link has-primary-color has-background-background-color has-text-color has-background wp-element-button">مشاهده نمونه‌کارها</a></div>
		<!-- /wp:button -->

		<!-- wp:button {"className":"is-style-outline"} -->
		<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button">تماس با من</a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->
</div>
<!-- /wp:group -->',
);
