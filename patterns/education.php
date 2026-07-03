<?php
/**
 * Education pattern.
 *
 * @package PortfolioOne
 */

return array(
	'title'       => __( 'تحصیلات', 'portfolio-one' ),
	'description' => __( 'بخش تحصیلات شامل مدارک و گواهی‌نامه‌ها.', 'portfolio-one' ),
	'categories'  => array( 'portfolio-one', 'text' ),
	'keywords'    => array( 'education', 'degree', 'certification', 'تحصیلات', 'مدرک' ),
	'content'     => '<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|30","right":"var:preset|spacing|30"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--30)">
	<!-- wp:heading {"textAlign":"center","fontSize":"x-large"} -->
	<h2 class="wp-block-heading has-text-align-center has-x-large-font-size">تحصیلات</h2>
	<!-- /wp:heading -->

	<!-- wp:columns {"style":{"spacing":{"margin":{"top":"var:preset|spacing|50"},"blockGap":{"left":"var:preset|spacing|40"}}}} -->
	<div class="wp-block-columns" style="margin-top:var(--wp--preset--spacing--50)">
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"is-style-card","layout":{"type":"constrained"}} -->
			<div class="wp-block-group is-style-card">
				<!-- wp:paragraph {"textColor":"primary","fontSize":"small"} -->
				<p class="has-primary-color has-text-color has-small-font-size">۱۳۹۴ — ۱۳۹۸</p>
				<!-- /wp:paragraph -->
				<!-- wp:heading {"level":3,"fontSize":"large"} -->
				<h3 class="wp-block-heading has-large-font-size">کارشناسی علوم کامپیوتر</h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph {"textColor":"muted-foreground"} -->
				<p class="has-muted-foreground-color has-text-color">نام دانشگاه — فارغ‌التحصیل با رتبه ممتاز.</p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"is-style-card","layout":{"type":"constrained"}} -->
			<div class="wp-block-group is-style-card">
				<!-- wp:paragraph {"textColor":"primary","fontSize":"small"} -->
				<p class="has-primary-color has-text-color has-small-font-size">۱۳۹۹</p>
				<!-- /wp:paragraph -->
				<!-- wp:heading {"level":3,"fontSize":"large"} -->
				<h3 class="wp-block-heading has-large-font-size">گواهی‌نامه طراحی تجربه کاربری</h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph {"textColor":"muted-foreground"} -->
				<p class="has-muted-foreground-color has-text-color">گواهی‌نامه حرفه‌ای در حوزه طراحی تجربه کاربری.</p>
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
