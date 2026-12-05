<?php
/**
 * Plugin Name: Nittyara Solutions Core
 * Description: Core bilingual catalog extensions, Crop & Application Method filters, Farmer/Dealer Enquiry Manager, Mulder's Chart & Schema for Nittyara Crop Solutions (VFPC Limited).
 * Version: 1.0.0
 * Author: Nittyara Crop Solutions / VFPC Limited
 * Text Domain: nittyara-solutions
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'NITTYARA_NAME', 'Nittyara Crop Solutions' );
define( 'NITTYARA_CORE_DIR', plugin_dir_path( __FILE__ ) );
define( 'NITTYARA_WHATSAPP_NUMBER', '919511918695' );
define( 'NITTYARA_WHATSAPP_DISPLAY', '+91-9511918695' );
define( 'NITTYARA_CARE_PHONE_NUMBER', '+919511918695' );
define( 'NITTYARA_CARE_PHONE', '+91-9511918695' );
define( 'NITTYARA_EMAIL', 'niranjanbulls@gmail.com' );
define( 'NITTYARA_ADDRESS', 'Plot No. 26, Auric City, Shendra MIDC, Chhatrapati Sambhajinagar 431154, Maharashtra, India');
define( 'NITTYARA_MANUFACTURING_ADDRESS', 'Gut No. 341, Watur, Dist. Jalna, Maharashtra, India');

require_once NITTYARA_CORE_DIR . 'includes/translations.php';
require_once NITTYARA_CORE_DIR . 'includes/shortcodes.php';

/**
 * Returns WhatsApp click-to-chat URL with pre-filled message.
 */
function nittyara_whatsapp_url( $message = '' ) {
	if ( empty( $message ) ) {
		$message = nittyara_is_mr()
			? 'नमस्कार नित्यारा क्रॉप सोल्युशन्स, मला उत्पादने आणि डीलरशिपबद्दल माहिती हवी आहे.'
			: 'Hello Nittyara Crop Solutions, I would like information about your crop nutrition products.';
	}
	return 'https://wa.me/' . NITTYARA_WHATSAPP_NUMBER . '?text=' . rawurlencode( $message );
}

/**
 * Returns URL for an image/file in wp-content/uploads/nittyara-media/.
 */
function nittyara_media_url( $filename ) {
	$upload = wp_upload_dir();
	return trailingslashit( $upload['baseurl'] ) . 'nittyara-media/' . ltrim( $filename, '/' );
}

/**
 * Returns brochure PDF URL.
 */
function nittyara_brochure_url() {
	return nittyara_media_url( 'nittyara-brochure-2026.pdf' );
}

/**
 * Returns current language logo URL (preserving exact English/Marathi logos).
 */
function nittyara_logo_url() {
	return nittyara_is_mr()
		? nittyara_media_url( 'nittyara_logo_marathi.png' )
		: nittyara_media_url( 'nittyara_logo.png' );
}

/**
 * Outputs favicon and touch-icon link tags when no custom WP Site Icon is set.
 */
function nittyara_output_favicons() {
	if ( function_exists( 'has_site_icon' ) && has_site_icon() ) {
		return;
	}
	$ico     = home_url( '/favicon.ico' );
	$icon32  = nittyara_media_url( 'nittyara-favicon-32.png' );
	$icon192 = nittyara_media_url( 'nittyara-favicon-192.png' );
	$apple   = nittyara_media_url( 'nittyara-favicon-180.png' );
	echo '<link rel="icon" href="' . esc_url( $ico ) . '" sizes="any" />' . "\n";
	echo '<link rel="icon" type="image/png" sizes="32x32" href="' . esc_url( $icon32 ) . '" />' . "\n";
	echo '<link rel="icon" type="image/png" sizes="192x192" href="' . esc_url( $icon192 ) . '" />' . "\n";
	echo '<link rel="apple-touch-icon" sizes="180x180" href="' . esc_url( $apple ) . '" />' . "\n";
}
add_action( 'wp_head', 'nittyara_output_favicons', 5 );
add_action( 'admin_head', 'nittyara_output_favicons', 5 );
add_action( 'login_head', 'nittyara_output_favicons', 5 );

/**
 * Resolves a page URL in the active Polylang language by English page slug.
 */
function nittyara_page_url( $slug ) {
	$page = get_page_by_path( $slug );
	if ( $page ) {
		$target_id = $page->ID;
		if ( function_exists( 'pll_get_post' ) ) {
			$translated = pll_get_post( $page->ID );
			if ( $translated ) {
				$target_id = $translated;
			}
		}
		return get_permalink( $target_id );
	}
	$prefix = nittyara_is_mr() ? 'mr/' : '';
	return home_url( '/' . $prefix . trim( $slug, '/' ) . '/' );
}

/**
 * Returns the translated Catalog Listing (/products/ or /mr/products/) URL.
 */
function nittyara_catalog_url( $args = array() ) {
	$base = function_exists( 'product_listing_url' ) ? product_listing_url() : nittyara_page_url( 'products' );
	if ( ! empty( $args ) ) {
		return add_query_arg( $args, $base );
	}
	return $base;
}

/**
 * Strictly enforce Catalog-Only Mode in eCommerce Product Catalog (no cart/checkout).
 */
add_filter( 'is_ic_shopping_cart_enabled', '__return_false', 999 );
add_filter( 'is_ic_quote_cart_enabled', '__return_false', 999 );

/**
 * Register Crop and Application Method taxonomies on al_product + Enquiries CPT.
 */
add_action( 'init', function () {
	register_taxonomy(
		'nittyara_crop',
		array( 'al_product' ),
		array(
			'labels'            => array(
				'name'          => __( 'Crops', 'nittyara-solutions' ),
				'singular_name' => __( 'Crop', 'nittyara-solutions' ),
				'menu_name'     => __( 'Crops', 'nittyara-solutions' ),
			),
			'hierarchical'      => true,
			'public'            => true,
			'show_ui'           => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array( 'slug' => 'crop-type' ),
		)
	);

	register_taxonomy(
		'nittyara_method',
		array( 'al_product' ),
		array(
			'labels'            => array(
				'name'          => __( 'Application Methods', 'nittyara-solutions' ),
				'singular_name' => __( 'Application Method', 'nittyara-solutions' ),
				'menu_name'     => __( 'Application Methods', 'nittyara-solutions' ),
			),
			'hierarchical'      => true,
			'public'            => true,
			'show_ui'           => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array( 'slug' => 'application-method' ),
		)
	);

	register_post_type(
		'nittyara_enquiry',
		array(
			'labels'          => array(
				'name'          => __( 'Farmer & Dealer Enquiries', 'nittyara-solutions' ),
				'singular_name' => __( 'Enquiry', 'nittyara-solutions' ),
				'menu_name'     => __( 'Enquiries', 'nittyara-solutions' ),
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_menu'    => true,
			'menu_icon'       => 'dashicons-email-alt',
			'menu_position'   => 26,
			'supports'        => array( 'title' ),
			'capability_type' => 'post',
			'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
			'map_meta_cap'    => true,
		)
	);

	register_post_type(
		'nittyara_testimonial',
		array(
			'labels'        => array(
				'name'          => __( 'Farmer Testimonials', 'nittyara-solutions' ),
				'singular_name' => __( 'Testimonial', 'nittyara-solutions' ),
				'menu_name'     => __( 'Testimonials', 'nittyara-solutions' ),
			),
			'public'        => false,
			'show_ui'       => true,
			'show_in_menu'  => true,
			'menu_icon'     => 'dashicons-testimonial',
			'menu_position' => 27,
			'supports'      => array( 'title', 'editor', 'thumbnail' ),
		)
	);
}, 20 );

/**
 * Ensure Polylang translates al_product, al_product-cat, nittyara_crop, and nittyara_method.
 */
add_filter( 'pll_get_post_types', function ( $post_types, $is_settings ) {
	$post_types['al_product'] = 'al_product';
	return $post_types;
}, 10, 2 );

add_filter( 'pll_get_taxonomies', function ( $taxonomies, $is_settings ) {
	$taxonomies['al_product-cat']  = 'al_product-cat';
	$taxonomies['nittyara_crop']   = 'nittyara_crop';
	$taxonomies['nittyara_method'] = 'nittyara_method';
	return $taxonomies;
}, 10, 2 );

/**
 * Custom Meta Box for Nittyara Product Technical Details on al_product.
 */
add_action( 'add_meta_boxes', function () {
	add_meta_box(
		'nittyara_product_details',
		__( 'Nittyara Technical Specifications & Badges', 'nittyara-solutions' ),
		'nittyara_render_product_metabox',
		'al_product',
		'normal',
		'high'
	);

	add_meta_box(
		'nittyara_enquiry_details',
		__( 'Enquiry Details & Follow-up Status', 'nittyara-solutions' ),
		'nittyara_render_enquiry_metabox',
		'nittyara_enquiry',
		'normal',
		'high'
	);
} );

function nittyara_render_product_metabox( $post ) {
	wp_nonce_field( 'nittyara_save_product_meta', 'nittyara_product_meta_nonce' );
	$featured = get_post_meta( $post->ID, '_nittyara_featured', true );
	$badge    = get_post_meta( $post->ID, '_nittyara_badge', true );
	$mrp_note = get_post_meta( $post->ID, '_nittyara_mrp_note', true );
	$mode     = get_post_meta( $post->ID, '_nittyara_mode_of_action', true );
	$benefits = get_post_meta( $post->ID, '_nittyara_benefits', true );
	$dosage   = get_post_meta( $post->ID, '_nittyara_dosage', true );
	$safety   = get_post_meta( $post->ID, '_nittyara_safety', true );
	$gallery  = get_post_meta( $post->ID, '_nittyara_gallery_urls', true );
	?>
	<table class="form-table">
		<tr>
			<th><label for="nittyara_featured">Featured Product</label></th>
			<td><label><input type="checkbox" id="nittyara_featured" name="_nittyara_featured" value="1" <?php checked( '1', $featured ); ?> /> Show in Homepage Featured Products</label></td>
		</tr>
		<tr>
			<th><label for="nittyara_badge">Card Highlight Badge</label></th>
			<td><input type="text" id="nittyara_badge" name="_nittyara_badge" class="regular-text" value="<?php echo esc_attr( $badge ); ?>" placeholder="e.g. Featured Combo, 5x10^8 CFU/ml, European WSF" /></td>
		</tr>
		<tr>
			<th><label for="nittyara_mrp_note">MRP / Packaging Variants Note</label></th>
			<td><input type="text" id="nittyara_mrp_note" name="_nittyara_mrp_note" class="large-text" value="<?php echo esc_attr( $mrp_note ); ?>" placeholder="e.g. Available in 200g (₹750), 500g (₹1,550), 1 Kg (₹2,800)" /></td>
		</tr>
		<tr>
			<th><label for="nittyara_benefits">Key Benefits (one per line)</label></th>
			<td><textarea id="nittyara_benefits" name="_nittyara_benefits" rows="5" class="large-text"><?php echo esc_textarea( $benefits ); ?></textarea></td>
		</tr>
		<tr>
			<th><label for="nittyara_mode">Mode of Action</label></th>
			<td><textarea id="nittyara_mode" name="_nittyara_mode_of_action" rows="3" class="large-text"><?php echo esc_textarea( $mode ); ?></textarea></td>
		</tr>
		<tr>
			<th><label for="nittyara_dosage">Dosage &amp; Application Instructions</label></th>
			<td><textarea id="nittyara_dosage" name="_nittyara_dosage" rows="3" class="large-text"><?php echo esc_textarea( $dosage ); ?></textarea></td>
		</tr>
		<tr>
			<th><label for="nittyara_safety">Safety &amp; Handling</label></th>
			<td><textarea id="nittyara_safety" name="_nittyara_safety" rows="2" class="large-text"><?php echo esc_textarea( $safety ); ?></textarea></td>
		</tr>
		<tr>
			<th><label for="nittyara_gallery">Extra Gallery Image URLs (comma-separated)</label></th>
			<td><input type="text" id="nittyara_gallery" name="_nittyara_gallery_urls" class="large-text" value="<?php echo esc_attr( $gallery ); ?>" /></td>
		</tr>
	</table>
	<?php
}

add_action( 'save_post_al_product', function ( $post_id ) {
	if ( ! isset( $_POST['nittyara_product_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nittyara_product_meta_nonce'] ) ), 'nittyara_save_product_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	update_post_meta( $post_id, '_nittyara_featured', isset( $_POST['_nittyara_featured'] ) ? '1' : '0' );
	$text_fields = array( '_nittyara_badge', '_nittyara_mrp_note', '_nittyara_gallery_urls' );
	foreach ( $text_fields as $field ) {
		if ( isset( $_POST[ $field ] ) ) {
			update_post_meta( $post_id, $field, sanitize_text_field( wp_unslash( $_POST[ $field ] ) ) );
		}
	}
	$textarea_fields = array( '_nittyara_benefits', '_nittyara_mode_of_action', '_nittyara_dosage', '_nittyara_safety' );
	foreach ( $textarea_fields as $field ) {
		if ( isset( $_POST[ $field ] ) ) {
			update_post_meta( $post_id, $field, sanitize_textarea_field( wp_unslash( $_POST[ $field ] ) ) );
		}
	}
} );

function nittyara_render_enquiry_metabox( $post ) {
	wp_nonce_field( 'nittyara_save_enquiry_meta', 'nittyara_enquiry_meta_nonce' );
	$fields = array(
		'full_name'        => 'Name',
		'mobile'           => 'Mobile / WhatsApp',
		'village_district' => 'Village / District',
		'state'            => 'State',
		'enquiry_type'     => 'Enquiry Type',
		'crop'             => 'Primary Crop',
		'product_interest' => 'Product Interest',
		'message'          => 'Message',
		'lang'             => 'Language',
	);
	$status = get_post_meta( $post->ID, '_enquiry_status', true );
	if ( empty( $status ) ) {
		$status = 'New';
	}
	$notes = get_post_meta( $post->ID, '_enquiry_admin_notes', true );
	echo '<table class="form-table">';
	foreach ( $fields as $k => $label ) {
		$val = get_post_meta( $post->ID, '_enquiry_' . $k, true );
		echo '<tr><th>' . esc_html( $label ) . '</th><td>' . esc_html( $val ) . '</td></tr>';
	}
	?>
	<tr>
		<th><label for="enquiry_status">Status</label></th>
		<td>
			<select id="enquiry_status" name="_enquiry_status">
				<?php foreach ( array( 'New', 'Contacted', 'Dealer Converted', 'Closed' ) as $opt ) : ?>
					<option value="<?php echo esc_attr( $opt ); ?>" <?php selected( $status, $opt ); ?>><?php echo esc_html( $opt ); ?></option>
				<?php endforeach; ?>
			</select>
		</td>
	</tr>
	<tr>
		<th><label for="enquiry_admin_notes">Internal Follow-up Notes</label></th>
		<td><textarea id="enquiry_admin_notes" name="_enquiry_admin_notes" rows="3" class="large-text"><?php echo esc_textarea( $notes ); ?></textarea></td>
	</tr>
	<?php
	echo '</table>';
}

add_action( 'save_post_nittyara_enquiry', function ( $post_id ) {
	if ( ! isset( $_POST['nittyara_enquiry_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nittyara_enquiry_meta_nonce'] ) ), 'nittyara_save_enquiry_meta' ) ) {
		return;
	}
	if ( isset( $_POST['_enquiry_status'] ) ) {
		update_post_meta( $post_id, '_enquiry_status', sanitize_text_field( wp_unslash( $_POST['_enquiry_status'] ) ) );
	}
	if ( isset( $_POST['_enquiry_admin_notes'] ) ) {
		update_post_meta( $post_id, '_enquiry_admin_notes', sanitize_textarea_field( wp_unslash( $_POST['_enquiry_admin_notes'] ) ) );
	}
} );

add_filter( 'manage_nittyara_enquiry_posts_columns', function ( $cols ) {
	return array(
		'cb'       => $cols['cb'],
		'title'    => 'Farmer / Dealer',
		'mobile'   => 'Mobile / WhatsApp',
		'location' => 'Village / District',
		'type'     => 'Enquiry Type',
		'product'  => 'Product / Crop',
		'status'   => 'Status',
		'date'     => 'Received',
	);
} );

add_action( 'manage_nittyara_enquiry_posts_custom_column', function ( $col, $post_id ) {
	switch ( $col ) {
		case 'mobile':
			$mob = get_post_meta( $post_id, '_enquiry_mobile', true );
			echo '<a href="tel:' . esc_attr( $mob ) . '">' . esc_html( $mob ) . '</a>';
			break;
		case 'location':
			echo esc_html( get_post_meta( $post_id, '_enquiry_village_district', true ) . ', ' . get_post_meta( $post_id, '_enquiry_state', true ) );
			break;
		case 'type':
			echo esc_html( get_post_meta( $post_id, '_enquiry_enquiry_type', true ) );
			break;
		case 'product':
			echo esc_html( trim( get_post_meta( $post_id, '_enquiry_product_interest', true ) . ' / ' . get_post_meta( $post_id, '_enquiry_crop', true ), ' /' ) );
			break;
		case 'status':
			echo '<strong>' . esc_html( get_post_meta( $post_id, '_enquiry_status', true ) ?: 'New' ) . '</strong>';
			break;
	}
}, 10, 2 );

/**
 * AJAX Enquiry Submission Handler with honeypot & timestamp spam protection.
 */
function nittyara_handle_enquiry_ajax() {
	if ( ! isset( $_POST['nittyara_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nittyara_nonce'] ) ), 'nittyara_enquiry_nonce' ) ) {
		wp_send_json_error( array( 'message' => 'Security check failed. Please refresh and try again.' ), 403 );
	}

	// Honeypot & fast-bot check.
	$honeypot = isset( $_POST['company_website'] ) ? trim( sanitize_text_field( wp_unslash( $_POST['company_website'] ) ) ) : '';
	if ( '' !== $honeypot ) {
		wp_send_json_error( array( 'message' => 'Spam check triggered.' ), 400 );
	}
	$rendered_at = isset( $_POST['form_rendered_at'] ) ? absint( $_POST['form_rendered_at'] ) : 0;
	if ( $rendered_at > 0 && ( time() - $rendered_at ) < 2 ) {
		wp_send_json_error( array( 'message' => 'Please wait a moment before submitting.' ), 400 );
	}

	$full_name = isset( $_POST['full_name'] ) ? sanitize_text_field( wp_unslash( $_POST['full_name'] ) ) : '';
	$mobile    = isset( $_POST['mobile'] ) ? sanitize_text_field( wp_unslash( $_POST['mobile'] ) ) : '';
	$village   = isset( $_POST['village_district'] ) ? sanitize_text_field( wp_unslash( $_POST['village_district'] ) ) : '';
	$state     = isset( $_POST['state'] ) ? sanitize_text_field( wp_unslash( $_POST['state'] ) ) : 'Maharashtra';
	$type      = isset( $_POST['enquiry_type'] ) ? sanitize_text_field( wp_unslash( $_POST['enquiry_type'] ) ) : 'Product Enquiry';
	$crop      = isset( $_POST['crop'] ) ? sanitize_text_field( wp_unslash( $_POST['crop'] ) ) : '';
	$product   = isset( $_POST['product_interest'] ) ? sanitize_text_field( wp_unslash( $_POST['product_interest'] ) ) : '';
	$message   = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';
	$lang      = isset( $_POST['lang'] ) ? sanitize_key( wp_unslash( $_POST['lang'] ) ) : 'en';

	if ( empty( $full_name ) || empty( $mobile ) || empty( $village ) ) {
		$err = 'mr' === $lang
			? 'कृपया नाव, मोबाईल नंबर आणि गाव/जिल्हा भरा.'
			: 'Please enter your Name, Mobile Number, and Village/District.';
		wp_send_json_error( array( 'message' => $err ), 422 );
	}

	$post_id = wp_insert_post(
		array(
			'post_type'   => 'nittyara_enquiry',
			'post_status' => 'publish',
			'post_title'  => $full_name . ' — ' . $type . ' (' . $village . ')',
		)
	);

	if ( is_wp_error( $post_id ) || ! $post_id ) {
		wp_send_json_error( array( 'message' => 'Could not save enquiry. Please contact us on WhatsApp.' ), 500 );
	}

	$meta = array(
		'_enquiry_full_name'        => $full_name,
		'_enquiry_mobile'           => $mobile,
		'_enquiry_village_district' => $village,
		'_enquiry_state'            => $state,
		'_enquiry_enquiry_type'     => $type,
		'_enquiry_crop'             => $crop,
		'_enquiry_product_interest' => $product,
		'_enquiry_message'          => $message,
		'_enquiry_lang'             => $lang,
		'_enquiry_status'           => 'New',
	);
	foreach ( $meta as $k => $v ) {
		update_post_meta( $post_id, $k, $v );
	}

	// Send notification email to VFPC Limited (non-blocking if local mail isn't configured).
	$body = "New Nittyara Enquiry:\nName: {$full_name}\nMobile: {$mobile}\nLocation: {$village}, {$state}\nType: {$type}\nCrop: {$crop}\nProduct: {$product}\nMessage: {$message}";
	@wp_mail( NITTYARA_EMAIL, 'Nittyara Website Enquiry: ' . $full_name, $body );

	$ok_msg = 'mr' === $lang
		? 'धन्यवाद! तुमची चौकशी नोंदवली आहे. आमची कृषी टीम लवकरच संपर्क साधेल.'
		: 'Thank you! Your enquiry has been recorded. Our VFPC Limited team will contact you shortly.';
	wp_send_json_success( array( 'message' => $ok_msg ) );
}
add_action( 'wp_ajax_nittyara_submit_enquiry', 'nittyara_handle_enquiry_ajax' );
add_action( 'wp_ajax_nopriv_nittyara_submit_enquiry', 'nittyara_handle_enquiry_ajax' );

/**
 * Filter Polylang hreflang codes to output en-IN and mr-IN cleanly.
 */
add_filter( 'pll_rel_hreflang_attributes', function ( $hreflangs ) {
	$mapped = array();
	foreach ( $hreflangs as $code => $url ) {
		if ( 0 === strpos( $code, 'en' ) ) {
			$mapped['en-IN'] = $url;
		} elseif ( 0 === strpos( $code, 'mr' ) ) {
			$mapped['mr-IN'] = $url;
		} else {
			$mapped[ $code ] = $url;
		}
	}
	return $mapped;
} );

/**
 * Output Organization & Product Schema.org JSON-LD.
 */
add_action( 'wp_head', function () {
	$org = array(
		'@context'     => 'https://schema.org',
		'@type'        => 'Organization',
		'name'         => 'Nittyara Crop Solutions',
		'url'          => home_url( '/' ),
		'logo'         => nittyara_logo_url(),
		'email'        => NITTYARA_EMAIL,
		'telephone'    => '+91 9511918695',
		'address'      => array(
			'@type'           => 'PostalAddress',
			'streetAddress'   => 'Plot No. 26, Auric City, Shendra MIDC',
			'addressLocality' => 'Chhatrapati Sambhajinagar 431154',
			'addressRegion'   => 'Maharashtra',
			'addressCountry'  => 'IN',
		),
		'contactPoint' => array(
			'@type'       => 'ContactPoint',
			'telephone'   => '+91-9511918695',
			'contactType' => 'customer service',
			'availableLanguage' => array( 'English', 'Marathi' ),
		),
	);
	echo '<script type="application/ld+json">' . wp_json_encode( $org, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";

	if ( is_singular( 'al_product' ) ) {
		$pid   = get_the_ID();
		$price = get_post_meta( $pid, '_price', true );
		$img   = get_the_post_thumbnail_url( $pid, 'large' );
		$prod  = array(
			'@context'    => 'https://schema.org',
			'@type'       => 'Product',
			'name'        => get_the_title( $pid ),
			'description' => wp_strip_all_tags( get_the_excerpt( $pid ) ),
			'brand'       => array(
				'@type' => 'Brand',
				'name'  => 'Nittyara Crop Solutions',
			),
			'manufacturer'=> array(
				'@type' => 'Organization',
				'name'  => 'VFPC Limited',
			),
			'url'         => get_permalink( $pid ),
		);
		if ( $img ) {
			$prod['image'] = $img;
		}
		if ( is_numeric( $price ) && (float) $price > 0 ) {
			$prod['offers'] = array(
				'@type'         => 'Offer',
				'priceCurrency' => 'INR',
				'price'         => (float) $price,
				'availability'  => 'https://schema.org/InStock',
			);
		}
		echo '<script type="application/ld+json">' . wp_json_encode( $prod, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
	}
}, 20 );
