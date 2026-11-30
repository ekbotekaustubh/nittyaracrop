<?php
/**
 * Single Knowledge Centre Article Template.
 *
 * @package NittyaraCrop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
$is_mr = nittyara_is_mr();

while ( have_posts() ) :
	the_post();
	$share_url = get_permalink();
	$wa_share  = 'https://wa.me/?text=' . rawurlencode( get_the_title() . ' — ' . $share_url );
	?>
	<section class="nittyara-catalog-hero">
		<div class="nittyara-container">
			<span class="nittyara-slide-eyebrow"><?php echo esc_html( get_the_date() ); ?></span>
			<h1><?php the_title(); ?></h1>
		</div>
	</section>

	<section class="nittyara-section">
		<div class="nittyara-container" style="max-width:900px;">
			<article class="nittyara-detail-box" style="padding:30px;">
				<?php if ( has_post_thumbnail() ) : ?>
					<img src="<?php echo esc_url( get_the_post_thumbnail_url( get_the_ID(), 'large' ) ); ?>" alt="<?php the_title_attribute(); ?>" style="border-radius:12px;margin-bottom:20px;max-height:380px;width:100%;object-fit:cover;" />
				<?php endif; ?>

				<div style="font-size:1.05rem;">
					<?php the_content(); ?>
				</div>

				<div style="display:flex;flex-wrap:wrap;gap:10px;margin-top:24px;padding-top:18px;border-top:1px solid #DCE5D8;">
					<a class="nittyara-btn nittyara-btn-whatsapp" href="<?php echo esc_url( $wa_share ); ?>" target="_blank" rel="noopener">
						<?php echo $is_mr ? 'व्हॉट्सॲपवर शेअर करा' : 'Share on WhatsApp'; ?>
					</a>
					<a class="nittyara-btn nittyara-btn-primary" href="<?php echo esc_url( nittyara_catalog_url() ); ?>">
						<?php echo esc_html( nittyara_t( 'explore_products' ) ); ?>
					</a>
				</div>
			</article>
		</div>
	</section>
	<?php
endwhile;
get_footer();
