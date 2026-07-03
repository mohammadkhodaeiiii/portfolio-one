<?php
/**
 * Skills pattern.
 *
 * @package PortfolioOne
 */

return array(
	'title'       => __( 'مهارت‌ها', 'portfolio-one' ),
	'description' => __( 'بخش مهارت‌ها با نوارهای پیشرفت برچسب‌دار.', 'portfolio-one' ),
	'categories'  => array( 'portfolio-one', 'text' ),
	'keywords'    => array( 'skills', 'expertise', 'progress', 'مهارت', 'تخصص' ),
	'content'     => '<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|30","right":"var:preset|spacing|30"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--30)">
	<!-- wp:heading {"textAlign":"center","fontSize":"x-large"} -->
	<h2 class="wp-block-heading has-text-align-center has-x-large-font-size">مهارت‌ها و تخصص‌ها</h2>
	<!-- /wp:heading -->

	<!-- wp:columns {"style":{"spacing":{"margin":{"top":"var:preset|spacing|50"},"blockGap":{"left":"var:preset|spacing|50"}}}} -->
	<div class="wp-block-columns" style="margin-top:var(--wp--preset--spacing--50)">
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"layout":{"type":"flex","justifyContent":"space-between"}} -->
			<div class="wp-block-group"><!-- wp:paragraph -->
			<p>طراحی رابط و تجربه کاربری</p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"textColor":"muted-foreground"} -->
			<p class="has-muted-foreground-color has-text-color">۹۵٪</p>
			<!-- /wp:paragraph --></div>
			<!-- /wp:group -->
			<!-- wp:group {"className":"portfolio-one-skill-bar","style":{"color":{"background":"var:preset|color|muted"},"border":{"radius":"999px"}},"layout":{"type":"default"}} -->
			<div class="wp-block-group portfolio-one-skill-bar has-background" style="border-radius:999px;background-color:var(--wp--preset--color--muted)"><!-- wp:group {"className":"portfolio-one-skill-fill","style":{"color":{"gradient":"var:preset|gradient|primary-to-secondary"},"border":{"radius":"999px"},"dimensions":{"minHeight":"10px"}},"layout":{"type":"default"}} -->
			<div class="wp-block-group portfolio-one-skill-fill has-background" style="border-radius:999px;min-height:10px;background:var(--wp--preset--gradient--primary-to-secondary);width:95%"></div>
			<!-- /wp:group --></div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"layout":{"type":"flex","justifyContent":"space-between"}} -->
			<div class="wp-block-group"><!-- wp:paragraph -->
			<p>توسعه فرانت‌اند</p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"textColor":"muted-foreground"} -->
			<p class="has-muted-foreground-color has-text-color">۹۰٪</p>
			<!-- /wp:paragraph --></div>
			<!-- /wp:group -->
			<!-- wp:group {"className":"portfolio-one-skill-bar","style":{"color":{"background":"var:preset|color|muted"},"border":{"radius":"999px"}},"layout":{"type":"default"}} -->
			<div class="wp-block-group portfolio-one-skill-bar has-background" style="border-radius:999px;background-color:var(--wp--preset--color--muted)"><!-- wp:group {"className":"portfolio-one-skill-fill","style":{"color":{"gradient":"var:preset|gradient|primary-to-secondary"},"border":{"radius":"999px"},"dimensions":{"minHeight":"10px"}},"layout":{"type":"default"}} -->
			<div class="wp-block-group portfolio-one-skill-fill has-background" style="border-radius:999px;min-height:10px;background:var(--wp--preset--gradient--primary-to-secondary);width:90%"></div>
			<!-- /wp:group --></div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->',
);
