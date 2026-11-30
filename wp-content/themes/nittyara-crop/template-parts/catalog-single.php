<?php
/**
 * Single Product Detail View (10 verified sections + Catalog-Only Enquiry & WhatsApp).
 *
 * @package NittyaraCrop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$pid      = get_the_ID();
$title    = get_the_title( $pid );
$is_mr    = nittyara_is_mr();
$price    = get_post_meta( $pid, '_price', true );
$badge    = get_post_meta( $pid, '_nittyara_badge', true );
$mrp_note = get_post_meta( $pid, '_nittyara_mrp_note', true );
$pack     = get_post_meta( $pid, '_attribute1', true );
$comp     = get_post_meta( $pid, '_attribute2', true );
$dosage_a = get_post_meta( $pid, '_attribute3', true );
$crops_a  = get_post_meta( $pid, '_attribute4', true );
$method_a = get_post_meta( $pid, '_attribute5', true );
$purity   = get_post_meta( $pid, '_attribute6', true );
$license  = get_post_meta( $pid, '_attribute7', true );
$benefits = get_post_meta( $pid, '_nittyara_benefits', true );
$mode     = get_post_meta( $pid, '_nittyara_mode_of_action', true );
$dosage   = get_post_meta( $pid, '_nittyara_dosage', true ) ?: $dosage_a;
$safety   = get_post_meta( $pid, '_nittyara_safety', true );
$gallery  = get_post_meta( $pid, '_nittyara_gallery_urls', true );

$cats     = get_the_terms( $pid, 'al_product-cat' );
$crops_t  = get_the_terms( $pid, 'nittyara_crop' );
$methods_t = get_the_terms( $pid, 'nittyara_method' );

$main_img = get_the_post_thumbnail_url( $pid, 'large' );
if ( ! $main_img ) {
	$main_img = nittyara_media_url( 'nittyara-combo-kits-summary-card.webp' );
}
$gallery_imgs = array( $main_img );
if ( ! empty( $gallery ) ) {
	foreach ( explode( ',', $gallery ) as $g ) {
		$g = trim( $g );
		if ( $g && $g !== $main_img ) {
			$gallery_imgs[] = $g;
		}
	}
}

$wa_msg = $is_mr
	? 'नमस्कार नित्यारा क्रॉप सोल्युशन्स, मला "' . $title . '" या उत्पादनाची किंमत, वापर पद्धत व डीलर माहिती हवी आहे.'
	: 'Hello Nittyara Crop Solutions, I would like pricing, dosage, and Farmer/Dealer quote for "' . $title . '".';
?>

<section class="nittyara-section" style="padding-top:28px;">
	<div class="nittyara-container">
		<nav aria-label="Breadcrumb" style="font-size:0.88rem;margin-bottom:18px;color:#526155;">
			<a href="<?php echo esc_url( $is_mr ? nittyara_page_url( 'home-mr' ) : home_url( '/' ) ); ?>"><?php echo $is_mr ? 'मुख्यपृष्ठ' : 'Home'; ?></a> &raquo;
			<a href="<?php echo esc_url( nittyara_catalog_url() ); ?>"><?php echo $is_mr ? 'उत्पादने' : 'Products'; ?></a> &raquo;
			<?php if ( ! is_wp_error( $cats ) && ! empty( $cats ) ) : ?>
				<a href="<?php echo esc_url( get_term_link( $cats[0] ) ); ?>"><?php echo esc_html( $cats[0]->name ); ?></a> &raquo;
			<?php endif; ?>
			<span><?php echo esc_html( $title ); ?></span>
		</nav>

		<div class="nittyara-single-product-grid">
			<!-- 1. Photo Gallery -->
			<div class="nittyara-gallery-box">
				<img id="nittyara-gallery-main-img" class="nittyara-gallery-main" src="<?php echo esc_url( $main_img ); ?>" alt="<?php echo esc_attr( $title ); ?>" />
				<?php if ( count( $gallery_imgs ) > 1 ) : ?>
					<div class="nittyara-gallery-thumbs">
						<?php foreach ( $gallery_imgs as $idx => $gurl ) : ?>
							<img class="nittyara-gallery-thumb <?php echo 0 === $idx ? 'is-active' : ''; ?>" src="<?php echo esc_url( $gurl ); ?>" data-full="<?php echo esc_url( $gurl ); ?>" alt="<?php echo esc_attr( $title ); ?>" />
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>

			<!-- 2. Summary, Badges, MRP, Specs & CTAs -->
			<div>
				<div style="display:flex;flex-wrap:wrap;gap:8px;margin-bottom:12px;">
					<?php if ( ! is_wp_error( $cats ) && ! empty( $cats ) ) : foreach ( $cats as $c ) : ?>
						<a class="nittyara-pill nittyara-pill-cat" href="<?php echo esc_url( get_term_link( $c ) ); ?>"><?php echo esc_html( $c->name ); ?></a>
					<?php endforeach; endif; ?>
					<?php if ( $badge ) : ?>
						<span class="nittyara-pill nittyara-pill-lotus"><?php echo esc_html( $badge ); ?></span>
					<?php endif; ?>
				</div>

				<h1 style="font-size:clamp(1.7rem,3vw,2.35rem);margin-bottom:10px;"><?php echo esc_html( $title ); ?></h1>

				<?php if ( is_numeric( $price ) && (float) $price > 0 ) : ?>
					<div class="nittyara-mrp-tag" style="font-size:1.1rem;padding:7px 14px;">
						<?php echo esc_html( nittyara_t( 'mrp_label' ) ); ?>: ₹<?php echo esc_html( number_format_i18n( (float) $price ) ); ?>/-
						<span style="font-weight:600;font-size:0.86rem;">(<?php echo esc_html( nittyara_t( 'inclusive_taxes' ) ); ?>)</span>
					</div>
				<?php endif; ?>
				<?php if ( $mrp_note ) : ?>
					<p style="font-size:0.9rem;color:#7B7524;font-weight:700;margin:4px 0 12px;"><?php echo esc_html( $mrp_note ); ?></p>
				<?php endif; ?>

				<!-- 3. Product Introduction -->
				<div style="font-size:1.02rem;margin-bottom:18px;">
					<?php the_content(); ?>
				</div>

				<div style="display:flex;flex-wrap:wrap;gap:10px;margin-bottom:20px;">
					<a class="nittyara-btn nittyara-btn-whatsapp" target="_blank" rel="noopener" href="<?php echo esc_url( nittyara_whatsapp_url( $wa_msg ) ); ?>">
						&#128172; <?php echo esc_html( nittyara_t( 'enquire_whatsapp' ) ); ?>
					</a>
					<a class="nittyara-btn nittyara-btn-primary" href="#nittyara-product-enquiry">
						&#128221; <?php echo esc_html( nittyara_t( 'request_dealer_quote' ) ); ?>
					</a>
					<a class="nittyara-btn nittyara-btn-gold" href="<?php echo esc_url( nittyara_brochure_url() ); ?>" target="_blank" rel="noopener" download>
						&#128196; <?php echo esc_html( nittyara_t( 'download_brochure' ) ); ?>
					</a>
				</div>

				<!-- 5, 6, 7. Composition, Pack Size, Crops, Application Method, License -->
				<table class="nittyara-spec-table">
					<tbody>
						<?php if ( $pack ) : ?>
							<tr><th><?php echo esc_html( nittyara_t( 'pack_size' ) ); ?></th><td><?php echo esc_html( $pack ); ?></td></tr>
						<?php endif; ?>
						<?php if ( $comp ) : ?>
							<tr><th><?php echo esc_html( nittyara_t( 'composition' ) ); ?></th><td><?php echo esc_html( $comp ); ?></td></tr>
						<?php endif; ?>
						<?php if ( $purity ) : ?>
							<tr><th><?php echo $is_mr ? 'तांत्रिक मानक (CFU / pH / शुद्धता)' : 'Technical Standard (CFU / pH / Purity)'; ?></th><td><?php echo esc_html( $purity ); ?></td></tr>
						<?php endif; ?>
						<?php if ( $crops_a || ( ! is_wp_error( $crops_t ) && ! empty( $crops_t ) ) ) : ?>
							<tr>
								<th><?php echo esc_html( nittyara_t( 'recommended_crops' ) ); ?></th>
								<td>
									<?php
									if ( $crops_a ) {
										echo esc_html( $crops_a );
									} else {
										echo esc_html( implode( ', ', wp_list_pluck( $crops_t, 'name' ) ) );
									}
									?>
								</td>
							</tr>
						<?php endif; ?>
						<?php if ( $method_a || ( ! is_wp_error( $methods_t ) && ! empty( $methods_t ) ) ) : ?>
							<tr>
								<th><?php echo esc_html( nittyara_t( 'application_method' ) ); ?></th>
								<td>
									<?php
									if ( $method_a ) {
										echo esc_html( $method_a );
									} else {
										echo esc_html( implode( ', ', wp_list_pluck( $methods_t, 'name' ) ) );
									}
									?>
								</td>
							</tr>
						<?php endif; ?>
						<?php if ( $license ) : ?>
							<tr><th><?php echo $is_mr ? 'परवाना क्रमांक' : 'Regulatory License'; ?></th><td><?php echo esc_html( $license ); ?></td></tr>
						<?php endif; ?>
					</tbody>
				</table>
			</div>
		</div>

		<!-- 4 & 6. Benefits, Mode of Action, Dosage, Safety -->
		<div class="nittyara-detail-panels">
			<?php if ( $benefits ) : ?>
				<div class="nittyara-detail-box">
					<h3><?php echo esc_html( nittyara_t( 'key_benefits' ) ); ?></h3>
					<ul style="padding-left:20px;margin:10px 0 0;">
						<?php foreach ( array_filter( array_map( 'trim', explode( "\n", $benefits ) ) ) as $line ) : ?>
							<li style="margin-bottom:6px;"><?php echo esc_html( ltrim( $line, "-*• \t" ) ); ?></li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endif; ?>

			<?php if ( $mode || $dosage || $safety ) : ?>
				<div class="nittyara-detail-box">
					<?php if ( $dosage ) : ?>
						<h3><?php echo esc_html( nittyara_t( 'dosage' ) ); ?></h3>
						<p style="margin:6px 0 16px;"><?php echo nl2br( esc_html( $dosage ) ); ?></p>
					<?php endif; ?>
					<?php if ( $mode ) : ?>
						<h4><?php echo esc_html( nittyara_t( 'mode_of_action' ) ); ?></h4>
						<p style="margin:6px 0 16px;"><?php echo nl2br( esc_html( $mode ) ); ?></p>
					<?php endif; ?>
					<h4><?php echo esc_html( nittyara_t( 'safety_handling' ) ); ?></h4>
					<p style="margin:6px 0 0;font-size:0.93rem;color:#526155;">
						<?php echo esc_html( $safety ?: ( $is_mr ? 'फक्त शेती वापरासाठी. थंड व कोरड्या जागी, लहान मुलांपासून दूर ठेवा. वापरण्यापूर्वी बाटली चांगली हलवा.' : 'For agricultural use only. Store in a cool, dry place away from direct sunlight and children. Shake liquid bottles well before use.' ) ); ?>
					</p>
				</div>
			<?php endif; ?>
		</div>

		<!-- 10. Inline Product / Dealer Enquiry Form -->
		<div id="nittyara-product-enquiry" style="margin:36px 0;">
			<div class="nittyara-section-head" style="margin-bottom:20px;">
				<span class="nittyara-eyebrow"><?php echo esc_html( $title ); ?></span>
				<h2><?php echo esc_html( nittyara_t( 'product_enquiry' ) ); ?></h2>
			</div>
			<?php echo do_shortcode( '[nittyara_enquiry_form product="' . esc_attr( $title ) . '" type="Product Enquiry"]' ); ?>
		</div>

		<!-- 9. Related Products -->
		<?php
		$rel_args = array(
			'post_type'      => 'al_product',
			'posts_per_page' => 3,
			'post__not_in'   => array( $pid ),
			'lang'           => nittyara_lang(),
		);
		if ( ! is_wp_error( $cats ) && ! empty( $cats ) ) {
			$rel_args['tax_query'] = array(
				array(
					'taxonomy' => 'al_product-cat',
					'field'    => 'term_id',
					'terms'    => wp_list_pluck( $cats, 'term_id' ),
				),
			);
		}
		$rel_q = new WP_Query( $rel_args );
		if ( $rel_q->have_posts() ) :
			?>
			<div style="margin-top:44px;">
				<h2 style="margin-bottom:20px;"><?php echo esc_html( nittyara_t( 'related_products' ) ); ?></h2>
				<div class="nittyara-product-grid">
					<?php
					while ( $rel_q->have_posts() ) {
						$rel_q->the_post();
						nittyara_render_product_card( get_the_ID() );
					}
					wp_reset_postdata();
					?>
				</div>
			</div>
		<?php endif; ?>
	</div>
</section>
