<?php
/**
 * Site header.
 *
 * @package Agrinexus
 */

defined( 'ABSPATH' ) || exit;
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<link rel="profile" href="https://gmpg.org/xfn/11" />
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="agx-skip-link" href="#agx-main"><?php esc_html_e( 'Skip to main content', 'agrinexus' ); ?></a>

<header class="agx-header" id="agx-header">
	<div class="agx-container agx-header__inner">

		<?php agrinexus_logo( is_front_page() ); ?>

		<button
			class="agx-nav-toggle"
			type="button"
			aria-expanded="false"
			aria-controls="agx-primary-nav"
			aria-label="<?php esc_attr_e( 'Open menu', 'agrinexus' ); ?>"
		>
			<span class="agx-nav-toggle__bars" aria-hidden="true"></span>
		</button>

		<nav class="agx-nav" id="agx-primary-nav" aria-label="<?php esc_attr_e( 'Primary navigation', 'agrinexus' ); ?>">
			<?php
			if ( has_nav_menu( 'primary' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'agx-menu',
						'menu_id'        => 'agx-menu-primary',
						'depth'          => 2,
						'walker'         => new Agrinexus_Nav_Walker(),
						'fallback_cb'    => false,
					)
				);
			} else {
				/*
				 * Before the client builds a menu, render the planned structure
				 * as plain links so the header is never empty during development.
				 */
				?>
				<ul class="agx-menu">
					<li class="agx-menu__item"><a class="agx-menu__link" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'agrinexus' ); ?></a></li>
					<li class="agx-menu__item"><a class="agx-menu__link" href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php esc_html_e( 'About', 'agrinexus' ); ?></a></li>
					<li class="agx-menu__item"><a class="agx-menu__link" href="<?php echo esc_url( home_url( '/what-we-do/' ) ); ?>"><?php esc_html_e( 'What We Do', 'agrinexus' ); ?></a></li>
					<li class="agx-menu__item"><a class="agx-menu__link" href="<?php echo esc_url( home_url( '/our-services/' ) ); ?>"><?php esc_html_e( 'Services', 'agrinexus' ); ?></a></li>
					<li class="agx-menu__item"><a class="agx-menu__link" href="<?php echo esc_url( home_url( '/farmer-network/' ) ); ?>"><?php esc_html_e( 'Farmer Network', 'agrinexus' ); ?></a></li>
					<li class="agx-menu__item"><a class="agx-menu__link" href="<?php echo esc_url( home_url( '/projects-impact/' ) ); ?>"><?php esc_html_e( 'Projects ', 'agrinexus' ); ?></a></li>
					<li class="agx-menu__item"><a class="agx-menu__link" href="<?php echo esc_url( home_url( '/knowledge-hub/' ) ); ?>"><?php esc_html_e( 'Knowledge Hub', 'agrinexus' ); ?></a></li>
					<li class="agx-menu__item"><a class="agx-menu__link" href="<?php echo esc_url( home_url( '/founder/' ) ); ?>"><?php esc_html_e( 'Founder', 'agrinexus' ); ?></a></li>
					<li class="agx-menu__item"><a class="agx-menu__link" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Contact', 'agrinexus' ); ?></a></li>
				</ul>
				<?php
			}
			?>
		</nav>

		<button
			class="agx-theme-toggle"
			type="button"
			aria-label="<?php esc_attr_e( 'Switch to dark mode', 'agrinexus' ); ?>"
			aria-pressed="false"
			title="<?php esc_attr_e( 'Switch to dark mode', 'agrinexus' ); ?>"
		>
			<span class="agx-theme-toggle__icon agx-theme-toggle__icon--moon" aria-hidden="true">
				<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M20.4 14.5A8.6 8.6 0 0 1 9.5 3.6a8.8 8.8 0 1 0 10.9 10.9Z"/></svg>
			</span>
			<span class="agx-theme-toggle__icon agx-theme-toggle__icon--sun" aria-hidden="true">
				<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>
			</span>
			<span class="screen-reader-text"><?php esc_html_e( 'Switch to dark mode', 'agrinexus' ); ?></span>
		</button>

	</div>
</header>

<main id="agx-main" class="agx-main" tabindex="-1">
