<?php
/**
 * Testimonials pattern.
 *
 * @package PortfolioOne
 */

return array(
	'title'       => __( 'نظرات مشتریان', 'portfolio-one' ),
	'description' => __( 'نظرات مشتریان در چیدمان کارتی سه‌ستونی.', 'portfolio-one' ),
	'categories'  => array( 'portfolio-one', 'testimonials' ),
	'keywords'    => array( 'testimonials', 'reviews', 'clients', 'نظرات', 'مشتری' ),
	'content'     => '<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|30","right":"var:preset|spacing|30"}},"color":{"background":"var:preset|color|muted"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-background" style="background-color:var(--wp--preset--color--muted);padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--30)">
	<!-- wp:heading {"textAlign":"center","fontSize":"x-large"} -->
	<h2 class="wp-block-heading has-text-align-center has-x-large-font-size">نظر مشتریان</h2>
	<!-- /wp:heading -->

	<!-- wp:columns {"style":{"spacing":{"margin":{"top":"var:preset|spacing|50"},"blockGap":{"left":"var:preset|spacing|40"}}}} -->
	<div class="wp-block-columns" style="margin-top:var(--wp--preset--spacing--50)">
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"is-style-testimonial-card","layout":{"type":"constrained"}} -->
			<div class="wp-block-group is-style-testimonial-card">
				<!-- wp:quote {"className":"is-style-testimonial"} -->
				<blockquote class="wp-block-quote is-style-testimonial"><p>همکاری بسیار روان بود. نتیجه نهایی فراتر از انتظارمان بود و به‌موقع منتشر شد.</p><cite>سارا جانسون، مدیرعامل</cite></blockquote>
				<!-- /wp:quote -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"is-style-testimonial-card","layout":{"type":"constrained"}} -->
			<div class="wp-block-group is-style-testimonial-card">
				<!-- wp:quote {"className":"is-style-testimonial"} -->
				<blockquote class="wp-block-quote is-style-testimonial"><p>توجه به جزئیات و دسترس‌پذیری از همان روز اول این پروژه را متمایز کرد.</p><cite>الکس چن، مدیر محصول</cite></blockquote>
				<!-- /wp:quote -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"is-style-testimonial-card","layout":{"type":"constrained"}} -->
			<div class="wp-block-group is-style-testimonial-card">
				<!-- wp:quote {"className":"is-style-testimonial"} -->
				<blockquote class="wp-block-quote is-style-testimonial"><p>حرفه‌ای، خلاق و آسان برای همکاری. قطعاً دوباره با هم کار خواهیم کرد.</p><cite>ماریا گارسیا، بنیان‌گذار</cite></blockquote>
				<!-- /wp:quote -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->',
);
