<?php
/**
 * Template Name: Nittyara Gallery
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
$is_mr = nittyara_is_mr();

$photos = array(
	array( 'file' => 'nittyara-combo-kit-1-real-photo.webp', 'cap' => $is_mr ? 'कॉम्बो किट-१ (NPK Consortia 2.5 Ltr + Mycorrhiza VAM 1 Kg)' : 'Combo Kit-1 (NPK Consortia 2.5 Ltr + Mycorrhiza VAM 1 Kg)' ),
	array( 'file' => 'nittyara-combo-kit-2-bio70-ecomix-photo.webp', 'cap' => $is_mr ? 'कॉम्बो किट-२ (Bio-70 सेंद्रिय कर्ब + Nittyara Ecomix)' : 'Combo Kit-2 (Bio-70 Organic Carbon + Nittyara Ecomix)' ),
	array( 'file' => 'nittyara-special-combo-kits-banner.webp', 'cap' => $is_mr ? 'स्पेशल कॉम्बो किट फायदे (हळद व इतर पिके)' : 'Special Combo Kits Showcase' ),
	array( 'file' => 'nittyara-crop-sugarcane.webp', 'cap' => $is_mr ? 'ऊस पीक पोषण प्रात्यक्षिक' : 'Sugarcane Crop Field View' ),
	array( 'file' => 'nittyara-crop-cotton-bloom.webp', 'cap' => $is_mr ? 'कापूस बोंड व फुले अवस्था' : 'Cotton Flowering & Boll Stage' ),
	array( 'file' => 'nittyara-crop-banana.webp', 'cap' => $is_mr ? 'केळी घड पोषण' : 'Banana Bunch Development' ),
	array( 'file' => 'nittyara-crop-tomato.webp', 'cap' => $is_mr ? 'भाजीपाला व फळभाज्या (टोमॅटो)' : 'Tomato & Vegetable Nutrition' ),
	array( 'file' => 'nittyara-crop-brinjal.webp', 'cap' => $is_mr ? 'वांगी पीक गुणवत्ता' : 'Brinjal Crop Quality' ),
	array( 'file' => 'nittyara-crop-onion.webp', 'cap' => $is_mr ? 'कांदा कंद आकार व चमक' : 'Onion Bulb Size & Sheen' ),
);
?>
<section class="nittyara-catalog-hero">
	<div class="nittyara-container">
		<span class="nittyara-slide-eyebrow"><?php echo $is_mr ? 'फिल्ड प्रात्यक्षिक व उत्पादने' : 'Field Showcase & Product Displays'; ?></span>
		<h1><?php the_title(); ?></h1>
	</div>
</section>

<section class="nittyara-section">
	<div class="nittyara-container">
		<div class="nittyara-product-grid">
			<?php foreach ( $photos as $p ) : ?>
				<figure class="nittyara-product-card" style="margin:0;">
					<img src="<?php echo esc_url( nittyara_media_url( $p['file'] ) ); ?>" alt="<?php echo esc_attr( $p['cap'] ); ?>" style="height:240px;width:100%;object-fit:cover;" loading="lazy" />
					<figcaption class="nittyara-card-body" style="padding:14px;font-weight:700;font-size:0.94rem;">
						<?php echo esc_html( $p['cap'] ); ?>
					</figcaption>
				</figure>
			<?php endforeach; ?>
		</div>

		<div style="margin-top:44px;">
			<h2><?php echo $is_mr ? 'फिल्ड आणि उत्पादन व्हिडिओ' : 'Field & Product Videos'; ?></h2>
			<div class="nittyara-detail-panels">
				<div class="nittyara-detail-box">
					<video controls preload="metadata" style="width:100%;border-radius:10px;max-height:360px;">
						<source src="<?php echo esc_url( nittyara_media_url( 'nittyara-field-video-1.mp4' ) ); ?>" type="video/mp4" />
					</video>
				</div>
				<div class="nittyara-detail-box">
					<video controls preload="metadata" style="width:100%;border-radius:10px;max-height:360px;">
						<source src="<?php echo esc_url( nittyara_media_url( 'nittyara-field-video-2.mp4' ) ); ?>" type="video/mp4" />
					</video>
				</div>
			</div>
		</div>

		<?php
		while ( have_posts() ) {
			the_post();
			if ( trim( get_the_content() ) ) {
				echo '<div class="nittyara-detail-box" style="margin-top:24px;">';
				the_content();
				echo '</div>';
			}
		}
		?>
	</div>
</section>
<?php get_footer(); ?>
