<?php
/**
 * Searchable & filterable Nittyara Product Catalog Archive (Catalog-Only Mode).
 *
 * @package NittyaraCrop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$is_mr          = nittyara_is_mr();
$search_q       = isset( $_GET['n_search'] ) ? sanitize_text_field( wp_unslash( $_GET['n_search'] ) ) : '';
$selected_cat   = isset( $_GET['n_cat'] ) ? sanitize_text_field( wp_unslash( $_GET['n_cat'] ) ) : '';
$selected_crop  = isset( $_GET['n_crop'] ) ? sanitize_text_field( wp_unslash( $_GET['n_crop'] ) ) : '';
$selected_method = isset( $_GET['n_method'] ) ? sanitize_text_field( wp_unslash( $_GET['n_method'] ) ) : '';

if ( is_tax( 'al_product-cat' ) && empty( $selected_cat ) ) {
	$selected_cat = get_queried_object()->slug;
}
if ( is_tax( 'nittyara_crop' ) && empty( $selected_crop ) ) {
	$selected_crop = get_queried_object()->slug;
}
if ( is_tax( 'nittyara_method' ) && empty( $selected_method ) ) {
	$selected_method = get_queried_object()->slug;
}

$cats = get_terms( array( 'taxonomy' => 'al_product-cat', 'hide_empty' => false ) );
$crops = get_terms( array( 'taxonomy' => 'nittyara_crop', 'hide_empty' => false ) );
$methods = get_terms( array( 'taxonomy' => 'nittyara_method', 'hide_empty' => false ) );

$tax_query = array( 'relation' => 'AND' );
if ( $selected_cat ) {
	$tax_query[] = array( 'taxonomy' => 'al_product-cat', 'field' => 'slug', 'terms' => $selected_cat );
}
if ( $selected_crop ) {
	$tax_query[] = array( 'taxonomy' => 'nittyara_crop', 'field' => 'slug', 'terms' => $selected_crop );
}
if ( $selected_method ) {
	$tax_query[] = array( 'taxonomy' => 'nittyara_method', 'field' => 'slug', 'terms' => $selected_method );
}

$args = array(
	'post_type'      => 'al_product',
	'post_status'    => 'publish',
	'posts_per_page' => 60,
	'orderby'        => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
	'lang'           => nittyara_lang(),
);
if ( ! empty( $search_q ) ) {
	$args['s'] = $search_q;
}
if ( count( $tax_query ) > 1 ) {
	$args['tax_query'] = $tax_query;
}

$catalog_query = new WP_Query( $args );
$base_action   = nittyara_catalog_url();
?>

<section class="nittyara-catalog-hero">
	<div class="nittyara-container">
		<span class="nittyara-slide-eyebrow"><?php echo esc_html( nittyara_t( 'company_full' ) ); ?></span>
		<h1><?php echo $is_mr ? 'नित्यारा उत्पादने कॅटलॉग' : 'Nittyara Product Catalog'; ?></h1>
		<p style="max-width:740px;margin:0;color:#E6EFE2;">
			<?php echo $is_mr
				? 'स्पेशल कॉम्बो किट, जिवाणू खते, बायो-स्टिम्युलंट, सूक्ष्म अन्नद्रव्ये, सेंद्रिय खते आणि पाण्यात विरघळणारी खते (WSF) — श्रेणी, पीक आणि वापर पद्धतीनुसार उत्पादने शोधा.'
				: 'Explore Combo Kits, Live Bio-Fertilizers (5x10^8 CFU/ml), Bio-Stimulants, Micronutrients, Organic Manures, and European 99.7% Pure Water-Soluble Fertilizers.'; ?>
		</p>
	</div>
</section>

<div class="nittyara-container">
	<form class="nittyara-filter-bar" method="get" action="<?php echo esc_url( $base_action ); ?>">
		<div class="nittyara-filter-grid">
			<input type="search" name="n_search" value="<?php echo esc_attr( $search_q ); ?>" placeholder="<?php echo esc_attr( nittyara_t( 'search_products' ) ); ?>" />

			<select name="n_cat" aria-label="<?php echo esc_attr( nittyara_t( 'all_categories' ) ); ?>">
				<option value=""><?php echo esc_html( nittyara_t( 'all_categories' ) ); ?></option>
				<?php if ( ! is_wp_error( $cats ) ) : foreach ( $cats as $c ) : ?>
					<option value="<?php echo esc_attr( $c->slug ); ?>" <?php selected( $selected_cat, $c->slug ); ?>><?php echo esc_html( $c->name ); ?></option>
				<?php endforeach; endif; ?>
			</select>

			<select name="n_crop" aria-label="<?php echo esc_attr( nittyara_t( 'all_crops' ) ); ?>">
				<option value=""><?php echo esc_html( nittyara_t( 'all_crops' ) ); ?></option>
				<?php if ( ! is_wp_error( $crops ) ) : foreach ( $crops as $cr ) : ?>
					<option value="<?php echo esc_attr( $cr->slug ); ?>" <?php selected( $selected_crop, $cr->slug ); ?>><?php echo esc_html( $cr->name ); ?></option>
				<?php endforeach; endif; ?>
			</select>

			<select name="n_method" aria-label="<?php echo esc_attr( nittyara_t( 'all_methods' ) ); ?>">
				<option value=""><?php echo esc_html( nittyara_t( 'all_methods' ) ); ?></option>
				<?php if ( ! is_wp_error( $methods ) ) : foreach ( $methods as $m ) : ?>
					<option value="<?php echo esc_attr( $m->slug ); ?>" <?php selected( $selected_method, $m->slug ); ?>><?php echo esc_html( $m->name ); ?></option>
				<?php endforeach; endif; ?>
			</select>

			<div style="display:flex;gap:8px;">
				<button type="submit" class="nittyara-btn nittyara-btn-primary"><?php echo esc_html( nittyara_t( 'filter_button' ) ); ?></button>
				<?php if ( $search_q || $selected_cat || $selected_crop || $selected_method ) : ?>
					<a class="nittyara-btn nittyara-btn-outline" href="<?php echo esc_url( $base_action ); ?>"><?php echo esc_html( nittyara_t( 'reset_filters' ) ); ?></a>
				<?php endif; ?>
			</div>
		</div>
	</form>

	<div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:12px;margin-bottom:22px;">
		<p style="margin:0;font-weight:700;color:#244F2F;">
			<?php
			$count = (int) $catalog_query->found_posts;
			echo $is_mr
				? esc_html( $count . ' उत्पादने उपलब्ध आहेत' )
				: esc_html( 'Showing ' . $count . ' Nittyara Products' );
			?>
		</p>
		<a class="nittyara-btn nittyara-btn-gold" href="<?php echo esc_url( nittyara_brochure_url() ); ?>" target="_blank" rel="noopener" download>
			&#128196; <?php echo esc_html( nittyara_t( 'download_brochure' ) ); ?>
		</a>
	</div>

	<?php if ( $catalog_query->have_posts() ) : ?>
		<div class="nittyara-product-grid">
			<?php
			while ( $catalog_query->have_posts() ) {
				$catalog_query->the_post();
				nittyara_render_product_card( get_the_ID() );
			}
			wp_reset_postdata();
			?>
		</div>
	<?php else : ?>
		<div class="nittyara-detail-box" style="text-align:center;padding:36px;">
			<p><?php echo esc_html( nittyara_t( 'no_products_found' ) ); ?></p>
			<a class="nittyara-btn nittyara-btn-whatsapp" href="<?php echo esc_url( nittyara_whatsapp_url() ); ?>" target="_blank" rel="noopener">
				<?php echo esc_html( nittyara_t( 'enquire_whatsapp' ) ); ?>
			</a>
		</div>
	<?php endif; ?>
</div>

<section class="nittyara-section nittyara-section-alt" style="margin-top:48px;">
	<div class="nittyara-container">
		<div class="nittyara-section-head">
			<span class="nittyara-eyebrow"><?php echo $is_mr ? 'युरोपियन तंत्रज्ञान • ९९.७% शुद्धता' : 'European Technology • 99.7% Purity'; ?></span>
			<h2><?php echo $is_mr ? 'वॉटर सोल्युबल, कस्टमाइज्ड आणि विशेष खत ग्रेड्स' : 'Water-Soluble, Customised & Specialised Fertilizer Grades'; ?></h2>
			<p><?php echo $is_mr ? 'लो-pH, लो-EC, क्लोराईड व सोडियम मुक्त पाण्यात पूर्णपणे विरघळणारी खते (ठिबक सिंचनासाठी सुरक्षित).' : 'Low pH, Low EC, Chloride & Sodium-free crystalline soluble powders designed for clog-free drip fertigation.'; ?></p>
		</div>
		<?php echo do_shortcode( '[nittyara_wsf_tables]' ); ?>
	</div>
</section>

<section class="nittyara-section">
	<div class="nittyara-container">
		<div class="nittyara-section-head">
			<span class="nittyara-eyebrow"><?php echo $is_mr ? 'जिवाणू व जैविक संरक्षण' : 'Microbial & Biodynamic Range'; ?></span>
			<h2><?php echo $is_mr ? 'नित्यारा जिवाणू व जैविक बुरशीनाशक यादी' : 'Beneficial Bacteria & Biopesticides Reference'; ?></h2>
		</div>
		<?php echo do_shortcode( '[nittyara_bacteria_table]' ); ?>
	</div>
</section>
