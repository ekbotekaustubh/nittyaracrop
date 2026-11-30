<?php
/**
 * Interactive shortcodes for Nittyara Crop Solutions.
 *
 * @package NittyaraSolutionsCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Farmer / Dealer Enquiry Form Shortcode.
 */
function nittyara_enquiry_form_shortcode( $atts ) {
	$atts = shortcode_atts(
		array(
			'product' => '',
			'type'    => 'Product Enquiry',
			'compact' => '0',
		),
		$atts,
		'nittyara_enquiry_form'
	);

	$is_mr = nittyara_is_mr();
	$uid   = 'nittyara-form-' . wp_rand( 100, 9999 );

	$enquiry_types = $is_mr
		? array(
			'Product Enquiry'              => 'उत्पादन चौकशी (Product Enquiry)',
			'Farmer Quote'                 => 'शेतकरी दरपत्रक (Farmer Quote)',
			'Dealer / Distributor Enquiry' => 'डीलर / वितरक चौकशी (Dealership)',
			'Bulk / FPO Purchase'          => 'बल्क / FPO खरेदी चौकशी',
			'Agronomy Technical Support'   => 'कृषी तज्ञ सल्ला / तांत्रिक मदत',
		)
		: array(
			'Product Enquiry'              => 'Product Enquiry',
			'Farmer Quote'                 => 'Farmer Quote',
			'Dealer / Distributor Enquiry' => 'Dealer / Distributor Enquiry',
			'Bulk / FPO Purchase'          => 'Bulk / FPO Purchase Enquiry',
			'Agronomy Technical Support'   => 'Agronomy Technical Support',
		);

	$crops = $is_mr
		? array( 'हळद (Turmeric)', 'आले (Ginger)', 'ऊस (Sugarcane)', 'डाळिंब (Pomegranate)', 'कापूस (Cotton)', 'सोयाबीन (Soybean)', 'केळी (Banana)', 'द्राक्षे (Grapes)', 'भाजीपाला (Vegetables)', 'इतर पिके (Other)' )
		: array( 'Turmeric', 'Ginger', 'Sugarcane', 'Pomegranate', 'Cotton', 'Soybean', 'Banana', 'Grapes', 'Vegetables', 'Cereals / Pulses / Other' );

	$states = array( 'Maharashtra', 'Madhya Pradesh', 'Karnataka', 'Gujarat', 'Telangana', 'Andhra Pradesh', 'Rajasthan', 'Uttar Pradesh', 'Other State' );

	ob_start();
	?>
	<form id="<?php echo esc_attr( $uid ); ?>" class="nittyara-enquiry-form <?php echo '1' === $atts['compact'] ? 'is-compact' : ''; ?>" method="post" novalidate>
		<input type="hidden" name="action" value="nittyara_submit_enquiry" />
		<input type="hidden" name="nittyara_nonce" value="<?php echo esc_attr( wp_create_nonce( 'nittyara_enquiry_nonce' ) ); ?>" />
		<input type="hidden" name="lang" value="<?php echo esc_attr( nittyara_lang() ); ?>" />
		<input type="hidden" name="form_rendered_at" value="<?php echo esc_attr( (string) time() ); ?>" />
		<div class="nittyara-hp-field" aria-hidden="true" style="position:absolute;left:-9999px;width:1px;height:1px;overflow:hidden;">
			<label>Company Website <input type="text" name="company_website" tabindex="-1" autocomplete="off" /></label>
		</div>

		<div class="nittyara-form-grid">
			<div class="nittyara-field">
				<label for="<?php echo esc_attr( $uid ); ?>-name"><?php echo $is_mr ? 'शेतकरी / डीलरचे पूर्ण नाव *' : 'Full Name (Farmer / Dealer) *'; ?></label>
				<input id="<?php echo esc_attr( $uid ); ?>-name" type="text" name="full_name" required placeholder="<?php echo $is_mr ? 'उदा. राजेश पाटील' : 'e.g. Rajesh Patil'; ?>" />
			</div>

			<div class="nittyara-field">
				<label for="<?php echo esc_attr( $uid ); ?>-mobile"><?php echo $is_mr ? 'मोबाईल / व्हॉट्सॲप नंबर *' : 'Mobile / WhatsApp Number *'; ?></label>
				<input id="<?php echo esc_attr( $uid ); ?>-mobile" type="tel" name="mobile" required pattern="[0-9+\-\s]{10,15}" placeholder="<?php echo $is_mr ? '१० अंकी मोबाईल नंबर' : '10-digit mobile number'; ?>" />
			</div>

			<div class="nittyara-field">
				<label for="<?php echo esc_attr( $uid ); ?>-village"><?php echo $is_mr ? 'गाव / तालुका / जिल्हा *' : 'Village / City / District *'; ?></label>
				<input id="<?php echo esc_attr( $uid ); ?>-village" type="text" name="village_district" required placeholder="<?php echo $is_mr ? 'उदा. परतूर, जि. जालना' : 'e.g. Shendra, Chh. Sambhajinagar'; ?>" />
			</div>

			<div class="nittyara-field">
				<label for="<?php echo esc_attr( $uid ); ?>-state"><?php echo $is_mr ? 'राज्य' : 'State'; ?></label>
				<select id="<?php echo esc_attr( $uid ); ?>-state" name="state">
					<?php foreach ( $states as $st ) : ?>
						<option value="<?php echo esc_attr( $st ); ?>" <?php selected( 'Maharashtra', $st ); ?>><?php echo esc_html( $st ); ?></option>
					<?php endforeach; ?>
				</select>
			</div>

			<div class="nittyara-field">
				<label for="<?php echo esc_attr( $uid ); ?>-type"><?php echo $is_mr ? 'चौकशीचा प्रकार' : 'Enquiry Type'; ?></label>
				<select id="<?php echo esc_attr( $uid ); ?>-type" name="enquiry_type">
					<?php foreach ( $enquiry_types as $val => $label ) : ?>
						<option value="<?php echo esc_attr( $val ); ?>" <?php selected( $atts['type'], $val ); ?>><?php echo esc_html( $label ); ?></option>
					<?php endforeach; ?>
				</select>
			</div>

			<div class="nittyara-field">
				<label for="<?php echo esc_attr( $uid ); ?>-crop"><?php echo $is_mr ? 'प्रमुख पीक' : 'Primary Crop'; ?></label>
				<select id="<?php echo esc_attr( $uid ); ?>-crop" name="crop">
					<option value=""><?php echo $is_mr ? '-- पीक निवडा --' : '-- Select Crop --'; ?></option>
					<?php foreach ( $crops as $c ) : ?>
						<option value="<?php echo esc_attr( $c ); ?>"><?php echo esc_html( $c ); ?></option>
					<?php endforeach; ?>
				</select>
			</div>

			<div class="nittyara-field nittyara-field-full">
				<label for="<?php echo esc_attr( $uid ); ?>-product"><?php echo $is_mr ? 'कोणत्या उत्पादनाची माहिती हवी आहे?' : 'Product Interest'; ?></label>
				<input id="<?php echo esc_attr( $uid ); ?>-product" type="text" name="product_interest" value="<?php echo esc_attr( $atts['product'] ); ?>" placeholder="<?php echo $is_mr ? 'उदा. Combo Kit-1, Nittyara Ecomix, WSF 00:60:20' : 'e.g. Combo Kit-1, Nittyara Ecomix, WSF 00:60:20'; ?>" />
			</div>

			<div class="nittyara-field nittyara-field-full">
				<label for="<?php echo esc_attr( $uid ); ?>-message"><?php echo $is_mr ? 'संदेश / एकर क्षेत्र / डीलरशिप माहिती' : 'Message / Acreage / Dealership Requirement'; ?></label>
				<textarea id="<?php echo esc_attr( $uid ); ?>-message" name="message" rows="3" placeholder="<?php echo $is_mr ? 'तुमच्या पिकाबद्दल किंवा आवश्यक प्रमाणाबद्दल लिहा...' : 'Share your crop stage, acreage, or dealership query...'; ?>"></textarea>
			</div>
		</div>

		<div class="nittyara-form-actions">
			<button type="submit" class="nittyara-btn nittyara-btn-primary">
				<?php echo $is_mr ? 'चौकशी पाठवा' : 'Submit Enquiry'; ?>
			</button>
			<a class="nittyara-btn nittyara-btn-whatsapp" target="_blank" rel="noopener"
			   href="<?php echo esc_url( nittyara_whatsapp_url( $atts['product'] ? 'Hello Nittyara Crop Solutions, I would like a Farmer/Dealer quote for ' . $atts['product'] : 'Hello Nittyara Crop Solutions, I have a product/dealership enquiry.' ) ); ?>">
				<?php echo esc_html( nittyara_t( 'enquire_whatsapp' ) ); ?>
			</a>
		</div>
		<div class="nittyara-form-feedback" role="status" aria-live="polite"></div>
	</form>
	<?php
	return ob_get_clean();
}
add_shortcode( 'nittyara_enquiry_form', 'nittyara_enquiry_form_shortcode' );

/**
 * Interactive Mulder's Chart & Soil pH Guide Shortcode (Brochure Page 5).
 */
function nittyara_mulder_chart_shortcode() {
	$is_mr = nittyara_is_mr();
	ob_start();
	?>
	<div class="nittyara-science-grid">
		<div class="nittyara-science-card">
			<div class="nittyara-science-head">
				<span class="nittyara-pill nittyara-pill-water"><?php echo $is_mr ? 'अन्नद्रव्य संतुलन विज्ञान' : 'Nutrient Interaction Guide'; ?></span>
				<h3><?php echo $is_mr ? 'इंटरॲक्टिव्ह मुल्डर तक्ता (Mulder’s Chart)' : 'Interactive Mulder’s Chart'; ?></h3>
				<p><?php echo $is_mr ? 'कोणत्याही अन्नद्रव्यावर क्लिक करा — ते इतर अन्नद्रव्यांना कसे पूरक (Synergism) किंवा बाधक (Antagonism) ठरते ते पहा.' : 'Click any nutrient below to inspect its antagonistic (blocks uptake) and synergistic (boosts uptake) relationships.'; ?></p>
			</div>
			<div class="nittyara-mulder-interactive" data-lang="<?php echo esc_attr( nittyara_lang() ); ?>">
				<div class="nittyara-nutrient-pills" role="tablist" aria-label="Nutrients">
					<?php
					$nutrients = array( 'N', 'P', 'K', 'Ca', 'Mg', 'Fe', 'Mn', 'Zn', 'Cu', 'B', 'Mo' );
					foreach ( $nutrients as $idx => $n ) :
						?>
						<button type="button" class="nittyara-nutrient-btn <?php echo 0 === $idx ? 'is-active' : ''; ?>" data-nutrient="<?php echo esc_attr( $n ); ?>"><?php echo esc_html( $n ); ?></button>
					<?php endforeach; ?>
				</div>
				<div class="nittyara-mulder-panel" id="nittyara-mulder-panel"></div>
			</div>
		</div>

		<div class="nittyara-science-card">
			<div class="nittyara-science-head">
				<span class="nittyara-pill nittyara-pill-leaf"><?php echo $is_mr ? 'माती व ठिबक संवर्धन' : 'Low pH • Low EC • 99.7% Pure'; ?></span>
				<h3><?php echo $is_mr ? 'जमिनीचा सामू (pH Scale) आणि अन्नद्रव्य उपलब्धता' : 'Soil pH Scale & Nutrient Uptake'; ?></h3>
				<p><?php echo $is_mr ? 'जमिनीचा सामू ५.५ ते ६.५ दरम्यान राहिल्यास अन्नद्रव्ये सर्वाधिक उपलब्ध होतात. नित्याराचे लो-pH डब्ल्यूएसएफ खते ठिबक नळ्या चोक होऊ न देता कार्यक्षमता वाढवतात.' : 'Most micronutrients lock up in alkaline soil (pH > 7.5). Nittyara’s European low-pH, low-EC water-soluble grades prevent emitter clogging and unlock root absorption.'; ?></p>
			</div>

			<div class="nittyara-ph-widget">
				<div class="nittyara-ph-bar" aria-hidden="true">
					<span style="background:#c62828">0–4</span>
					<span style="background:#ef6c00">5</span>
					<span style="background:#6f9148">6</span>
					<span style="background:#244f2f">7</span>
					<span style="background:#358ea9">8</span>
					<span style="background:#1e5f74">9–14</span>
				</div>
				<label for="nittyara-ph-slider" class="nittyara-ph-label">
					<?php echo $is_mr ? 'तुमच्या मातीचा / पाण्याचा pH तपासा:' : 'Slide to test your Soil / Water pH:'; ?>
					<strong id="nittyara-ph-value">6.5</strong>
				</label>
				<input id="nittyara-ph-slider" type="range" min="4.0" max="9.5" step="0.5" value="6.5" />
				<div id="nittyara-ph-advice" class="nittyara-ph-advice"></div>
			</div>
		</div>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'nittyara_mulder_chart', 'nittyara_mulder_chart_shortcode' );

/**
 * Water-Soluble, Customised, Specialised & Secondary Fertilizer Grades Tables (Brochure Page 4).
 */
function nittyara_wsf_tables_shortcode() {
	$is_mr = nittyara_is_mr();
	$groups = array(
		array(
			'title' => $is_mr ? 'वॉटर सोल्युबल खते (WSF Grades — ९९.७% शुद्धता)' : 'Water Soluble Fertilizers (European Tech • 99.7% Purity)',
			'color' => 'green',
			'items' => array(
				'Nittyara 00:60:20', 'Nittyara 17:44:00', 'Nittyara 12:61:00', 'Nittyara 00:52:34',
				'Nittyara 00:00:50', 'Nittyara 19:19:19', 'Nittyara 13:40:13', 'Nittyara 13:00:45',
				'Nittyara 00:48:47', 'Nittyara 00:42:47 (+2.8% Fe)', 'Nittyara 00:58:18',
			),
		),
		array(
			'title' => $is_mr ? 'कस्टमाइज्ड फर्टिलायझर ग्रेड्स (+TE / MgO / CaO)' : 'Customised Fertilizer Grades (+TE / MgO / CaO)',
			'color' => 'gold',
			'items' => array(
				'Nittyara 5:55:17 + TE', 'Nittyara 11:44:11:2 + TE', 'Nittyara 15:15:30:2 + TE', 'Nittyara 16:8:32:2 + TE',
				'Nittyara 0:9:46:15 + TE', 'Nittyara 6:45:6:5 + 5MgO + TE', 'Nittyara 10:40:8 + TE', 'Nittyara 4:12:38 + TE',
				'Nittyara 6:20:30 (+1.4MgO) + TE', 'Nittyara 15:5:30 (+2MgO) + TE', 'Nittyara 15:30:15 (+2MgO) + TE',
				'Nittyara 12:7:25 (+8CaO)(+2MgO) + TE', 'Nittyara 14:48:00 + Sulphur',
			),
		),
		array(
			'title' => $is_mr ? 'विशेष व दुय्यम अन्नद्रव्य ग्रेड्स' : 'Specialised & Secondary Fertilizer Grades',
			'color' => 'water',
			'items' => array(
				'Nittyara Urea - N.32%', 'Nittyara 09:40:09', 'Nittyara 00:28:28', 'Nittyara 6.5:6.5:31',
				'Nittyara 6.5:17:17', 'Nittyara 10:34:00', 'Nittyara Calcium Liquid 11%', 'Magnesium Sulphate (MgSO4)',
				'Calcium Nitrate (CaNO3)', 'Bentonite Sulphur (90% GR)', 'Sulphur Technical Powder (99%)',
				'Sulphur 80% DP / 80% WP / 90% WDG', 'Copper Sulphate (Powder & Crystal)', 'Gibberellic Acid (90% Powder) GA-3',
			),
		),
	);

	ob_start();
	echo '<div class="nittyara-wsf-tables">';
	foreach ( $groups as $g ) {
		echo '<div class="nittyara-wsf-card nittyara-wsf-' . esc_attr( $g['color'] ) . '">';
		echo '<h4>' . esc_html( $g['title'] ) . '</h4>';
		echo '<ul class="nittyara-grade-list">';
		foreach ( $g['items'] as $grade ) {
			$wa = nittyara_whatsapp_url( 'Hello Nittyara Crop Solutions, please share price & packing details for ' . $grade );
			echo '<li><span>' . esc_html( $grade ) . '</span><a href="' . esc_url( $wa ) . '" target="_blank" rel="noopener">' . ( $is_mr ? 'दर विचारा' : 'Enquire' ) . '</a></li>';
		}
		echo '</ul></div>';
	}
	echo '</div>';
	return ob_get_clean();
}
add_shortcode( 'nittyara_wsf_tables', 'nittyara_wsf_tables_shortcode' );

/**
 * Beneficial Bacteria (11) & Biopesticides (6) Reference Table (Brochure Page 11).
 */
function nittyara_bacteria_table_shortcode() {
	$is_mr = nittyara_is_mr();
	$bacteria = array(
		array( 'Pseudomonas Bacteria', 'सुडोमोनस बॅक्टेरीया' ),
		array( 'Azotobacter Bacteria', 'ॲझोटोबॅक्टर बॅक्टेरीया' ),
		array( 'Azospirillum Bacteria', 'ॲझोस्पॅरिलियम बॅक्टेरीया' ),
		array( 'Rhizobium Bacteria', 'रायझोबियम बॅक्टेरीया' ),
		array( 'PSB (Phosphate Solubilizing Bacteria)', 'पिएसबी बॅक्टेरीया' ),
		array( 'KSB (Potash Solubilizing Bacteria)', 'केएसबी बॅक्टेरीया' ),
		array( 'Sulphur Bacteria', 'सल्फर बॅक्टेरीया' ),
		array( 'Zinc Bacteria', 'झिंक बॅक्टेरीया' ),
		array( 'Ferrous Bacteria', 'फेरस बॅक्टेरीया' ),
		array( 'Silicon Bacteria', 'सिलिकॉन बॅक्टेरीया' ),
		array( 'Phosphorus Bacteria', 'फॉस्फरस बॅक्टेरीया' ),
	);

	$biopesticides = array(
		array( 'Beauveria bassiana', 'बिव्हेरीया बेसियाना' ),
		array( 'Verticillium lecanii', 'व्हर्टिसिलीयम लेकानी' ),
		array( 'Metarhizium anisopliae', 'मेटाराईझियम अनेस्लोपी' ),
		array( 'Trichoderma viride / harzianum', 'ट्रायकोडर्मा व्हिरीडी हरजेनियम' ),
		array( 'BD 500 (Biodynamic Culture 500)', 'बिडी ५०० बायोडायनामिक कल्चर कम्पोस्टीक कल्चर' ),
		array( 'Paecilomyces lilacinus', 'पॅसिलोमायसिस लिलासिनस' ),
	);

	ob_start();
	?>
	<div class="nittyara-bio-ref-grid">
		<div class="nittyara-bio-ref-card">
			<h4><?php echo $is_mr ? '११ उपयुक्त जिवाणू यादी (Nittyara Bacteria List)' : '11 Beneficial Bacteria (Nittyara Bacteria List)'; ?></h4>
			<ol class="nittyara-bio-list">
				<?php foreach ( $bacteria as $b ) : ?>
					<li>
						<strong><?php echo esc_html( $is_mr ? $b[1] : $b[0] ); ?></strong>
						<span><?php echo esc_html( $is_mr ? $b[0] : $b[1] ); ?></span>
					</li>
				<?php endforeach; ?>
			</ol>
		</div>
		<div class="nittyara-bio-ref-card">
			<h4><?php echo $is_mr ? '६ जैविक बुरशीनाशके / कीटकनाशके (Biopesticides)' : '6 Biopesticides & Biodynamic Cultures'; ?></h4>
			<ol class="nittyara-bio-list">
				<?php foreach ( $biopesticides as $bp ) : ?>
					<li>
						<strong><?php echo esc_html( $is_mr ? $bp[1] : $bp[0] ); ?></strong>
						<span><?php echo esc_html( $is_mr ? $bp[0] : $bp[1] ); ?></span>
					</li>
				<?php endforeach; ?>
			</ol>
			<div style="margin-top:1rem;">
				<a class="nittyara-btn nittyara-btn-whatsapp" target="_blank" rel="noopener"
				   href="<?php echo esc_url( nittyara_whatsapp_url( 'Hello Nittyara Crop Solutions, I would like bulk/dealer pricing for Beneficial Bacteria & Biopesticides.' ) ); ?>">
					<?php echo $is_mr ? 'जिवाणू / जैविक खते चौकशी करा' : 'Enquire for Bio-Cultures & Biopesticides'; ?>
				</a>
			</div>
		</div>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'nittyara_bacteria_table', 'nittyara_bacteria_table_shortcode' );
