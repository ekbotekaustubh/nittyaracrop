<?php
/**
 * Site Footer with dynamic EN/MR logo, verified VFPC Limited addresses, quick links & floating WhatsApp.
 *
 * @package NittyaraCrop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$is_mr = function_exists( 'nittyara_is_mr' ) && nittyara_is_mr();
$wa_product_context = is_singular( 'al_product' ) ? get_the_title() : '';
?>
</main>

<footer class="nittyara-site-footer">
	<div class="nittyara-container">
		<div class="nittyara-footer-grid">
			<div>
				<div class="nittyara-footer-logo">
					<img src="<?php echo esc_url( nittyara_logo_url() ); ?>" alt="<?php echo esc_attr( nittyara_t( 'brand_name' ) ); ?>" loading="lazy" />
				</div>
				<p style="font-weight:700;color:#F0D798;margin:4px 0 8px;">
					<?php echo esc_html( nittyara_t( 'tagline' ) ); ?>
				</p>
				<p style="font-style:italic;color:#97D4E3;margin:0 0 12px;">
					&ldquo;<?php echo esc_html( nittyara_t( 'motto' ) ); ?>&rdquo;
				</p>
				<p style="font-size:0.9rem;color:#DCE7D4;margin:0 0 14px;">
					<?php echo $is_mr
						? 'नित्यारा क्रॉप सोल्युशन्स — व्हीएफपीसी लिमिटेड (विठ्ठूराया फार्मर प्रोड्युसर कंपनी लिमिटेड) द्वारे निर्मित व विपणन केलेली उच्च दर्जाची पीक पोषण व सेंद्रिय-जैविक खते.'
						: 'Manufactured & marketed by VFPC Limited (Vitthuraya Farmer Producer Company Limited), empowering farmers across Maharashtra & India with high-purity crop nutrition and microbial soil care.'; ?>
				</p>
				<a class="nittyara-btn nittyara-btn-gold" href="<?php echo esc_url( nittyara_brochure_url() ); ?>" target="_blank" rel="noopener" download>
					&#128196; <?php echo esc_html( nittyara_t( 'download_brochure' ) ); ?>
				</a>
			</div>

			<div>
				<h4><?php echo $is_mr ? 'महत्त्वाच्या लिंक' : 'Quick Links'; ?></h4>
				<ul class="nittyara-footer-links">
					<li><a href="<?php echo esc_url( nittyara_page_url( 'about' ) ); ?>"><?php echo $is_mr ? 'आमच्याबद्दल' : 'About Us'; ?></a></li>
					<li><a href="<?php echo esc_url( nittyara_catalog_url() ); ?>"><?php echo $is_mr ? 'उत्पादने कॅटलॉग' : 'Product Catalog'; ?></a></li>
					<li><a href="<?php echo esc_url( nittyara_page_url( 'crop-solutions' ) ); ?>"><?php echo $is_mr ? 'पीक सल्लागार' : 'Crop Solutions'; ?></a></li>
					<li><a href="<?php echo esc_url( nittyara_page_url( 'sustainability' ) ); ?>"><?php echo $is_mr ? 'शाश्वत शेती' : 'Sustainability'; ?></a></li>
					<li><a href="<?php echo esc_url( nittyara_page_url( 'certifications' ) ); ?>"><?php echo $is_mr ? 'प्रमाणपत्रे व गुणवत्ता' : 'Certificates & Quality'; ?></a></li>
					<li><a href="<?php echo esc_url( nittyara_page_url( 'knowledge-centre' ) ); ?>"><?php echo $is_mr ? 'ज्ञान केंद्र (ब्लॉग)' : 'Knowledge Centre'; ?></a></li>
					<li><a href="<?php echo esc_url( nittyara_page_url( 'gallery' ) ); ?>"><?php echo $is_mr ? 'गॅलरी' : 'Gallery'; ?></a></li>
					<li><a href="<?php echo esc_url( nittyara_page_url( 'contact' ) ); ?>"><?php echo $is_mr ? 'संपर्क / डीलर चौकशी' : 'Contact & Dealer Enquiry'; ?></a></li>
				</ul>
			</div>

			<div>
				<h4><?php echo $is_mr ? 'उत्पादन श्रेणी' : 'Product Categories'; ?></h4>
				<ul class="nittyara-footer-links">
					<?php
					$terms = get_terms(
						array(
							'taxonomy'   => 'al_product-cat',
							'hide_empty' => false,
							'number'     => 8,
						)
					);
					if ( ! is_wp_error( $terms ) && ! empty( $terms ) ) {
						foreach ( $terms as $term ) {
							echo '<li><a href="' . esc_url( get_term_link( $term ) ) . '">' . esc_html( $term->name ) . '</a></li>';
						}
					}
					?>
				</ul>
			</div>

			<div>
				<h4><?php echo $is_mr ? 'संपर्क माहिती (VFPC Limited)' : 'Contact VFPC Limited'; ?></h4>
				<p style="font-size:0.9rem;margin:0 0 8px;">
					<strong><?php echo esc_html( nittyara_t( 'office_address_label' ) ); ?>:</strong><br/>
					A-80, Shendra Five Star MIDC, Chhatrapati Sambhajinagar, Maharashtra<br/>
					Flat No. 302 Green Height, Kanchanwadi, Paithan Road, Chh. Sambhajinagar
				</p>
				<p style="font-size:0.9rem;margin:0 0 8px;">
					<strong><?php echo esc_html( nittyara_t( 'factory_address_label' ) ); ?>:</strong><br/>
					Gut No. 341, Watur, Dist. Jalna, Maharashtra
				</p>
				<p style="font-size:0.9rem;margin:0 0 8px;">
					<strong><?php echo esc_html( nittyara_t( 'customer_care' ) ); ?>:</strong> <a href="tel:02402481001"><?php echo esc_html( NITTYARA_CARE_PHONE ); ?></a><br/>
					<strong>WhatsApp:</strong> <a href="<?php echo esc_url( nittyara_whatsapp_url() ); ?>" target="_blank" rel="noopener"><?php echo esc_html( NITTYARA_WHATSAPP_DISPLAY ); ?></a><br/>
					<strong>Email:</strong> <a href="mailto:<?php echo esc_attr( NITTYARA_EMAIL ); ?>"><?php echo esc_html( NITTYARA_EMAIL ); ?></a>
				</p>
				<div style="display:flex;gap:10px;margin-top:10px;font-size:0.88rem;">
					<a href="<?php echo esc_url( nittyara_whatsapp_url() ); ?>" target="_blank" rel="noopener">WhatsApp</a> &bull;
					<a href="https://www.nittyaracrop.in/" target="_blank" rel="noopener">Website</a>
				</div>
			</div>
		</div>

		<div class="nittyara-footer-bottom">
			<div>
				&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> <strong>Nittyara Crop Solutions</strong> &mdash; <?php echo esc_html( nittyara_t( 'company_full' ) ); ?>.
			</div>
			<div>
				<a href="<?php echo esc_url( nittyara_page_url( 'privacy-policy' ) ); ?>"><?php echo $is_mr ? 'गोपनीयता धोरण' : 'Privacy Policy'; ?></a> &nbsp;|&nbsp;
				<a href="<?php echo esc_url( nittyara_page_url( 'terms-and-conditions' ) ); ?>"><?php echo $is_mr ? 'अटी व शर्ती' : 'Terms & Conditions'; ?></a>
			</div>
		</div>
	</div>
</footer>

<div class="nittyara-wa-float">
	<div id="nittyara-wa-menu" class="nittyara-wa-menu" role="menu">
		<strong style="display:block;margin-bottom:8px;color:#244F2F;">
			<?php echo $is_mr ? 'नित्यारा कृषी मदत केंद्र' : 'Nittyara WhatsApp Support'; ?>
		</strong>
		<?php if ( $wa_product_context ) : ?>
			<a href="<?php echo esc_url( nittyara_whatsapp_url( 'Hello Nittyara, I want to enquire about ' . $wa_product_context ) ); ?>" target="_blank" rel="noopener">
				&#127793; <?php echo $is_mr ? 'या उत्पादनाबद्दल चौकशी करा' : 'Enquire about this product'; ?>
			</a>
		<?php endif; ?>
		<a href="<?php echo esc_url( nittyara_whatsapp_url( $is_mr ? 'नमस्कार, मला नित्यारा क्रॉप सोल्युशन्सचे डीलर व्हायचे आहे.' : 'Hello Nittyara, I want to become an authorized dealer/distributor.' ) ); ?>" target="_blank" rel="noopener">
			&#129309; <?php echo $is_mr ? 'डीलर व्हा (Become a Dealer)' : 'Become a Dealer / Distributor'; ?>
		</a>
		<a href="<?php echo esc_url( nittyara_whatsapp_url( $is_mr ? 'नमस्कार, मला माझ्या पिकासाठी खतांचे मार्गदर्शन हवे आहे.' : 'Hello Nittyara, I need crop nutrition & product guidance.' ) ); ?>" target="_blank" rel="noopener">
			&#128172; <?php echo $is_mr ? 'सर्वसाधारण / पीक चौकशी' : 'General / Crop Nutrition Enquiry'; ?>
		</a>
		<a href="tel:02402481001">
			&#128222; <?php echo esc_html( nittyara_t( 'call_us' ) ); ?> (0240-2481001)
		</a>
	</div>
	<button type="button" id="nittyara-wa-trigger" class="nittyara-wa-trigger" aria-expanded="false" aria-controls="nittyara-wa-menu">
		<span>&#128172;</span>
		<span><?php echo esc_html( nittyara_t( 'wa_float_label' ) ); ?></span>
	</button>
</div>

<?php wp_footer(); ?>
</body>
</html>
