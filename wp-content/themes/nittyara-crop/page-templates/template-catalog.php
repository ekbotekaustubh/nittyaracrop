<?php
/**
 * Template Name: Nittyara Product Catalog
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
get_template_part( 'template-parts/catalog', 'archive' );
get_footer();
