<?php
/**
 * Knowledge Centre / Blog Archive Template.
 *
 * @package NittyaraCrop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
$is_mr = nittyara_is_mr();
?>
<section class="nittyara-catalog-hero">
	<div class="nittyara-container">
		<span class="nittyara-slide-eyebrow"><?php echo $is_mr ? 'कृषी मार्गदर्शन व लेख' : 'Agronomy & Soil Health Blog'; ?></span>
		<h1><?php echo $is_mr ? 'नित्यारा ज्ञान केंद्र (Knowledge Centre)' : 'Nittyara Knowledge Centre'; ?></h1>
		<p style="max-width:720px;margin:0;color:#E6EFE2;">
			<?php echo $is_mr
				? 'पीक पोषण, मातीचे आरोग्य, सूक्ष्म अन्नद्रव्य व्यवस्थापन, ठिबक सिंचन व सेंद्रिय शेतीविषयी उपयुक्त लेख.'
				: 'Practical crop nutrition, soil health, micronutrient management, and seasonal farming articles for Maharashtra & Indian growers.'; ?>
		</p>
	</div>
</section>

<section class="nittyara-section">
	<div class="nittyara-container">
		<form method="get" action="<?php echo esc_url( nittyara_page_url( 'knowledge-centre' ) ); ?>" style="display:flex;gap:10px;max-width:560px;margin-bottom:28px;">
			<input type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php echo $is_mr ? 'लेख शोधा...' : 'Search articles...'; ?>" style="flex:1;min-height:44px;padding:10px 14px;border:1px solid #C6D3C1;border-radius:10px;" />
			<button type="submit" class="nittyara-btn nittyara-btn-primary"><?php echo $is_mr ? 'शोधा' : 'Search'; ?></button>
		</form>

		<?php if ( have_posts() ) : ?>
			<div class="nittyara-product-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					$thumb = get_the_post_thumbnail_url( get_the_ID(), 'medium_large' ) ?: nittyara_media_url( 'nittyara-field-sunrise.webp' );
					?>
					<article class="nittyara-product-card">
						<img src="<?php echo esc_url( $thumb ); ?>" alt="<?php the_title_attribute(); ?>" style="height:190px;width:100%;object-fit:cover;" loading="lazy" />
						<div class="nittyara-card-body">
							<span class="nittyara-pill nittyara-pill-leaf" style="align-self:flex-start;margin-bottom:8px;"><?php echo esc_html( get_the_date() ); ?></span>
							<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
							<p class="nittyara-card-excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22 ) ); ?></p>
							<a class="nittyara-btn nittyara-btn-outline" href="<?php the_permalink(); ?>"><?php echo esc_html( nittyara_t( 'read_article' ) ); ?></a>
						</div>
					</article>
				<?php endwhile; ?>
			</div>
			<div style="margin-top:28px;"><?php the_posts_pagination(); ?></div>
		<?php else : ?>
			<p><?php echo $is_mr ? 'सध्या लेख उपलब्ध नाहीत.' : 'No articles found.'; ?></p>
		<?php endif; ?>
	</div>
</section>
<?php get_footer(); ?>
