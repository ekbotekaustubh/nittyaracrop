<?php
/**
 * Default Page Template (About Us, Sustainability, Legal, etc.).
 *
 * @package NittyaraCrop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
while ( have_posts() ) :
	the_post();
	?>
	<section class="nittyara-catalog-hero">
		<div class="nittyara-container">
			<span class="nittyara-slide-eyebrow"><?php echo esc_html( nittyara_t( 'brand_name' ) ); ?></span>
			<h1><?php the_title(); ?></h1>
		</div>
	</section>
	<section class="nittyara-section">
		<div class="nittyara-container">
			<div class="nittyara-detail-box" style="padding:30px;">
				<?php the_content(); ?>
			</div>
		</div>
	</section>
	<?php
endwhile;
get_footer();
