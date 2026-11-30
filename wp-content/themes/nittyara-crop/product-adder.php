<?php
/**
 * eCommerce Product Catalog Theme Integration File (Catalog-Only Mode).
 *
 * @package NittyaraCrop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
if ( is_singular( 'al_product' ) ) {
	while ( have_posts() ) {
		the_post();
		get_template_part( 'template-parts/catalog', 'single' );
	}
} else {
	get_template_part( 'template-parts/catalog', 'archive' );
}
get_footer();
