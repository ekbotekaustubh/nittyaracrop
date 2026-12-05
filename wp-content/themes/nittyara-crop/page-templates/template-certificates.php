<?php
/**
 * Template Name: Certificates & Quality
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
$is_mr = nittyara_is_mr();
?>
<section class="nittyara-catalog-hero">
	<div class="nittyara-container">
		<span class="nittyara-slide-eyebrow"><?php echo $is_mr ? 'नोंदणीकृत परवाने व गुणवत्ता तपासणी' : 'Regulatory Licenses & Batch Quality'; ?></span>
		<h1><?php the_title(); ?></h1>
	</div>
</section>

<section class="nittyara-section">
	<div class="nittyara-container">
		<div class="nittyara-pillars-grid" style="margin-top:0;margin-bottom:32px;">
			<div class="nittyara-pillar-card">
				<span class="nittyara-pill nittyara-pill-cat">MRC License</span>
				<h3 style="margin-top:10px;">LCFWD2024020020</h3>
				<p><?php echo $is_mr ? 'महाराष्ट्र राज्य खत नोंदणी व विपणन परवाना (MRC) — नित्यारा क्रॉप सोल्युशन्स.' : 'Verified Manufacturing & Marketing Registration Certificate printed on Nittyara bio-fertilizer & micronutrient labels.'; ?></p>
			</div>
			<div class="nittyara-pillar-card pillar-gold">
				<span class="nittyara-pill nittyara-pill-gold">DRC License</span>
				<h3 style="margin-top:10px;">LCFWD2024040120</h3>
				<p><?php echo $is_mr ? 'विक्री व वितरण नोंदणी प्रमाणपत्र (DRC) — सूक्ष्म अन्नद्रव्ये, पोटॅश व सेंद्रिय निविष्ठा.' : 'Verified Distribution Registration Certificate covering Nittyara fertilizers, PDM Potash & micronutrients.'; ?></p>
			</div>
			<div class="nittyara-pillar-card pillar-soil">
				<span class="nittyara-pill nittyara-pill-water">BT License</span>
				<h3 style="margin-top:10px;">LCBWD0720250051</h3>
				<p><?php echo $is_mr ? 'बायो-टेक्नॉलॉजी व बायो-स्टिम्युलंट परवाना — Bio-70, Super All Rounder, Green Amino, Ami Power.' : 'Biotechnology & Bio-stimulant license covering PGPR Bio-70, Super All Rounder, Green Amino Acid & Ami Power.'; ?></p>
			</div>
		</div>

		<div class="nittyara-detail-panels">
			<div class="nittyara-detail-box">
				<h3><?php echo $is_mr ? 'बॅच गुणवत्ता तपासणी मानके (Batch QC)' : 'Batch Quality Control Protocols'; ?></h3>
				<ul style="padding-left:20px;">
					<li><?php echo $is_mr ? 'जिवंत जिवाणू खते: किमान ५x१०^८ CFU/ml व १००+ VAM स्पोअर्स प्रति ग्रॅम तपासणी.' : 'Live Bio-Consortia: Minimum 5x10^8 CFU/ml & 100+ viable VAM spores/gm verification.'; ?></li>
					<li><?php echo $is_mr ? 'युरोपियन डब्ल्यूएसएफ: ९९.७% शुद्धता, लो-pH, लो-EC, क्लोराईड व सोडियम मुक्त मानक.' : 'European Technology WSF: 99.7% purity, low pH, low EC, chloride & sodium-free standards.'; ?></li>
					<li><?php echo $is_mr ? 'प्रत्येक उत्पादनावर बॅच क्रमांक, उत्पादन दिनांक, मुदत समाप्ती व MRP स्पष्ट नोंद.' : 'Traceable Batch No., Manufacturing Date, Expiry Date, and MRP printed on every unit.'; ?></li>
				</ul>
				<div style="margin-top:18px;">
					<a class="nittyara-btn nittyara-btn-primary" href="<?php echo esc_url( nittyara_brochure_url() ); ?>" target="_blank" rel="noopener" download>
						&#128196; <?php echo esc_html( nittyara_t( 'download_brochure' ) ); ?>
					</a>
				</div>
			</div>
			<div class="nittyara-detail-box">
				<h3><?php echo $is_mr ? 'माहिती व दस्तऐवज पूर्वावलोकन' : 'Editable Quality Notes & Uploads'; ?></h3>
				<?php
				while ( have_posts() ) {
					the_post();
					the_content();
				}
				?>
			</div>
		</div>
	</div>
</section>
<?php get_footer(); ?>
