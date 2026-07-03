<?php
/**
 * Experience Timeline pattern.
 *
 * @package PortfolioOne
 */

return array(
	'title'       => __( 'گاه‌شمار تجربه‌ها', 'portfolio-one' ),
	'description' => __( 'خط زمانی عمودی از سوابق کاری.', 'portfolio-one' ),
	'categories'  => array( 'portfolio-one', 'text' ),
	'keywords'    => array( 'experience', 'timeline', 'work', 'career', 'تجربه', 'سابقه' ),
	'content'     => '<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|30","right":"var:preset|spacing|30"}},"color":{"background":"var:preset|color|muted"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-background" style="background-color:var(--wp--preset--color--muted);padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--30)">
	<!-- wp:heading {"textAlign":"center","fontSize":"x-large"} -->
	<h2 class="wp-block-heading has-text-align-center has-x-large-font-size">سوابق کاری</h2>
	<!-- /wp:heading -->

	<!-- wp:group {"style":{"spacing":{"margin":{"top":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|40"}},"layout":{"type":"constrained"}} -->
	<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--50)">
		<!-- wp:group {"className":"is-style-card","style":{"border":{"right":{"color":"var:preset|color|primary","width":"4px"}}},"layout":{"type":"constrained"}} -->
		<div class="wp-block-group is-style-card" style="border-right-color:var(--wp--preset--color--primary);border-right-width:4px">
			<!-- wp:paragraph {"textColor":"primary","fontSize":"small"} -->
			<p class="has-primary-color has-text-color has-small-font-size">۱۴۰۱ — اکنون</p>
			<!-- /wp:paragraph -->
			<!-- wp:heading {"level":3,"fontSize":"large"} -->
			<h3 class="wp-block-heading has-large-font-size">طراح ارشد · نام استودیو</h3>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"textColor":"muted-foreground"} -->
			<p class="has-muted-foreground-color has-text-color">هدایت طراحی محصولات اصلی و راهنمایی یک تیم کوچک و چندتخصصی.</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"is-style-card","style":{"border":{"right":{"color":"var:preset|color|primary","width":"4px"}}},"layout":{"type":"constrained"}} -->
		<div class="wp-block-group is-style-card" style="border-right-color:var(--wp--preset--color--primary);border-right-width:4px">
			<!-- wp:paragraph {"textColor":"primary","fontSize":"small"} -->
			<p class="has-primary-color has-text-color has-small-font-size">۱۳۹۸ — ۱۴۰۱</p>
			<!-- /wp:paragraph -->
			<!-- wp:heading {"level":3,"fontSize":"large"} -->
			<h3 class="wp-block-heading has-large-font-size">توسعه‌دهنده وب · نام آژانس</h3>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"textColor":"muted-foreground"} -->
			<p class="has-muted-foreground-color has-text-color">ساخت و انتشار وب‌سایت‌ها و وب‌اپلیکیشن‌های واکنش‌گرا برای مشتریان مختلف.</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->',
);
