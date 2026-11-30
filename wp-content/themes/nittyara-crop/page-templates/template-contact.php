<?php
/**
 * Template Name: Contact Nittyara
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
$is_mr = nittyara_is_mr();
?>
<section class="nittyara-catalog-hero">
	<div class="nittyara-container">
		<h1><?php the_title(); ?></h1>
	</div>
</section>

<section class="nittyara-section">
	<div class="nittyara-container">
		<div class="nittyara-science-grid">
			<div>
				<div class="nittyara-detail-box" style="margin-bottom:20px;">
					<h3><?php echo $is_mr ? 'अधिकृत संपर्क तपशील' : 'Verified Contact Details'; ?></h3>
					<p><strong><?php echo esc_html( nittyara_t( 'customer_care' ) ); ?>:</strong> <a href="tel:<?php echo esc_html( NITTYARA_CARE_PHONE_NUMBER ); ?>"><?php echo esc_html( NITTYARA_CARE_PHONE ); ?></a></p>
					<p><strong>WhatsApp:</strong> <a href="<?php echo esc_url( nittyara_whatsapp_url() ); ?>" target="_blank" rel="noopener"><?php echo esc_html( NITTYARA_WHATSAPP_DISPLAY ); ?></a></p>
					<p><strong>Email:</strong> <a href="mailto:<?php echo esc_attr( NITTYARA_EMAIL ); ?>"><?php echo esc_html( NITTYARA_EMAIL ); ?></a></p>
					<hr style="border:none;border-top:1px solid #DCE5D8;margin:14px 0;" />
					<p><strong><?php echo esc_html( nittyara_t( 'office_address_label' ) ); ?>:</strong><br/>
						<?php echo esc_html( NITTYARA_ADDRESS ); ?>
					</p>
					<p><strong><?php echo esc_html( nittyara_t( 'factory_address_label' ) ); ?>:</strong><br/>
					<?php echo esc_html( NITTYARA_MANUFACTURING_ADDRESS ); ?></p>
					<div style="display:flex;flex-wrap:wrap;gap:10px;margin-top:16px;">
						<a class="nittyara-btn nittyara-btn-whatsapp" href="<?php echo esc_url( nittyara_whatsapp_url() ); ?>" target="_blank" rel="noopener"><?php echo esc_html( nittyara_t( 'enquire_whatsapp' ) ); ?></a>
						<a class="nittyara-btn nittyara-btn-gold" href="<?php echo esc_url( nittyara_brochure_url() ); ?>" target="_blank" rel="noopener" download><?php echo esc_html( nittyara_t( 'download_brochure' ) ); ?></a>
					</div>
				</div>

				<div class="nittyara-detail-box" style="padding:10px;">
					<iframe title="<?php echo esc_html(NITTYARA_NAME), esc_html( NITTYARA_MANUFACTURING_ADDRESS ); ?></p>"
						src="https://www.google.com/maps?q=Nittyara+Crop+Solutions,+Plot+No.+26,+Auric+City,+Shendra+MIDC,+Chhatrapati+Sambhajinagar+431154,+Maharashtra,+India&output=embed"
						width="100%" height="260" style="border:0;border-radius:10px;" loading="lazy"></iframe>
				</div>
			</div>

			<div>
				<h2 style="margin-bottom:14px;"><?php echo $is_mr ? 'शेतकरी व डीलर चौकशी फॉर्म' : 'Farmer & Dealer Enquiry Form'; ?></h2>
				<?php echo do_shortcode( '[nittyara_enquiry_form]' ); ?>
			</div>
		</div>
	</div>
</section>
<?php get_footer(); ?>
