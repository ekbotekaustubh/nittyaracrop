<?php
/**
 * Nittyara Crop Solutions theme functions.
 *
 * @package NittyaraCrop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'ecommerce-product-catalog' );

	register_nav_menus(
		array(
			'primary'      => __( 'Primary Navigation', 'nittyara-crop' ),
			'footer_quick' => __( 'Footer Quick Links', 'nittyara-crop' ),
		)
	);
} );

// Allow native WordPress product thumbnails in custom catalog/single templates.
add_action( 'wp', function () {
	remove_action( 'ic_catalog_wp_head', 'ic_handle_post_thumbnail' );
	remove_filter( 'get_post_metadata', 'ic_override_product_post_thumbnail', 10 );
	remove_filter( 'has_post_thumbnail', 'ic_override_product_post_thumbnail', 10 );
}, 99 );
add_action( 'wp_head', function () {
	remove_filter( 'get_post_metadata', 'ic_override_product_post_thumbnail', 10 );
	remove_filter( 'has_post_thumbnail', 'ic_override_product_post_thumbnail', 10 );
}, 999 );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style(
		'nittyara-google-fonts',
		'https://fonts.googleapis.com/css2?family=Manrope:wght@400;600;700;800&family=Noto+Sans+Devanagari:wght@400;600;700;800&family=Trirong:wght@600;700&display=swap',
		array(),
		null
	);
	wp_enqueue_style( 'nittyara-style', get_stylesheet_uri(), array( 'nittyara-google-fonts' ), '1.0.1' );
	wp_enqueue_script( 'nittyara-main', get_template_directory_uri() . '/assets/js/nittyara-main.js', array(), '1.0.0', true );
	wp_localize_script(
		'nittyara-main',
		'nittyaraData',
		array(
			'ajaxUrl' => admin_url( 'admin-ajax.php' ),
			'lang'    => function_exists( 'nittyara_lang' ) ? nittyara_lang() : 'en',
		)
	);
} );

add_filter( 'body_class', function ( $classes ) {
	if ( function_exists( 'nittyara_is_mr' ) && nittyara_is_mr() ) {
		$classes[] = 'nittyara-lang-mr';
	}
	return $classes;
} );

/**
 * Outputs EN | मराठी switcher pill linking to the exact Polylang translated page/product.
 */
function nittyara_language_switcher() {
	$current = function_exists( 'nittyara_lang' ) ? nittyara_lang() : 'en';
	$en_url  = home_url( '/' );
	$mr_url  = home_url( '/index.php/mr/' );

	if ( function_exists( 'pll_the_languages' ) ) {
		$langs = pll_the_languages( array( 'raw' => 1 ) );
		if ( is_array( $langs ) ) {
			if ( ! empty( $langs['en']['url'] ) ) {
				$en_url = $langs['en']['url'];
			}
			if ( ! empty( $langs['mr']['url'] ) ) {
				$mr_url = $langs['mr']['url'];
			}
		}
	}
	?>
	<div class="nittyara-lang-pill" aria-label="Language Switcher">
		<a href="<?php echo esc_url( $en_url ); ?>" class="<?php echo 'en' === $current ? 'is-active' : ''; ?>" hreflang="en-IN">EN</a>
		<a href="<?php echo esc_url( $mr_url ); ?>" class="<?php echo 'mr' === $current ? 'is-active' : ''; ?>" hreflang="mr-IN">मराठी</a>
	</div>
	<?php
}

/**
 * Fallback 8-item main navigation when WP menu isn't explicitly set.
 */
function nittyara_fallback_nav() {
	$is_mr = function_exists( 'nittyara_is_mr' ) && nittyara_is_mr();
	$items = array(
		array( 'url' => $is_mr ? nittyara_page_url( 'home-mr' ) : home_url( '/' ), 'label' => $is_mr ? 'मुख्यपृष्ठ' : 'Home' ),
		array( 'url' => nittyara_page_url( 'about' ), 'label' => $is_mr ? 'आमच्याबद्दल' : 'About Us' ),
		array( 'url' => nittyara_catalog_url(), 'label' => $is_mr ? 'उत्पादने' : 'Products' ),
		array( 'url' => nittyara_page_url( 'crop-solutions' ), 'label' => $is_mr ? 'पीक सल्लागार' : 'Crop Solutions' ),
		array( 'url' => nittyara_page_url( 'knowledge-centre' ), 'label' => $is_mr ? 'ज्ञान केंद्र' : 'Knowledge Centre' ),
		array( 'url' => nittyara_page_url( 'gallery' ), 'label' => $is_mr ? 'गॅलरी' : 'Gallery' ),
		array( 'url' => nittyara_page_url( 'certifications' ), 'label' => $is_mr ? 'प्रमाणपत्रे' : 'Certificates' ),
		array( 'url' => nittyara_page_url( 'contact' ), 'label' => $is_mr ? 'संपर्क' : 'Contact Us' ),
	);
	echo '<ul>';
	foreach ( $items as $item ) {
		echo '<li><a href="' . esc_url( $item['url'] ) . '">' . esc_html( $item['label'] ) . '</a></li>';
	}
	echo '</ul>';
}

/**
 * Renders a reusable Product Catalog Grid Card for an al_product post.
 */
function nittyara_render_product_card( $post_id ) {
	$title   = get_the_title( $post_id );
	$link    = get_permalink( $post_id );
	$price   = get_post_meta( $post_id, '_price', true );
	$badge   = get_post_meta( $post_id, '_nittyara_badge', true );
	$pack    = get_post_meta( $post_id, '_attribute1', true );
	$excerpt = get_the_excerpt( $post_id );
	if ( empty( $excerpt ) ) {
		$excerpt = wp_trim_words( wp_strip_all_tags( get_post_field( 'post_content', $post_id ) ), 18 );
	}
	$cats     = get_the_terms( $post_id, 'al_product-cat' );
	$cat_name = ( ! is_wp_error( $cats ) && ! empty( $cats ) ) ? $cats[0]->name : '';
	$img_url  = get_the_post_thumbnail_url( $post_id, 'medium_large' );
	if ( ! $img_url ) {
		$img_url = function_exists( 'nittyara_media_url' ) ? nittyara_media_url( 'nittyara-combo-kits-summary-card.webp' ) : '';
	}
	$is_mr = function_exists( 'nittyara_is_mr' ) && nittyara_is_mr();
	$wa_msg = $is_mr
		? 'नमस्कार नित्यारा क्रॉप सोल्युशन्स, मला "' . $title . '" या उत्पादनाबद्दल किंमत व माहिती हवी आहे.'
		: 'Hello Nittyara Crop Solutions, I would like details and Farmer/Dealer quote for "' . $title . '".';
	?>
	<article class="nittyara-product-card">
		<div class="nittyara-card-media">
			<div class="nittyara-badge-row">
				<?php if ( $cat_name ) : ?>
					<span class="nittyara-pill nittyara-pill-cat"><?php echo esc_html( $cat_name ); ?></span>
				<?php endif; ?>
				<?php if ( $badge ) : ?>
					<span class="nittyara-pill nittyara-pill-lotus"><?php echo esc_html( $badge ); ?></span>
				<?php endif; ?>
			</div>
			<a href="<?php echo esc_url( $link ); ?>">
				<img src="<?php echo esc_url( $img_url ); ?>" alt="<?php echo esc_attr( $title ); ?>" loading="lazy" />
			</a>
		</div>
		<div class="nittyara-card-body">
			<h3><a href="<?php echo esc_url( $link ); ?>"><?php echo esc_html( $title ); ?></a></h3>
			<?php if ( is_numeric( $price ) && (float) $price > 0 ) : ?>
				<div class="nittyara-mrp-tag">
					<?php echo esc_html( nittyara_t( 'mrp_label' ) ); ?>: ₹<?php echo esc_html( number_format_i18n( (float) $price ) ); ?>
					<?php if ( $pack ) : ?>
						<span>(<?php echo esc_html( $pack ); ?>)</span>
					<?php endif; ?>
				</div>
			<?php elseif ( $pack ) : ?>
				<div class="nittyara-mrp-tag"><?php echo esc_html( $pack ); ?></div>
			<?php endif; ?>
			<p class="nittyara-card-excerpt"><?php echo esc_html( wp_trim_words( $excerpt, 18 ) ); ?></p>
			<div class="nittyara-card-actions">
				<a class="nittyara-btn nittyara-btn-outline" href="<?php echo esc_url( $link ); ?>">
					<?php echo esc_html( nittyara_t( 'view_details' ) ); ?>
				</a>
				<a class="nittyara-btn nittyara-btn-whatsapp" target="_blank" rel="noopener" href="<?php echo esc_url( nittyara_whatsapp_url( $wa_msg ) ); ?>">
					<?php echo $is_mr ? 'व्हॉट्सॲप' : 'WhatsApp'; ?>
				</a>
			</div>
		</div>
	</article>
	<?php
}
