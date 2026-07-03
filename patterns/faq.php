<?php
/**
 * FAQ pattern.
 *
 * @package PortfolioOne
 */

return array(
	'title'       => __( 'پرسش‌های متداول', 'portfolio-one' ),
	'description' => __( 'پرسش‌های متداول با المان‌های جزئیات دسترس‌پذیر.', 'portfolio-one' ),
	'categories'  => array( 'portfolio-one', 'text' ),
	'keywords'    => array( 'faq', 'questions', 'accordion', 'پرسش', 'سوالات' ),
	'content'     => '<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|30","right":"var:preset|spacing|30"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--30)">
	<!-- wp:heading {"textAlign":"center","fontSize":"x-large"} -->
	<h2 class="wp-block-heading has-text-align-center has-x-large-font-size">پرسش‌های متداول</h2>
	<!-- /wp:heading -->

	<!-- wp:group {"style":{"spacing":{"margin":{"top":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained"}} -->
	<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--50)">
		<!-- wp:details -->
		<details class="wp-block-details"><summary>چه خدماتی ارائه می‌دهید؟</summary><!-- wp:paragraph -->
		<p>طراحی وب، توسعه فرانت‌اند، برندینگ و پشتیبانی مستمر برای حرفه‌ای‌های خلاق و کسب‌وکارهای کوچک ارائه می‌دهم.</p>
		<!-- /wp:paragraph --></details>
		<!-- /wp:details -->

		<!-- wp:details -->
		<details class="wp-block-details"><summary>یک پروژه معمولاً چقدر طول می‌کشد؟</summary><!-- wp:paragraph -->
		<p>بیشتر پروژه‌ها بسته به دامنه کار، تعداد بازبینی‌ها و آماده بودن محتوا، بین یک تا چهار هفته زمان می‌برند.</p>
		<!-- /wp:paragraph --></details>
		<!-- /wp:details -->

		<!-- wp:details -->
		<details class="wp-block-details"><summary>آیا به‌صورت دورکاری هم همکاری می‌کنید؟</summary><!-- wp:paragraph -->
		<p>بله. با مشتریان سراسر جهان از طریق تماس تصویری، ایمیل و تخته‌های مدیریت پروژه همکاری می‌کنم.</p>
		<!-- /wp:paragraph --></details>
		<!-- /wp:details -->

		<!-- wp:details -->
		<details class="wp-block-details"><summary>سیاست بازبینی شما چیست؟</summary><!-- wp:paragraph -->
		<p>هر پلن شامل تعداد مشخصی نوبت بازبینی است. در صورت نیاز می‌توان بازبینی‌های بیشتری اضافه کرد.</p>
		<!-- /wp:paragraph --></details>
		<!-- /wp:details -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->',
);
