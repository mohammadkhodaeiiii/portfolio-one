<?php
/**
 * About Me pattern.
 *
 * @package PortfolioOne
 */

return array(
	'title'       => __( 'درباره من', 'portfolio-one' ),
	'description' => __( 'بخش درباره من با تصویر پرتره و معرفی در دو ستون.', 'portfolio-one' ),
	'categories'  => array( 'portfolio-one', 'about' ),
	'keywords'    => array( 'about', 'bio', 'introduction', 'درباره', 'معرفی' ),
	'content'     => '<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|30","right":"var:preset|spacing|30"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--30)">
	<!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|50"}}}} -->
	<div class="wp-block-columns are-vertically-aligned-center">
		<!-- wp:column {"verticalAlignment":"center","width":"40%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:40%">
			<!-- wp:image {"sizeSlug":"large","className":"is-style-rounded"} -->
			<figure class="wp-block-image size-large is-style-rounded"><img src="" alt="تصویر پرتره"/></figure>
			<!-- /wp:image -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"verticalAlignment":"center","width":"60%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:60%">
			<!-- wp:paragraph {"textColor":"primary","fontSize":"small"} -->
			<p class="has-primary-color has-text-color has-small-font-size">درباره من</p>
			<!-- /wp:paragraph -->
			<!-- wp:heading {"fontSize":"x-large"} -->
			<h2 class="wp-block-heading has-x-large-font-size">خالقی پرشور با تمرکز بر جزئیات</h2>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"textColor":"muted-foreground"} -->
			<p class="has-muted-foreground-color has-text-color">به برندها و افراد کمک می‌کنم داستان خود را با طراحی هوشمندانه و کدنویسی تمیز و دسترس‌پذیر روایت کنند. با سال‌ها تجربه در وب، برندینگ و محصول، ایده‌ها را به تجربه‌های دیجیتال صیقل‌خورده تبدیل می‌کنم.</p>
			<!-- /wp:paragraph -->
			<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} -->
			<div class="wp-block-buttons">
				<!-- wp:button -->
				<div class="wp-block-button"><a class="wp-block-button__link wp-element-button">دانلود رزومه</a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->',
);
