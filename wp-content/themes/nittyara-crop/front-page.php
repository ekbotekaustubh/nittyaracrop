<?php
/**
 * Bilingual Homepage Template (English & Marathi via Polylang).
 *
 * @package NittyaraCrop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
$is_mr = nittyara_is_mr();

$slides = array(
	array(
		'eyebrow' => $is_mr ? 'व्हीएफपीसी लिमिटेड (VFPC Limited)' : 'VFPC Limited • Maharashtra & India',
		'title'   => $is_mr ? 'पीक संवर्धन, शेतकरी सक्षमीकरण, मातीचे पुनरुज्जीवन' : 'Nurturing Crop, Empowering Farmer, Revitalizing Soil',
		'desc'    => $is_mr
			? 'निरोगी पिके, मजबूत शेतकरी आणि सुपीक मातीसाठी ९९.७% शुद्ध पाण्यात विरघळणारी खते व ५x१०^८ CFU/ml जिवंत जिवाणू संवर्धके.'
			: 'High-purity European water-soluble fertilizers, live 5x10^8 CFU/ml bio-consortia, bio-stimulants & micronutrients for sustainable yields.',
		'img'     => nittyara_media_url( 'nittyara-field-sunrise.webp' ),
		'cta1'    => array( 'label' => nittyara_t( 'explore_products' ), 'url' => nittyara_catalog_url(), 'cls' => 'nittyara-btn-gold' ),
		'cta2'    => array( 'label' => nittyara_t( 'contact_us' ), 'url' => nittyara_page_url( 'contact' ), 'cls' => 'nittyara-btn-outline' ),
	),
	array(
		'eyebrow' => $is_mr ? 'स्पेशल कॉम्बो किट (MRP ₹२,९५० पासून)' : 'Special Combo Kits • Root & Yield Boosters',
		'title'   => $is_mr ? 'स्पेशल कॉम्बो किट — मजबूत मुळे, सुपीक जमीन, भरघोस उत्पादन' : 'Special Combo Kits for Root Power & Higher Yield',
		'desc'    => $is_mr
			? 'कॉम्बो किट-१ (NPK Consortia 2.5 Ltr + Mycorrhiza VAM 1 Kg — MRP ₹२,९५०) व कॉम्बो किट-२ (Ecomix + Bio-70).'
			: 'Combo Kit-1 (NPK Consortia 2.5 Ltr + Mycorrhiza VAM 1 Kg — MRP ₹2,950) & Combo Kit-2 (Ecomix 2.5 Ltr + Bio-70 Organic Carbon 1 Kg).',
		'img'     => nittyara_media_url( 'nittyara-special-combo-kits-banner.webp' ),
		'cta1'    => array( 'label' => nittyara_t( 'explore_products' ), 'url' => nittyara_catalog_url( array( 'n_cat' => 'combo-kits' ) ), 'cls' => 'nittyara-btn-gold' ),
		'cta2'    => array( 'label' => nittyara_t( 'enquire_whatsapp' ), 'url' => nittyara_whatsapp_url( 'Hello Nittyara, I want details on Special Combo Kits.' ), 'cls' => 'nittyara-btn-whatsapp' ),
	),
	array(
		'eyebrow' => $is_mr ? 'युरोपियन तंत्रज्ञान • ठिबकसाठी सुरक्षित' : 'European Technology • Low pH • Low EC',
		'title'   => $is_mr ? 'संपूर्ण पीक पोषण उपाय (Complete Crop Nutrition)' : 'Complete Crop Nutrition Solutions',
		'desc'    => $is_mr
			? 'हळद, आले, ऊस, डाळिंब, कापूस, सोयाबीन व भाजीपाल्यासाठी कस्टमाइज्ड आणि मानक वॉटर सोल्युबल खत ग्रेड्स.'
			: 'Chloride & sodium-free 99.7% pure WSF grades, chelated micronutrients, and stage-wise nutrition tailored for Indian soils.',
		'img'     => nittyara_media_url( 'nittyara-combo-kit-1-real-photo.webp' ),
		'cta1'    => array( 'label' => $is_mr ? 'आमची उत्पादने पहा' : 'Explore Our Products', 'url' => nittyara_catalog_url(), 'cls' => 'nittyara-btn-gold' ),
		'cta2'    => array( 'label' => nittyara_t( 'download_brochure' ), 'url' => nittyara_brochure_url(), 'cls' => 'nittyara-btn-outline' ),
	),
	array(
		'eyebrow' => $is_mr ? 'मातीची सेंद्रिय सुपीकता' : 'Soil Microbial Revival & Carbon',
		'title'   => $is_mr ? 'निरोगी माती. निरोगी पिके. शाश्वत भविष्य.' : 'Healthy Soil. Healthy Crops. Sustainable Future.',
		'desc'    => $is_mr
			? 'मातीतील सेंद्रिय कर्ब व उपयुक्त सूक्ष्मजीवांची संख्या वाढवण्यासाठी Bio-70, Ecomix, Mycobooster आणि परिपूर्ण सेंद्रिय खत.'
			: 'Restore living soil biodiversity and organic carbon with Bio-70 PGPR, Nittyara Ecomix, Mycobooster VAM, and Humax-G.',
		'img'     => nittyara_media_url( 'nittyara-combo-kit-2-bio70-ecomix-photo.webp' ),
		'cta1'    => array( 'label' => $is_mr ? 'शाश्वत शेती पहा' : 'Discover Our Solutions', 'url' => nittyara_page_url( 'sustainability' ), 'cls' => 'nittyara-btn-gold' ),
		'cta2'    => array( 'label' => nittyara_t( 'explore_products' ), 'url' => nittyara_catalog_url(), 'cls' => 'nittyara-btn-outline' ),
	),
	array(
		'eyebrow' => $is_mr ? 'शेतकरी व डीलर भागीदारी' : 'Distributor & FPO Network',
		'title'   => $is_mr ? 'शेतकऱ्यांसोबत प्रगतीची वाटचाल' : 'Growing Together with Farmers',
		'desc'    => $is_mr
			? 'महाराष्ट्र आणि भारतभरातील कृषी सेवा केंद्रे, डीलर्स, वितरक आणि FPO साठी थेट उत्पादकांकडून विश्वासार्ह पुरवठा.'
			: 'Partner with VFPC Limited as an authorized Nittyara Crop Solutions dealer, distributor, or FPO institutional buyer.',
		'img'     => nittyara_media_url( 'nittyara-ecomix-liquid-biofertilizer.webp' ),
		'cta1'    => array( 'label' => nittyara_t( 'become_dealer' ), 'url' => nittyara_page_url( 'contact' ), 'cls' => 'nittyara-btn-gold' ),
		'cta2'    => array( 'label' => nittyara_t( 'enquire_whatsapp' ), 'url' => nittyara_whatsapp_url( 'Hello Nittyara, I want to become a dealer.' ), 'cls' => 'nittyara-btn-whatsapp' ),
	),
);
?>

<!-- 1. Hero Slider -->
<section class="nittyara-hero-section" aria-label="Featured Highlights">
	<div class="nittyara-slider-track">
		<?php foreach ( $slides as $idx => $s ) : ?>
			<div class="nittyara-slide">
				<div class="nittyara-container nittyara-slide-grid">
					<div>
						<span class="nittyara-slide-eyebrow"><?php echo esc_html( $s['eyebrow'] ); ?></span>
						<?php if ( 0 === $idx ) : ?>
							<h1><?php echo esc_html( $s['title'] ); ?></h1>
						<?php else : ?>
							<h2><?php echo esc_html( $s['title'] ); ?></h2>
						<?php endif; ?>
						<p><?php echo esc_html( $s['desc'] ); ?></p>
						<div class="nittyara-slide-actions">
							<a class="nittyara-btn <?php echo esc_attr( $s['cta1']['cls'] ); ?>" href="<?php echo esc_url( $s['cta1']['url'] ); ?>">
								<?php echo esc_html( $s['cta1']['label'] ); ?>
							</a>
							<a class="nittyara-btn <?php echo esc_attr( $s['cta2']['cls'] ); ?>" style="border-color:#F0D798;color:#FFFFFF;" href="<?php echo esc_url( $s['cta2']['url'] ); ?>">
								<?php echo esc_html( $s['cta2']['label'] ); ?>
							</a>
						</div>
					</div>
					<div class="nittyara-slide-media">
						<img src="<?php echo esc_url( $s['img'] ); ?>" alt="<?php echo esc_attr( $s['title'] ); ?>" <?php echo 0 === $idx ? '' : 'loading="lazy"'; ?> />
					</div>
				</div>
			</div>
		<?php endforeach; ?>
	</div>
	<button type="button" class="nittyara-slider-arrow nittyara-slider-prev" aria-label="Previous Slide">&lsaquo;</button>
	<button type="button" class="nittyara-slider-arrow nittyara-slider-next" aria-label="Next Slide">&rsaquo;</button>
	<div class="nittyara-slider-dots">
		<?php foreach ( $slides as $idx => $s ) : ?>
			<button type="button" class="nittyara-slider-dot <?php echo 0 === $idx ? 'is-active' : ''; ?>" aria-label="<?php echo esc_attr( 'Slide ' . ( $idx + 1 ) ); ?>"></button>
		<?php endforeach; ?>
	</div>
</section>

<!-- 2. Welcome & 3 Brand Pillars -->
<section class="nittyara-section">
	<div class="nittyara-container">
		<div class="nittyara-section-head">
			<span class="nittyara-eyebrow"><?php echo esc_html( nittyara_t( 'motto' ) ); ?></span>
			<h2><?php echo $is_mr ? 'नित्यारा क्रॉप सोल्युशन्समध्ये स्वागत आहे' : 'Welcome to Nittyara Crop Solutions'; ?></h2>
			<p>
				<?php echo $is_mr
					? 'व्हीएफपीसी लिमिटेड (विठ्ठूराया फार्मर प्रोड्युसर कंपनी लिमिटेड) तर्फे भारतीय शेतकऱ्यांसाठी आधुनिक पाण्यात विरघळणारी खते, जिवाणू संवर्धके, सूक्ष्म अन्नद्रव्ये आणि सेंद्रिय निविष्ठांची निर्मिती व पुरवठा केला जातो.'
					: 'Manufactured and marketed by VFPC Limited (Vitthuraya Farmer Producer Company Limited), Nittyara delivers science-backed crop nutrition, live bio-fertilizers, and soil health solutions built for Indian farmers.'; ?>
			</p>
		</div>

		<div class="nittyara-pillars-grid">
			<div class="nittyara-pillar-card">
				<div class="nittyara-pillar-icon">&#127793;</div>
				<h3><?php echo $is_mr ? 'पीक संवर्धन (Crop Development)' : 'Crop Development'; ?></h3>
				<p><?php echo $is_mr ? 'पिकाच्या प्रत्येक अवस्थेसाठी संतुलित अन्नद्रव्य पुरवठा — जोमदार मुळे, अधिक फुले, उत्कृष्ट फळधारणा आणि दर्जेदार उत्पादन.' : 'Stage-specific macro, secondary, and chelated micronutrient nutrition for vigorous vegetative growth, flowering, and superior market quality.'; ?></p>
			</div>
			<div class="nittyara-pillar-card pillar-gold">
				<div class="nittyara-pillar-icon" style="background:#F0D798;color:#462C1E;">&#129309;</div>
				<h3><?php echo $is_mr ? 'शेतकरी सक्षमीकरण (Farmer Empowerment)' : 'Farmer Empowerment'; ?></h3>
				<p><?php echo $is_mr ? 'शेतकऱ्यांच्या कंपनीकडून थेट परवडणारे दर, तांत्रिक कृषी मार्गदर्शन आणि मराठीतून सोपी वापर माहिती.' : 'Transparent pricing, reliable agronomy advisory, and farmer-first support across Maharashtra and India through VFPC Limited.'; ?></p>
			</div>
			<div class="nittyara-pillar-card pillar-soil">
				<div class="nittyara-pillar-icon" style="background:#EFE6DD;color:#462C1E;">&#127757;</div>
				<h3><?php echo $is_mr ? 'मातीचे पुनरुज्जीवन (Soil Revitalization)' : 'Soil Revitalization'; ?></h3>
				<p><?php echo $is_mr ? '५x१०^८ CFU/ml जिवंत जिवाणू, मायकोरायझा आणि सेंद्रिय कर्ब यांच्या मदतीने जमिनीचे आरोग्य व सुपीकता दीर्घकाळ टिकवणे.' : 'Reviving living soil biology with 5x10^8 CFU/ml consortia, VAM mycorrhiza, humic/fulvic carbon, and low-EC drip-safe formulations.'; ?></p>
			</div>
		</div>
	</div>
</section>

<!-- 3. Product Categories Grid -->
<section class="nittyara-section nittyara-section-alt">
	<div class="nittyara-container">
		<div class="nittyara-section-head">
			<span class="nittyara-eyebrow"><?php echo $is_mr ? 'संपूर्ण उत्पादन श्रेणी' : 'Browse By Category'; ?></span>
			<h2><?php echo $is_mr ? 'आमच्या उत्पादन श्रेणी' : 'Our Product Categories'; ?></h2>
		</div>

		<div class="nittyara-cat-grid">
			<?php
			$cat_cards = array(
				array(
					'slug'  => 'combo-kits',
					'title' => $is_mr ? 'स्पेशल कॉम्बो किट' : 'Combo Kits',
					'desc'  => $is_mr ? 'किट-१, किट-२, २६ किलो व गोल्ड किट ५२' : 'Combo Kit-1, Kit-2, 26 Kg & Special Gold Kit 52',
					'img'   => 'nittyara-combo-kit-1-real-photo.webp',
				),
				array(
					'slug'  => 'bio-fertilizers-consortia',
					'title' => $is_mr ? 'जिवाणू खते व कन्सोर्शिया' : 'Bio-Fertilizers & Consortia',
					'desc'  => $is_mr ? 'इकोमिक्स, मायकोबूस्टर, VAM, NPK कन्सोर्शिया, Bio-70' : 'Ecomix, Mycobooster VAM, NPK Consortia, Bio-70',
					'img'   => 'nittyara-ecomix-liquid-biofertilizer.webp',
				),
				array(
					'slug'  => 'bio-stimulants-herbal-defense',
					'title' => $is_mr ? 'बायो-स्टिम्युलंट व हर्बल संरक्षण' : 'Bio-Stimulants & Herbal Defense',
					'desc'  => $is_mr ? 'सुपर ऑल राऊंडर, ग्रीन अमिनो, अमी पॉवर, पॉवर झाईम, फॉर्च्युनर, RRR' : 'Super All Rounder, Green Amino, Ami Power, Fortuner, RRR',
					'img'   => 'nittyara-super-all-rounder.webp',
				),
				array(
					'slug'  => 'micronutrients-organic-manures',
					'title' => $is_mr ? 'सूक्ष्म अन्नद्रव्ये व सेंद्रिय खते' : 'Micronutrients & Organic Manures',
					'desc'  => $is_mr ? 'न्यूट्रीफीट DF, झिंकेल EDTA, बोरोफिट, हुमॅक्स-जी, परिपूर्ण, पोटॅश' : 'Nutrifit DF, Zinchel EDTA, Borofit, Humax-G, Paripurna',
					'img'   => 'nittyara-nutrifit-df.webp',
				),
				array(
					'slug'  => 'water-soluble-fertilizers',
					'title' => $is_mr ? 'वॉटर सोल्युबल व कस्टमाइज्ड खते' : 'Water-Soluble & Customised Grades',
					'desc'  => $is_mr ? '९९.७% शुद्ध युरोपियन WSF आणि +TE/+MgO/+CaO ग्रेड्स' : '99.7% pure European WSF & Customised +TE/+MgO grades',
					'img'   => 'nittyara-wsf-00-60-20-sulphur.webp',
				),
				array(
					'slug'  => 'beneficial-bacteria-biopesticides',
					'title' => $is_mr ? 'उपयुक्त जिवाणू व जैविक बुरशीनाशके' : 'Beneficial Bacteria & Biopesticides',
					'desc'  => $is_mr ? '११ उपयुक्त जिवाणू व ६ जैविक बुरशीनाशके (ट्रायकोडर्मा, बिव्हेरीया इ.)' : '11 Beneficial Bacteria & 6 Biopesticide Cultures',
					'img'   => 'nittyara-mycorrhiza-vam-1kg.webp',
				),
			);
			foreach ( $cat_cards as $cc ) :
				$cat_url = nittyara_catalog_url( array( 'n_cat' => $cc['slug'] ) );
				?>
				<a class="nittyara-cat-card" href="<?php echo esc_url( $cat_url ); ?>">
					<img class="nittyara-cat-thumb" src="<?php echo esc_url( nittyara_media_url( $cc['img'] ) ); ?>" alt="<?php echo esc_attr( $cc['title'] ); ?>" loading="lazy" />
					<div>
						<h3 style="font-size:1.08rem;margin-bottom:4px;"><?php echo esc_html( $cc['title'] ); ?></h3>
						<p style="font-size:0.86rem;color:#526155;margin:0;"><?php echo esc_html( $cc['desc'] ); ?></p>
					</div>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- 4. Featured Products from eCommerce Product Catalog -->
<section class="nittyara-section">
	<div class="nittyara-container">
		<div class="nittyara-section-head">
			<span class="nittyara-eyebrow"><?php echo $is_mr ? 'शेतकऱ्यांची पसंती' : 'Catalog Highlights'; ?></span>
			<h2><?php echo $is_mr ? 'प्रमुख नित्यारा उत्पादने' : 'Featured Crop Nutrition Products'; ?></h2>
		</div>

		<div class="nittyara-product-grid">
			<?php
			$feat_q = new WP_Query(
				array(
					'post_type'      => 'al_product',
					'posts_per_page' => 6,
					'lang'           => nittyara_lang(),
					'meta_key'       => '_nittyara_featured',
					'meta_value'     => '1',
					'orderby'        => 'menu_order',
					'order'          => 'ASC',
				)
			);
			if ( ! $feat_q->have_posts() ) {
				$feat_q = new WP_Query(
					array(
						'post_type'      => 'al_product',
						'posts_per_page' => 6,
						'lang'           => nittyara_lang(),
					)
				);
			}
			while ( $feat_q->have_posts() ) {
				$feat_q->the_post();
				nittyara_render_product_card( get_the_ID() );
			}
			wp_reset_postdata();
			?>
		</div>

		<div style="text-align:center;margin-top:30px;">
			<a class="nittyara-btn nittyara-btn-primary" href="<?php echo esc_url( nittyara_catalog_url() ); ?>">
				<?php echo $is_mr ? 'सर्व उत्पादने पहा (कॅटलॉग)' : 'View All Products in Catalog'; ?> &rarr;
			</a>
		</div>
	</div>
</section>

<!-- 5. Why Farmers Trust Nittyara + Interactive Mulder's Chart & pH Scale -->
<section class="nittyara-section nittyara-section-mint">
	<div class="nittyara-container">
		<div class="nittyara-section-head">
			<span class="nittyara-eyebrow"><?php echo $is_mr ? 'गुणवत्ता व कृषी विज्ञान' : 'Science & Quality Assurance'; ?></span>
			<h2><?php echo $is_mr ? 'शेतकरी नित्यारावर विश्वास का ठेवतात?' : 'Why Farmers Trust Nittyara'; ?></h2>
		</div>

		<div class="nittyara-trust-grid">
			<div class="nittyara-trust-box">
				<h4>99.7% <?php echo $is_mr ? 'शुद्ध युरोपियन WSF' : 'European Purity WSF'; ?></h4>
				<p style="font-size:0.9rem;margin:0;color:#526155;"><?php echo $is_mr ? 'क्लोराईड व सोडियम मुक्त, ठिबक सिंचनासाठी १००% विरघळणारे.' : 'Chloride & sodium-free crystalline WSF controlled under European standards.'; ?></p>
			</div>
			<div class="nittyara-trust-box">
				<h4>5&times;10&#8312; CFU/ml</h4>
				<p style="font-size:0.9rem;margin:0;color:#526155;"><?php echo $is_mr ? 'इकोमिक्स व NPK कन्सोर्शिया मध्ये उच्च क्षमतेचे जिवंत जिवाणू.' : 'High viable microbial count in Nittyara Ecomix & NPK Consortia.'; ?></p>
			</div>
			<div class="nittyara-trust-box">
				<h4><?php echo $is_mr ? 'लो-pH व लो-EC फॉर्म्युला' : 'Low-pH / Drip-Safe'; ?></h4>
				<p style="font-size:0.9rem;margin:0;color:#526155;"><?php echo $is_mr ? 'क्षारयुक्त जमिनीत अन्नद्रव्ये मोकळी करून ठिबक नळ्या चोक होणे टाळते.' : 'Acidifying action prevents emitter clogging and unlocks soil phosphorus.'; ?></p>
			</div>
			<div class="nittyara-trust-box">
				<h4><?php echo $is_mr ? 'नोंदणीकृत परवाने' : 'Verified Licenses'; ?></h4>
				<p style="font-size:0.9rem;margin:0;color:#526155;">MRC LCFWD2024020020 &bull; DRC LCFWD2024040120 &bull; BT LCBWD0720250051</p>
			</div>
		</div>

		<?php echo do_shortcode( '[nittyara_mulder_chart]' ); ?>
	</div>
</section>

<!-- 6. Crop Solutions -->
<section class="nittyara-section">
	<div class="nittyara-container">
		<div class="nittyara-section-head">
			<span class="nittyara-eyebrow"><?php echo $is_mr ? 'पीकनिहाय पोषण मार्गदर्शन' : 'Maharashtra & India Focus Crops'; ?></span>
			<h2><?php echo $is_mr ? 'प्रमुख पिकांसाठी नित्यारा उपाय' : 'Crop-Specific Nutrition Solutions'; ?></h2>
		</div>

		<div class="nittyara-crops-grid">
			<?php
			$crop_cards = array(
				array( 'slug' => 'turmeric', 'en' => 'Turmeric', 'mr' => 'हळद (Turmeric)', 'img' => 'nittyara-special-combo-kits-banner.webp', 'note_en' => 'Rhizome size, curcumin & rot defense with Combo Kit-1 & Ecomix.', 'note_mr' => 'गड्ड्यांचा आकार, करक्युमिन व कंदकुज नियंत्रणासाठी Combo Kit-1 व Ecomix.' ),
				array( 'slug' => 'ginger', 'en' => 'Ginger', 'mr' => 'आले (Ginger)', 'img' => 'nittyara-ecomix-liquid-biofertilizer.webp', 'note_en' => 'Vigorous tillering & soil-borne disease protection.', 'note_mr' => 'जोमदार फुटवे आणि जमिनीतून येणाऱ्या रोगांपासून संरक्षण.' ),
				array( 'slug' => 'sugarcane', 'en' => 'Sugarcane', 'mr' => 'ऊस (Sugarcane)', 'img' => 'nittyara-crop-sugarcane.webp', 'note_en' => 'Root mass, internode girth & Brix sugar recovery.', 'note_mr' => 'मुळांची वाढ, कांडीची जाडी आणि साखर उतारा वाढीसाठी.' ),
				array( 'slug' => 'pomegranate', 'en' => 'Pomegranate', 'mr' => 'डाळिंब (Pomegranate)', 'img' => 'nittyara-nutrifit-df.webp', 'note_en' => 'Flowering, fruit setting, colour & immunity.', 'note_mr' => 'भरपूर फुलोरा, फळ सेटिंग, रंग व रोगप्रतिकारशक्ती.' ),
				array( 'slug' => 'cotton', 'en' => 'Cotton', 'mr' => 'कापूस (Cotton)', 'img' => 'nittyara-crop-cotton-bloom.webp', 'note_en' => 'Boll retention, pest resilience (RRR) & leaf health.', 'note_mr' => 'पात्या व बोंडगळ थांबवून कापसाचे उत्पादन वाढवण्यासाठी.' ),
				array( 'slug' => 'soybean', 'en' => 'Soybean', 'mr' => 'सोयाबीन (Soybean)', 'img' => 'nittyara-crop-cotton-young.webp', 'note_en' => 'Rhizobium nodulation, pod filling & 00:52:34 support.', 'note_mr' => 'मुळांवर अधिक गाठी, शेंगा भरणे व हिरवेपणा टिकवण्यासाठी.' ),
				array( 'slug' => 'banana', 'en' => 'Banana', 'mr' => 'केळी (Banana)', 'img' => 'nittyara-crop-banana.webp', 'note_en' => 'Bunch weight, potash grades (00:00:50) & VAM.', 'note_mr' => 'घडाचे वजन, चमक आणि पालाश व्यवस्थापनासाठी.' ),
				array( 'slug' => 'grapes', 'en' => 'Grapes', 'mr' => 'द्राक्षे (Grapes)', 'img' => 'nittyara-wsf-00-42-47-fe.webp', 'note_en' => 'Berry size, GA-3 90%, Borofit & Calcium Liquid 11%.', 'note_mr' => 'मणी आकार, कॅल्शियम व बोरॉन संतुलन.' ),
				array( 'slug' => 'vegetables', 'en' => 'Vegetables', 'mr' => 'भाजीपाला (Vegetables)', 'img' => 'nittyara-crop-tomato.webp', 'note_en' => 'Tomato, chilli, brinjal, onion nutrition & protection.', 'note_mr' => 'टोमॅटो, मिरची, वांगी व कांद्यासाठी संपूर्ण पोषण.' ),
			);
			foreach ( $crop_cards as $cr ) :
				$crop_link = nittyara_catalog_url( array( 'n_crop' => $cr['slug'] ) );
				?>
				<div class="nittyara-crop-card">
					<img src="<?php echo esc_url( nittyara_media_url( $cr['img'] ) ); ?>" alt="<?php echo esc_attr( $is_mr ? $cr['mr'] : $cr['en'] ); ?>" loading="lazy" />
					<div class="nittyara-crop-card-body">
						<div>
							<h3 style="margin-bottom:6px;"><?php echo esc_html( $is_mr ? $cr['mr'] : $cr['en'] ); ?></h3>
							<p style="font-size:0.9rem;color:#526155;margin:0 0 12px;"><?php echo esc_html( $is_mr ? $cr['note_mr'] : $cr['note_en'] ); ?></p>
						</div>
						<a class="nittyara-btn nittyara-btn-outline" href="<?php echo esc_url( $crop_link ); ?>">
							<?php echo $is_mr ? 'शिफारस उत्पादने पहा' : 'View Crop Products'; ?>
						</a>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- 7. Farmer & Dealer Enquiry CTA + Field Gallery Preview -->
<section class="nittyara-section nittyara-section-alt">
	<div class="nittyara-container">
		<div class="nittyara-science-grid">
			<div>
				<span class="nittyara-pill nittyara-pill-gold"><?php echo $is_mr ? 'डीलर व शेतकरी चौकशी' : 'Farmer & Dealer Desk'; ?></span>
				<h2 style="margin-top:12px;"><?php echo $is_mr ? 'थेट शेतकरी दरपत्रक किंवा डीलरशिपसाठी संपर्क करा' : 'Request Farmer / Dealer Quote'; ?></h2>
				<p><?php echo $is_mr ? 'तुमच्या गाव-तालुक्यासाठी अधिकृत डीलरशिप, FPO खरेदी किंवा पिकाच्या तांत्रिक मार्गदर्शनासाठी फॉर्म भरा.' : 'Looking for bulk FPO pricing, regional distributorship, or crop-specific advice from our agronomists? Submit your enquiry below.'; ?></p>
				<div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-top:20px;">
					<img src="<?php echo esc_url( nittyara_media_url( 'nittyara-crop-onion.webp' ) ); ?>" alt="Onion Crop Result" style="border-radius:12px;height:150px;width:100%;object-fit:cover;" loading="lazy" />
					<img src="<?php echo esc_url( nittyara_media_url( 'nittyara-crop-brinjal.webp' ) ); ?>" alt="Brinjal Crop Result" style="border-radius:12px;height:150px;width:100%;object-fit:cover;" loading="lazy" />
				</div>
				<div style="margin-top:16px;">
					<a class="nittyara-btn nittyara-btn-outline" href="<?php echo esc_url( nittyara_page_url( 'gallery' ) ); ?>">
						<?php echo $is_mr ? 'फिल्ड गॅलरी व व्हिडिओ पहा' : 'Open Full Gallery & Videos'; ?>
					</a>
				</div>
			</div>

			<div>
				<?php echo do_shortcode( '[nittyara_enquiry_form compact="1"]' ); ?>
			</div>
		</div>
	</div>
</section>

<!-- 8. Editable Farmer Testimonials + Latest Knowledge Centre Articles -->
<section class="nittyara-section">
	<div class="nittyara-container">
		<?php
		$testi_q = new WP_Query(
			array(
				'post_type'      => 'nittyara_testimonial',
				'posts_per_page' => 3,
				'post_status'    => 'publish',
			)
		);
		?>
		<div style="margin-bottom:46px;">
			<div class="nittyara-section-head">
				<span class="nittyara-eyebrow"><?php echo $is_mr ? 'शेतकरी अनुभव' : 'Genuine Farmer Feedback'; ?></span>
				<h2><?php echo $is_mr ? 'शेतकऱ्यांचे अभिप्राय (Testimonials)' : 'Farmer Testimonials'; ?></h2>
			</div>
			<?php if ( $testi_q->have_posts() ) : ?>
				<div class="nittyara-pillars-grid">
					<?php while ( $testi_q->have_posts() ) : $testi_q->the_post(); ?>
						<blockquote class="nittyara-pillar-card" style="margin:0;">
							<div style="font-style:italic;margin-bottom:10px;"><?php the_content(); ?></div>
							<footer style="font-weight:800;color:#244F2F;">&mdash; <?php the_title(); ?></footer>
						</blockquote>
					<?php endwhile; wp_reset_postdata(); ?>
				</div>
			<?php else : ?>
				<div class="nittyara-detail-box" style="text-align:center;max-width:780px;margin:0 auto;">
					<p style="margin:0 0 12px;">
						<?php echo $is_mr
							? 'नित्यारा उत्पादने वापरलेल्या शेतकऱ्यांचे खरे अनुभव येथे प्रकाशित केले जातात. तुमचा शेतातील अनुभव व्हॉट्सॲपवर शेअर करा!'
							: 'We publish only genuine, verified farmer experiences from Maharashtra & India. Share your field results with VFPC Limited on WhatsApp.'; ?>
					</p>
					<a class="nittyara-btn nittyara-btn-whatsapp" target="_blank" rel="noopener" href="<?php echo esc_url( nittyara_whatsapp_url( $is_mr ? 'नमस्कार नित्यारा, मला माझ्या पिकाचा अनुभव व फोटो शेअर करायचे आहेत.' : 'Hello Nittyara, I would like to share my field experience and crop feedback.' ) ); ?>">
						<?php echo $is_mr ? 'तुमचा अनुभव शेअर करा' : 'Share Your Field Feedback'; ?>
					</a>
				</div>
			<?php endif; ?>
		</div>

		<div class="nittyara-section-head">
			<span class="nittyara-eyebrow"><?php echo $is_mr ? 'ज्ञान केंद्र व अनुभव' : 'Knowledge Centre & Field Notes'; ?></span>
			<h2><?php echo $is_mr ? 'ताजे कृषी लेख व मार्गदर्शन' : 'Latest Knowledge Centre Articles'; ?></h2>
		</div>

		<div class="nittyara-product-grid">
			<?php
			$blog_q = new WP_Query(
				array(
					'post_type'      => 'post',
					'posts_per_page' => 3,
					'lang'           => nittyara_lang(),
				)
			);
			if ( $blog_q->have_posts() ) :
				while ( $blog_q->have_posts() ) :
					$blog_q->the_post();
					$thumb = get_the_post_thumbnail_url( get_the_ID(), 'medium_large' ) ?: nittyara_media_url( 'nittyara-field-sunrise.webp' );
					?>
					<article class="nittyara-product-card">
						<img src="<?php echo esc_url( $thumb ); ?>" alt="<?php the_title_attribute(); ?>" style="height:190px;width:100%;object-fit:cover;" loading="lazy" />
						<div class="nittyara-card-body">
							<span class="nittyara-pill nittyara-pill-leaf" style="align-self:flex-start;margin-bottom:8px;"><?php echo esc_html( get_the_date() ); ?></span>
							<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
							<p class="nittyara-card-excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 20 ) ); ?></p>
							<a class="nittyara-btn nittyara-btn-outline" href="<?php the_permalink(); ?>"><?php echo esc_html( nittyara_t( 'read_article' ) ); ?></a>
						</div>
					</article>
					<?php
				endwhile;
				wp_reset_postdata();
			endif;
			?>
		</div>
	</div>
</section>

<?php get_footer(); ?>
