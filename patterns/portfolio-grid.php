<?php
/**
 * Portfolio Grid pattern.
 *
 * @package PortfolioOne
 */

return array(
	'title'       => __( 'شبکه نمونه‌کارها', 'portfolio-one' ),
	'description' => __( 'شبکه واکنش‌گرای پروژه‌های نمونه‌کار ساخته‌شده با بلوک‌های بومی.', 'portfolio-one' ),
	'categories'  => array( 'portfolio-one', 'gallery', 'portfolio' ),
	'keywords'    => array( 'portfolio', 'projects', 'grid', 'work', 'gallery', 'نمونه‌کار', 'پروژه' ),
	'content'     => '<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|30","right":"var:preset|spacing|30"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--30)">
	<!-- wp:heading {"textAlign":"center","fontSize":"x-large"} -->
	<h2 class="wp-block-heading has-text-align-center has-x-large-font-size">نمونه‌کارهای منتخب</h2>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"align":"center","textColor":"muted-foreground"} -->
	<p class="has-text-align-center has-muted-foreground-color has-text-color">مجموعه‌ای از پروژه‌های اخیر در حوزه وب، برندینگ و طراحی محصول.</p>
	<!-- /wp:paragraph -->

	<!-- wp:columns {"style":{"spacing":{"margin":{"top":"var:preset|spacing|50"},"blockGap":{"left":"var:preset|spacing|40"}}}} -->
	<div class="wp-block-columns" style="margin-top:var(--wp--preset--spacing--50)">
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"is-style-portfolio-card","layout":{"type":"constrained"}} -->
			<div class="wp-block-group is-style-portfolio-card">
				<!-- wp:image {"aspectRatio":"4/3","scale":"cover","sizeSlug":"large","style":{"border":{"radius":"var:custom|radius|medium"}}} -->
				<figure class="wp-block-image size-large has-custom-border"><img src="" alt="پیش‌نمایش پروژه یک" style="border-radius:var(--wp--custom--radius--medium);aspect-ratio:4/3;object-fit:cover"/></figure>
				<!-- /wp:image -->
				<!-- wp:heading {"level":3,"fontSize":"large"} -->
				<h3 class="wp-block-heading has-large-font-size">هویت بصری برند</h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph {"textColor":"muted-foreground","fontSize":"small"} -->
				<p class="has-muted-foreground-color has-text-color has-small-font-size">برندینگ · ۱۴۰۳</p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"is-style-portfolio-card","layout":{"type":"constrained"}} -->
			<div class="wp-block-group is-style-portfolio-card">
				<!-- wp:image {"aspectRatio":"4/3","scale":"cover","sizeSlug":"large","style":{"border":{"radius":"var:custom|radius|medium"}}} -->
				<figure class="wp-block-image size-large has-custom-border"><img src="" alt="پیش‌نمایش پروژه دو" style="border-radius:var(--wp--custom--radius--medium);aspect-ratio:4/3;object-fit:cover"/></figure>
				<!-- /wp:image -->
				<!-- wp:heading {"level":3,"fontSize":"large"} -->
				<h3 class="wp-block-heading has-large-font-size">پلتفرم وب</h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph {"textColor":"muted-foreground","fontSize":"small"} -->
				<p class="has-muted-foreground-color has-text-color has-small-font-size">توسعه · ۱۴۰۳</p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"is-style-portfolio-card","layout":{"type":"constrained"}} -->
			<div class="wp-block-group is-style-portfolio-card">
				<!-- wp:image {"aspectRatio":"4/3","scale":"cover","sizeSlug":"large","style":{"border":{"radius":"var:custom|radius|medium"}}} -->
				<figure class="wp-block-image size-large has-custom-border"><img src="" alt="پیش‌نمایش پروژه سه" style="border-radius:var(--wp--custom--radius--medium);aspect-ratio:4/3;object-fit:cover"/></figure>
				<!-- /wp:image -->
				<!-- wp:heading {"level":3,"fontSize":"large"} -->
				<h3 class="wp-block-heading has-large-font-size">اپلیکیشن موبایل</h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph {"textColor":"muted-foreground","fontSize":"small"} -->
				<p class="has-muted-foreground-color has-text-color has-small-font-size">محصول · ۱۴۰۲</p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->',
);
