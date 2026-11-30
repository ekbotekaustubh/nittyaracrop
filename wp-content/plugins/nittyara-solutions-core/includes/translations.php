<?php
/**
 * Bilingual English & Agricultural Marathi string helpers for Nittyara Crop Solutions.
 *
 * @package NittyaraSolutionsCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Returns current language slug ('en' or 'mr').
 */
function nittyara_lang() {
	if ( function_exists( 'pll_current_language' ) ) {
		$lang = pll_current_language( 'slug' );
		if ( ! empty( $lang ) ) {
			return $lang;
		}
	}
	return 'en';
}

/**
 * Checks whether current language is Marathi.
 */
function nittyara_is_mr() {
	return 'mr' === nittyara_lang();
}

/**
 * Bilingual string dictionary (English => Marathi).
 */
function nittyara_strings_map() {
	return array(
		'brand_name'           => array(
			'en' => 'Nittyara Crop Solutions',
			'mr' => 'नित्यारा क्रॉप सोल्युशन्स',
		),
		'company_full'         => array(
			'en' => 'VFPC Limited (Vitthuraya Farmer Producer Company Limited)',
			'mr' => 'व्हीएफपीसी लिमिटेड (विठ्ठूराया फार्मर प्रोड्युसर कंपनी लिमिटेड)',
		),
		'tagline'              => array(
			'en' => 'Nurturing Crop, Empowering Farmer, Revitalizing Soil',
			'mr' => 'पीक संवर्धन, शेतकरी सक्षमीकरण, मातीचे पुनरुज्जीवन',
		),
		'motto'                => array(
			'en' => 'Land is our devotion, Agriculture is our pride!',
			'mr' => 'भूमी ही निष्ठा, कृषी ही प्रतिष्ठा...!',
		),
		'customer_care'        => array(
			'en' => 'Customer Care',
			'mr' => 'ग्राहक सेवा',
		),
		'download_brochure'    => array(
			'en' => 'Download 2026 Brochure (PDF)',
			'mr' => '२०२६ माहितीपत्रक डाउनलोड करा (PDF)',
		),
		'explore_products'     => array(
			'en' => 'Explore Products',
			'mr' => 'उत्पादने पहा',
		),
		'view_details'         => array(
			'en' => 'View Details',
			'mr' => 'संपूर्ण माहिती पहा',
		),
		'enquire_whatsapp'     => array(
			'en' => 'Enquire on WhatsApp',
			'mr' => 'व्हॉट्सॲपवर चौकशी करा',
		),
		'request_dealer_quote' => array(
			'en' => 'Farmer / Dealer Quote',
			'mr' => 'शेतकरी / डीलर दरपत्रक',
		),
		'become_dealer'        => array(
			'en' => 'Become a Dealer',
			'mr' => 'डीलर व्हा',
		),
		'contact_us'           => array(
			'en' => 'Contact Us',
			'mr' => 'संपर्क साधा',
		),
		'mrp_label'            => array(
			'en' => 'MRP',
			'mr' => 'एकूण किंमत / MRP',
		),
		'all_categories'       => array(
			'en' => 'All Categories',
			'mr' => 'सर्व श्रेणी',
		),
		'all_crops'            => array(
			'en' => 'All Crops',
			'mr' => 'सर्व पिके',
		),
		'all_methods'          => array(
			'en' => 'All Application Methods',
			'mr' => 'सर्व वापर पद्धती',
		),
		'search_products'      => array(
			'en' => 'Search products by name (e.g. Ecomix, Mycobooster, 00:60:20)...',
			'mr' => 'उत्पादनाचे नाव शोधा (उदा. इकोमिक्स, मायकोबूस्टर, ००:६०:२०)...',
		),
		'filter_button'        => array(
			'en' => 'Filter Products',
			'mr' => 'फिल्टर करा',
		),
		'reset_filters'        => array(
			'en' => 'Reset',
			'mr' => 'रीसेट करा',
		),
		'no_products_found'    => array(
			'en' => 'No matching products found. Try clearing filters or contact our agronomy desk on WhatsApp.',
			'mr' => 'जुळणारे उत्पादन सापडले नाही. कृपया फिल्टर बदला किंवा आमच्या कृषी तज्ञांशी व्हॉट्सॲपवर संपर्क साधा.',
		),
		'pack_size'            => array(
			'en' => 'Packaging Size',
			'mr' => 'पॅकिंग आकार',
		),
		'composition'          => array(
			'en' => 'Composition / Guaranteed Analysis',
			'mr' => 'घटक / प्रमाणित विश्लेषण',
		),
		'dosage'               => array(
			'en' => 'Dosage & Application Instructions',
			'mr' => 'वापरण्याचे प्रमाण व पद्धत',
		),
		'recommended_crops'    => array(
			'en' => 'Recommended Crops',
			'mr' => 'शिफारस केलेली पिके',
		),
		'application_method'   => array(
			'en' => 'Application Method',
			'mr' => 'वापर पद्धत',
		),
		'key_benefits'         => array(
			'en' => 'Key Benefits',
			'mr' => 'मुख्य फायदे',
		),
		'mode_of_action'       => array(
			'en' => 'Mode of Action',
			'mr' => 'कार्यपद्धती',
		),
		'safety_handling'      => array(
			'en' => 'Safety & Handling',
			'mr' => 'सुरक्षितता व साठवणूक सूचना',
		),
		'related_products'     => array(
			'en' => 'Related Nittyara Products',
			'mr' => 'संबंधित नित्यारा उत्पादने',
		),
		'product_enquiry'      => array(
			'en' => 'Product / Dealer Enquiry',
			'mr' => 'उत्पादन / डीलर चौकशी फॉर्म',
		),
		'inclusive_taxes'      => array(
			'en' => 'Inclusive of all taxes',
			'mr' => 'सर्व करांसह',
		),
		'call_us'              => array(
			'en' => 'Call Customer Care',
			'mr' => 'कस्टमर केअरला कॉल करा',
		),
		'wa_float_label'       => array(
			'en' => 'WhatsApp Help',
			'mr' => 'व्हॉट्सॲप मदत',
		),
		'office_address_label' => array(
			'en' => 'Corporate & Marketing Offices',
			'mr' => 'कॉर्पोरेट व मार्केटिंग कार्यालये',
		),
		'factory_address_label'=> array(
			'en' => 'Manufacturing Facility',
			'mr' => 'उत्पादन प्रकल्प',
		),
		'read_article'         => array(
			'en' => 'Read Guide',
			'mr' => 'मार्गदर्शन वाचा',
		),
	);
}

/**
 * Translates a key into the current language, checking Polylang registered strings when available.
 */
function nittyara_t( $key ) {
	$map  = nittyara_strings_map();
	$lang = nittyara_lang();
	$text = isset( $map[ $key ][ $lang ] ) ? $map[ $key ][ $lang ] : ( isset( $map[ $key ]['en'] ) ? $map[ $key ]['en'] : $key );
	if ( function_exists( 'pll__' ) && isset( $map[ $key ]['en'] ) && 'en' !== $lang ) {
		$pll_translated = pll__( $map[ $key ]['en'] );
		if ( ! empty( $pll_translated ) && $pll_translated !== $map[ $key ]['en'] ) {
			return $pll_translated;
		}
	}
	return $text;
}

add_action( 'init', function () {
	if ( function_exists( 'pll_register_string' ) ) {
		foreach ( nittyara_strings_map() as $key => $vals ) {
			pll_register_string( 'nittyara_' . $key, $vals['en'], 'Nittyara Crop Solutions' );
		}
	}
} );
