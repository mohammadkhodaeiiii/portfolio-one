<?php
/**
 * Pricing pattern.
 *
 * @package PortfolioOne
 */

return array(
	'title'       => __( 'تعرفه‌ها', 'portfolio-one' ),
	'description' => __( 'جدول تعرفه سه‌سطحی برای خدمات فریلنسری.', 'portfolio-one' ),
	'categories'  => array( 'portfolio-one', 'call-to-action' ),
	'keywords'    => array( 'pricing', 'plans', 'packages', 'تعرفه', 'قیمت', 'پلن' ),
	'content'     => '<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|30","right":"var:preset|spacing|30"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--30)">
	<!-- wp:heading {"textAlign":"center","fontSize":"x-large"} -->
	<h2 class="wp-block-heading has-text-align-center has-x-large-font-size">تعرفه‌ها</h2>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"align":"center","textColor":"muted-foreground"} -->
	<p class="has-text-align-center has-muted-foreground-color has-text-color">پلن‌های منعطف برای هر اندازه پروژه.</p>
	<!-- /wp:paragraph -->

	<!-- wp:columns {"style":{"spacing":{"margin":{"top":"var:preset|spacing|50"},"blockGap":{"left":"var:preset|spacing|40"}}}} -->
	<div class="wp-block-columns" style="margin-top:var(--wp--preset--spacing--50)">
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"is-style-card","layout":{"type":"constrained"}} -->
			<div class="wp-block-group is-style-card">
				<!-- wp:heading {"level":3,"textAlign":"center"} -->
				<h3 class="wp-block-heading has-text-align-center">پایه</h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph {"align":"center","fontSize":"xx-large"} -->
				<p class="has-text-align-center has-xx-large-font-size"><strong>۵ میلیون</strong></p>
				<!-- /wp:paragraph -->
				<!-- wp:list -->
				<ul class="wp-block-list"><li>طراحی تک‌صفحه‌ای</li><li>چیدمان واکنش‌گرا</li><li>۲ نوبت بازبینی</li><li>تحویل یک‌هفته‌ای</li></ul>
				<!-- /wp:list -->
				<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
				<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
				<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button">شروع کنید</a></div>
				<!-- /wp:button --></div>
				<!-- /wp:buttons -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"is-style-card portfolio-one-pricing-featured","layout":{"type":"constrained"}} -->
			<div class="wp-block-group is-style-card portfolio-one-pricing-featured" data-badge="محبوب">
				<!-- wp:heading {"level":3,"textAlign":"center"} -->
				<h3 class="wp-block-heading has-text-align-center">استاندارد</h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph {"align":"center","fontSize":"xx-large"} -->
				<p class="has-text-align-center has-xx-large-font-size"><strong>۱۰ میلیون</strong></p>
				<!-- /wp:paragraph -->
				<!-- wp:list -->
				<ul class="wp-block-list"><li>وب‌سایت چندصفحه‌ای</li><li>سیستم طراحی اختصاصی</li><li>۴ نوبت بازبینی</li><li>تحویل دوهفته‌ای</li><li>راه‌اندازی پایه سئو</li></ul>
				<!-- /wp:list -->
				<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
				<div class="wp-block-buttons"><!-- wp:button -->
				<div class="wp-block-button"><a class="wp-block-button__link wp-element-button">شروع کنید</a></div>
				<!-- /wp:button --></div>
				<!-- /wp:buttons -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"is-style-card","layout":{"type":"constrained"}} -->
			<div class="wp-block-group is-style-card">
				<!-- wp:heading {"level":3,"textAlign":"center"} -->
				<h3 class="wp-block-heading has-text-align-center">ویژه</h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph {"align":"center","fontSize":"xx-large"} -->
				<p class="has-text-align-center has-xx-large-font-size"><strong>۲۰ میلیون</strong></p>
				<!-- /wp:paragraph -->
				<!-- wp:list -->
				<ul class="wp-block-list"><li>وب‌سایت کامل + برندینگ</li><li>انیمیشن‌های پیشرفته</li><li>بازبینی نامحدود</li><li>تحویل چهارهفته‌ای</li><li>پشتیبانی اولویت‌دار</li></ul>
				<!-- /wp:list -->
				<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
				<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
				<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button">تماس با من</a></div>
				<!-- /wp:button --></div>
				<!-- /wp:buttons -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->',
);
