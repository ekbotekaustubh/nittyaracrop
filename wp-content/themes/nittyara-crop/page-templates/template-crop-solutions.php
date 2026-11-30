<?php
/**
 * Template Name: Crop Solutions
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
$is_mr = nittyara_is_mr();

$guides = array(
	array(
		'slug'     => 'turmeric',
		'title'    => $is_mr ? 'हळद (Turmeric)' : 'Turmeric (Halad)',
		'img'      => 'nittyara-special-combo-kits-banner.webp',
		'needs'    => $is_mr ? 'मुळांची मजबूत वाढ, कंदकुज नियंत्रण, अधिक फुटवे, गड्ड्यांचा आकार व करक्युमिन टक्केवारी.' : 'Strong white root growth, rhizome rot resistance, tuber sizing, and higher curcumin percentage.',
		'products' => 'Combo Kit-1, Nittyara Ecomix (2.5 Ltr), Bio-70 Organic Carbon, Mycobooster VAM, WSF 00:52:34 & 00:00:50',
	),
	array(
		'slug'     => 'ginger',
		'title'    => $is_mr ? 'आले (Ginger)' : 'Ginger (Aale)',
		'img'      => 'nittyara-ecomix-liquid-biofertilizer.webp',
		'needs'    => $is_mr ? 'लवकर व जोमदार उगवण, कंद माशी/सड संरक्षण, निरोगी माती.' : 'Vigorous germination, rhizome fly & rot defense, and balanced soil microbial activity.',
		'products' => 'Nittyara Ecomix, Combo Kit-2, Fortuner, Humax-G, Nutrifit DF',
	),
	array(
		'slug'     => 'sugarcane',
		'title'    => $is_mr ? 'ऊस (Sugarcane)' : 'Sugarcane (Uus)',
		'img'      => 'nittyara-crop-sugarcane.webp',
		'needs'    => $is_mr ? 'भरपूर फुटवे, जाड कांडी, अधिक टनेज आणि साखर उतारा.' : 'Explosive root mass, heavy tillering, internode girth, and high sucrose Brix recovery.',
		'products' => 'Nittyara NPK Consortia, Paripurna Organic Manure, Super All Rounder, WSF 19:19:19, 12:61:00 & 00:00:50',
	),
	array(
		'slug'     => 'pomegranate',
		'title'    => $is_mr ? 'डाळिंब (Pomegranate)' : 'Pomegranate (Dalimb)',
		'img'      => 'nittyara-nutrifit-df.webp',
		'needs'    => $is_mr ? 'बहार नियोजन, फुलगळ थांबवणे, फळ तडकणे नियंत्रण, चमकदार रंग.' : 'Bahar stress recovery, uniform flowering, crack prevention (Boron/Calcium), and fruit shine.',
		'products' => 'Borofit (Boron 20%), Calcium Liquid 11%, Nutrifit DF, Ami Power, WSF 00:42:47 (+2.8% Fe)',
	),
	array(
		'slug'     => 'cotton',
		'title'    => $is_mr ? 'कापूस (Cotton)' : 'Cotton (Kapus)',
		'img'      => 'nittyara-crop-cotton-bloom.webp',
		'needs'    => $is_mr ? 'रसशोषक किडींपासून संरक्षण, पात्या व बोंडगळ रोखणे, बोंडांचा आकार.' : 'Sucking pest resilience, boll retention, square formation, and drought recovery.',
		'products' => 'Nittyara RRR, Super All Rounder, Green Amino Acid 36.04%, Zinchel EDTA, Power Hume',
	),
	array(
		'slug'     => 'soybean',
		'title'    => $is_mr ? 'सोयाबीन व कडधान्ये (Soybean & Pulses)' : 'Soybean, Cereals & Pulses',
		'img'      => 'nittyara-crop-cotton-young.webp',
		'needs'    => $is_mr ? 'मुळांवरील रायझोबियम गाठी वाढ, शेंगा भरणे व पिवळेपणा नियंत्रण.' : 'Root nodulation, pod filling, iron/zinc chlorosis correction, and seed weight.',
		'products' => 'Mycobooster VAM, Nutrifit DF, Zinchel EDTA, WSF 13:40:13 & 00:52:34',
	),
	array(
		'slug'     => 'banana',
		'title'    => $is_mr ? 'केळी (Banana)' : 'Banana (Keli)',
		'img'      => 'nittyara-crop-banana.webp',
		'needs'    => $is_mr ? 'मुळांची ताकद, घडाची लांबी व वजन, पालाश व सूक्ष्म अन्नद्रव्य पुरवठा.' : 'Pseudostem girth, bunch length, finger filling, and potassium-rich maturity.',
		'products' => 'Krushi Kisan Potash (PDM), Bio-70 Organic Carbon, WSF 00:00:50, 00:60:20, Power Zyme',
	),
	array(
		'slug'     => 'grapes',
		'title'    => $is_mr ? 'द्राक्षे (Grapes)' : 'Grapes & Horticulture',
		'img'      => 'nittyara-wsf-00-42-47-fe.webp',
		'needs'    => $is_mr ? 'मणी लांबी, काडी पक्वता, डाऊनी/भुरी प्रतिकारशक्ती.' : 'Cane maturity, berry elongation, downy/powdery defense, and chelated trace elements.',
		'products' => 'GA-3 90%, Fortuner, Borofit, Calcium Liquid 11%, WSF 00:48:47 & 5:55:17+TE',
	),
	array(
		'slug'     => 'vegetables',
		'title'    => $is_mr ? 'भाजीपाला व कांदा (Vegetables & Onion)' : 'Vegetables (Tomato, Chilli, Brinjal, Onion)',
		'img'      => 'nittyara-crop-tomato.webp',
		'needs'    => $is_mr ? 'सतत फुलोरा व फळधारणा, कंद/फळ टिकाऊपणा व रोगप्रतिकार.' : 'Continuous flowering, fruit set, shelf-life, and soil-borne wilt protection.',
		'products' => 'Nittyara Ecomix, Power Zyme, Green Amino Acid, Fortuner, Special Gold Kit 52',
	),
);
?>
<section class="nittyara-catalog-hero">
	<div class="nittyara-container">
		<span class="nittyara-slide-eyebrow"><?php echo $is_mr ? 'कृषी तज्ञांच्या मार्गदर्शनाखालील शिफारसी' : 'Agronomy-Guided Crop Nutrition'; ?></span>
		<h1><?php the_title(); ?></h1>
	</div>
</section>

<section class="nittyara-section">
	<div class="nittyara-container">
		<?php
		while ( have_posts() ) {
			the_post();
			if ( trim( get_the_content() ) ) {
				echo '<div class="nittyara-detail-box" style="margin-bottom:28px;">';
				the_content();
				echo '</div>';
			}
		}
		?>

		<div class="nittyara-crops-grid">
			<?php foreach ( $guides as $g ) : ?>
				<article class="nittyara-crop-card">
					<img src="<?php echo esc_url( nittyara_media_url( $g['img'] ) ); ?>" alt="<?php echo esc_attr( $g['title'] ); ?>" loading="lazy" />
					<div class="nittyara-crop-card-body">
						<div>
							<h3><?php echo esc_html( $g['title'] ); ?></h3>
							<p style="font-size:0.9rem;margin:6px 0;"><strong><?php echo $is_mr ? 'मुख्य गरजा:' : 'Key Needs:'; ?></strong> <?php echo esc_html( $g['needs'] ); ?></p>
							<p style="font-size:0.88rem;color:#244F2F;font-weight:700;margin:6px 0 14px;"><strong><?php echo $is_mr ? 'शिफारस उत्पादने:' : 'Relevant Products:'; ?></strong> <?php echo esc_html( $g['products'] ); ?></p>
						</div>
						<div style="display:flex;gap:8px;flex-wrap:wrap;">
							<a class="nittyara-btn nittyara-btn-outline" href="<?php echo esc_url( nittyara_catalog_url( array( 'n_crop' => $g['slug'] ) ) ); ?>">
								<?php echo $is_mr ? 'उत्पादने पहा' : 'View Products'; ?>
							</a>
							<a class="nittyara-btn nittyara-btn-whatsapp" target="_blank" rel="noopener" href="<?php echo esc_url( nittyara_whatsapp_url( 'Hello Nittyara Agronomist, I need crop nutrition guidance for ' . $g['title'] ) ); ?>">
								WhatsApp
							</a>
						</div>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<?php get_footer(); ?>
