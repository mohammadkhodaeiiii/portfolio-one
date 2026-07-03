<?php
/**
 * Contact pattern.
 *
 * @package PortfolioOne
 */

return array(
	'title'       => __( 'تماس', 'portfolio-one' ),
	'description' => __( 'بخش تماس با اطلاعات و فراخوان اقدام.', 'portfolio-one' ),
	'categories'  => array( 'portfolio-one', 'contact' ),
	'keywords'    => array( 'contact', 'email', 'تماس', 'ارتباط' ),
	'content'     => '<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|30","right":"var:preset|spacing|30"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--30)">
	<!-- wp:heading {"textAlign":"center","fontSize":"x-large"} -->
	<h2 class="wp-block-heading has-text-align-center has-x-large-font-size">در تماس باشید</h2>
	<!-- /wp:heading -->

	<!-- wp:columns {"style":{"spacing":{"margin":{"top":"var:preset|spacing|50"},"blockGap":{"left":"var:preset|spacing|50"}}}} -->
	<div class="wp-block-columns" style="margin-top:var(--wp--preset--spacing--50)">
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:heading {"level":3,"fontSize":"large"} -->
			<h3 class="wp-block-heading has-large-font-size">اطلاعات تماس</h3>
			<!-- /wp:heading -->
			<!-- wp:paragraph -->
			<p><strong>ایمیل:</strong> hello@example.com</p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph -->
			<p><strong>تلفن:</strong> ۰۹۱۲۳۴۵۶۷۸۹</p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph -->
			<p><strong>موقعیت:</strong> همکاری در سراسر جهان</p>
			<!-- /wp:paragraph -->
			<!-- wp:social-links {"iconColor":"primary","iconColorValue":"#6d28d9","className":"is-style-logos-only"} -->
			<ul class="wp-block-social-links has-icon-color is-style-logos-only">
				<!-- wp:social-link {"url":"https://github.com/","service":"github","label":"گیت‌هاب"} /-->
				<!-- wp:social-link {"url":"https://www.linkedin.com/","service":"linkedin","label":"لینکدین"} /-->
				<!-- wp:social-link {"url":"https://x.com/","service":"x","label":"ایکس"} /-->
			</ul>
			<!-- /wp:social-links -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"is-style-card","layout":{"type":"constrained"}} -->
			<div class="wp-block-group is-style-card">
				<!-- wp:paragraph -->
				<p>پروژه‌ای در ذهن دارید؟ پیامی بفرستید تا ظرف ۲۴ ساعت پاسخ شما را بدهم.</p>
				<!-- /wp:paragraph -->
				<!-- wp:buttons -->
				<div class="wp-block-buttons">
					<!-- wp:button -->
					<div class="wp-block-button"><a class="wp-block-button__link wp-element-button">ارسال پیام</a></div>
					<!-- /wp:button -->
				</div>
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
