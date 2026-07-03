<?php
/**
 * Services pattern.
 *
 * @package PortfolioOne
 */

return array(
	'title'       => __( 'خدمات', 'portfolio-one' ),
	'description' => __( 'بخش خدمات سه‌ستونی با کارت‌ها.', 'portfolio-one' ),
	'categories'  => array( 'portfolio-one', 'services' ),
	'keywords'    => array( 'services', 'offerings', 'خدمات', 'فعالیت' ),
	'content'     => '<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|30","right":"var:preset|spacing|30"}},"color":{"background":"var:preset|color|muted"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-background" style="background-color:var(--wp--preset--color--muted);padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--30)">
	<!-- wp:heading {"textAlign":"center","fontSize":"x-large"} -->
	<h2 class="wp-block-heading has-text-align-center has-x-large-font-size">چه کاری انجام می‌دهم</h2>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"align":"center","textColor":"muted-foreground"} -->
	<p class="has-text-align-center has-muted-foreground-color has-text-color">خدماتی متناسب برای تحقق ایده‌های شما.</p>
	<!-- /wp:paragraph -->

	<!-- wp:columns {"style":{"spacing":{"margin":{"top":"var:preset|spacing|50"},"blockGap":{"left":"var:preset|spacing|40"}}}} -->
	<div class="wp-block-columns" style="margin-top:var(--wp--preset--spacing--50)">
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"is-style-card","layout":{"type":"constrained"}} -->
			<div class="wp-block-group is-style-card">
				<!-- wp:heading {"level":3,"fontSize":"large"} -->
				<h3 class="wp-block-heading has-large-font-size">طراحی وب</h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph {"textColor":"muted-foreground"} -->
				<p class="has-muted-foreground-color has-text-color">رابط‌های زیبا و واکنش‌گرا که حول مخاطب و اهداف شما طراحی می‌شوند.</p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"is-style-card","layout":{"type":"constrained"}} -->
			<div class="wp-block-group is-style-card">
				<!-- wp:heading {"level":3,"fontSize":"large"} -->
				<h3 class="wp-block-heading has-large-font-size">توسعه</h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph {"textColor":"muted-foreground"} -->
				<p class="has-muted-foreground-color has-text-color">وب‌سایت‌های سریع، دسترس‌پذیر و قابل نگهداری که با استانداردهای مدرن ساخته می‌شوند.</p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"is-style-card","layout":{"type":"constrained"}} -->
			<div class="wp-block-group is-style-card">
				<!-- wp:heading {"level":3,"fontSize":"large"} -->
				<h3 class="wp-block-heading has-large-font-size">برندینگ</h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph {"textColor":"muted-foreground"} -->
				<p class="has-muted-foreground-color has-text-color">هویت‌های بصری منسجم که برند شما را به‌یادماندنی و یکپارچه می‌کنند.</p>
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
