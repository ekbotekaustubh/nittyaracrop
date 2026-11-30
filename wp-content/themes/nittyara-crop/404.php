<?php
/**
 * 404 Not Found Template.
 *
 * @package NittyaraCrop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
$is_mr = function_exists( 'nittyara_is_mr' ) && nittyara_is_mr();
?>
<section class="nittyara-section">
	<div class="nittyara-container" style="text-align:center;max-width:680px;">
		<h1><?php echo $is_mr ? 'पृष्ठ सापडले नाही (404)' : 'Page Not Found (404)'; ?></h1>
		<p style="color:#526155;margin-bottom:24px;">
			<?php echo $is_mr
				? 'तुम्ही शोधत असलेले पृष्ठ उपलब्ध नाही किंवा बदलले गेले आहे.'
				: 'The page you are looking for may have moved. Browse our product catalog or return to the homepage.'; ?>
		</p>
		<div style="display:flex;justify-content:center;flex-wrap:wrap;gap:12px;">
			<a class="nittyara-btn nittyara-btn-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo $is_mr ? 'मुख्यपृष्ठ' : 'Go to Home'; ?></a>
			<a class="nittyara-btn nittyara-btn-gold" href="<?php echo esc_url( nittyara_catalog_url() ); ?>"><?php echo esc_html( nittyara_t( 'explore_products' ) ); ?></a>
		</div>
	</div>
</section>
<?php get_footer(); ?>
