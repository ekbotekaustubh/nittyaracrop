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
		<span class="nittyara-slide-eyebrow"><?php echo esc_html( nittyara_t( 'company_full' ) ); ?></span>
		<h1><?php the_title(); ?></h1>
	</div>
</section>

<section class="nittyara-section">
	<div class="nittyara-container">
		<div class="nittyara-science-grid">
			<div>
				<div class="nittyara-detail-box" style="margin-bottom:20px;">
					<h3><?php echo $is_mr ? 'अधिकृत संपर्क तपशील' : 'Verified Contact Details'; ?></h3>
					<p><strong><?php echo esc_html( nittyara_t( 'customer_care' ) ); ?>:</strong> <a href="tel:02402481001"><?php echo esc_html( NITTYARA_CARE_PHONE ); ?></a></p>
					<p><strong>WhatsApp:</strong> <a href="<?php echo esc_url( nittyara_whatsapp_url() ); ?>" target="_blank" rel="noopener"><?php echo esc_html( NITTYARA_WHATSAPP_DISPLAY ); ?></a></p>
					<p><strong>Email:</strong> <a href="mailto:<?php echo esc_attr( NITTYARA_EMAIL ); ?>"><?php echo esc_html( NITTYARA_EMAIL ); ?></a></p>
					<hr style="border:none;border-top:1px solid #DCE5D8;margin:14px 0;" />
					<p><strong><?php echo esc_html( nittyara_t( 'office_address_label' ) ); ?>:</strong><br/>
					1) A-80, Shendra Five Star MIDC, Chhatrapati Sambhajinagar, Maharashtra<br/>
					2) Flat No. 302 Green Height, Kanchanwadi, Paithan Road, Chhatrapati Sambhajinagar, Maharashtra</p>
					<p><strong><?php echo esc_html( nittyara_t( 'factory_address_label' ) ); ?>:</strong><br/>
					Gut No. 341, Watur, Dist. Jalna, Maharashtra</p>
					<div style="display:flex;flex-wrap:wrap;gap:10px;margin-top:16px;">
						<a class="nittyara-btn nittyara-btn-whatsapp" href="<?php echo esc_url( nittyara_whatsapp_url() ); ?>" target="_blank" rel="noopener"><?php echo esc_html( nittyara_t( 'enquire_whatsapp' ) ); ?></a>
						<a class="nittyara-btn nittyara-btn-gold" href="<?php echo esc_url( nittyara_brochure_url() ); ?>" target="_blank" rel="noopener" download><?php echo esc_html( nittyara_t( 'download_brochure' ) ); ?></a>
					</div>
				</div>

				<div class="nittyara-detail-box" style="padding:10px;">
					<iframe title="VFPC Limited Shendra Five Star MIDC Location"
						src="https://maps.google.com/maps?q=Shendra%20Five%20Star%20MIDC%20Chhatrapati%20Sambhajinagar&t=&z=12&ie=UTF8&iwloc=&output=embed"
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
