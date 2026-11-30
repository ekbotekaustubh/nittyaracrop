<?php
/**
 * Site Header with sticky topbar, dynamic EN/MR logo, navigation & mobile drawer.
 *
 * @package NittyaraCrop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$is_mr     = function_exists( 'nittyara_is_mr' ) && nittyara_is_mr();
$home_link = $is_mr && function_exists( 'pll_home_url' ) ? pll_home_url( 'mr' ) : home_url( '/' );
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div class="nittyara-topbar">
	<div class="nittyara-container nittyara-topbar-inner">
		<div class="nittyara-topbar-left">
			<a href="tel:<?php echo esc_html( NITTYARA_CARE_PHONE_NUMBER ); ?>">
				<span>&#128222;</span>
				<span><?php echo esc_html( nittyara_t( 'customer_care' ) ); ?>: <strong><?php echo esc_html( NITTYARA_CARE_PHONE ); ?></strong></span>
			</a>
			<a href="<?php echo esc_url( nittyara_whatsapp_url() ); ?>" target="_blank" rel="noopener">
				<span>&#128172;</span>
				<span>WhatsApp: <strong><?php echo esc_html( NITTYARA_WHATSAPP_DISPLAY ); ?></strong></span>
			</a>
		</div>
		<div class="nittyara-topbar-right">
			<a class="nittyara-brochure-top" href="<?php echo esc_url( nittyara_brochure_url() ); ?>" target="_blank" rel="noopener" download>
				&#128196; <?php echo esc_html( nittyara_t( 'download_brochure' ) ); ?>
			</a>
			<?php nittyara_language_switcher(); ?>
		</div>
	</div>
</div>

<header class="nittyara-site-header">
	<div class="nittyara-container nittyara-header-inner">
		<a class="nittyara-brand-logo" href="<?php echo esc_url( $home_link ); ?>" aria-label="<?php echo esc_attr( nittyara_t( 'brand_name' ) ); ?>">
			<img src="<?php echo esc_url( nittyara_logo_url() ); ?>" alt="<?php echo esc_attr( nittyara_t( 'brand_name' ) . ' — ' . nittyara_t( 'tagline' ) ); ?>" />
		</a>

		<nav class="nittyara-main-nav" aria-label="<?php echo $is_mr ? 'मुख्य मेनू' : 'Main Navigation'; ?>">
			<?php
			if ( has_nav_menu( 'primary' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'fallback_cb'    => 'nittyara_fallback_nav',
					)
				);
			} else {
				nittyara_fallback_nav();
			}
			?>
		</nav>

		<div class="nittyara-mobile-controls">
			<?php nittyara_language_switcher(); ?>
			<button type="button" id="nittyara-menu-toggle" class="nittyara-menu-toggle" aria-expanded="false" aria-controls="nittyara-mobile-drawer" aria-label="Toggle Menu">&#9776;</button>
		</div>
	</div>

	<div id="nittyara-mobile-drawer" class="nittyara-mobile-drawer">
		<?php
		if ( has_nav_menu( 'primary' ) ) {
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'fallback_cb'    => 'nittyara_fallback_nav',
				)
			);
		} else {
			nittyara_fallback_nav();
		}
		?>
		<div style="display:flex;flex-wrap:wrap;gap:10px;">
			<a class="nittyara-btn nittyara-btn-whatsapp" href="<?php echo esc_url( nittyara_whatsapp_url() ); ?>" target="_blank" rel="noopener">
				WhatsApp: <?php echo esc_html( NITTYARA_WHATSAPP_DISPLAY ); ?>
			</a>
			<a class="nittyara-btn nittyara-btn-gold" href="<?php echo esc_url( nittyara_brochure_url() ); ?>" target="_blank" rel="noopener" download>
				<?php echo esc_html( nittyara_t( 'download_brochure' ) ); ?>
			</a>
		</div>
	</div>
</header>
<main id="primary" class="nittyara-main">
