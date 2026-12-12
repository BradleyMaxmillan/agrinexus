<?php
/**
 * Compact site footer.
 *
 * @package Agrinexus
 */

defined( 'ABSPATH' ) || exit;
?>
</main><!-- #agx-main -->

<footer class="agx-footer agx-footer--compact" id="agx-colophon">
	<div class="agx-container">

		<div class="agx-footer__compact">

			<div class="agx-footer__brand">
				<?php agrinexus_logo( false, true ); ?>
				<p class="agx-footer__tagline">
					<?php
					echo esc_html(
						get_theme_mod(
							'agrinexus_footer_tagline',
							__( 'Building Resilient, Market-Oriented & Sustainable Agrifood Systems.', 'agrinexus' )
						)
					);
					?>
				</p>
				<p class="agx-footer__motto">
					<?php
					echo esc_html(
						get_theme_mod(
							'agrinexus_footer_motto',
							__( 'Empowering the Boss of the Food Basket.', 'agrinexus' )
						)
					);
					?>
				</p>

				<?php if ( agrinexus_has_contact_details() ) : ?>
					<div class="agx-footer__contact">
						<?php
						agrinexus_contact_row( 'phone' );
						agrinexus_contact_row( 'email' );
						agrinexus_contact_row( 'address' );
						?>
					</div>
				<?php endif; ?>
			</div>

			<div class="agx-footer__compact-nav">

				<div class="agx-footer__col">
					<h2 class="agx-footer__heading"><?php esc_html_e( 'Explore', 'agrinexus' ); ?></h2>
					<?php
					if ( has_nav_menu( 'footer_quick' ) ) {
						wp_nav_menu(
							array(
								'theme_location' => 'footer_quick',
								'container'      => false,
								'menu_class'     => 'agx-footer__list',
								'depth'          => 1,
								'fallback_cb'    => false,
							)
						);
					} else {
						?>
						<ul class="agx-footer__list">
							<li><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php esc_html_e( 'About Us', 'agrinexus' ); ?></a></li>
							<li><a href="<?php echo esc_url( home_url( '/what-we-do/' ) ); ?>"><?php esc_html_e( 'What We Do', 'agrinexus' ); ?></a></li>
							<li><a href="<?php echo esc_url( home_url( '/our-services/' ) ); ?>"><?php esc_html_e( 'Our Services', 'agrinexus' ); ?></a></li>
							<li><a href="<?php echo esc_url( home_url( '/projects-impact/' ) ); ?>"><?php esc_html_e( 'Projects & Impact', 'agrinexus' ); ?></a></li>
							<li><a href="<?php echo esc_url( home_url( '/knowledge-hub/' ) ); ?>"><?php esc_html_e( 'Knowledge Hub', 'agrinexus' ); ?></a></li>
							<li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Contact', 'agrinexus' ); ?></a></li>
						</ul>
						<?php
					}
					?>
				</div>

				<div class="agx-footer__col">
					<h2 class="agx-footer__heading"><?php esc_html_e( 'Connect', 'agrinexus' ); ?></h2>
					<ul class="agx-footer__list">
						<li>
							<a href="<?php echo esc_url( agrinexus_cta_primary()['url'] ); ?>">
								<?php echo esc_html( agrinexus_cta_primary()['label'] ); ?>
							</a>
						</li>
						<li>
							<a href="<?php echo esc_url( agrinexus_cta_secondary()['url'] ); ?>">
								<?php echo esc_html( agrinexus_cta_secondary()['label'] ); ?>
							</a>
						</li>
					</ul>

					<?php $socials = agrinexus_social_links(); ?>
					<?php if ( $socials ) : ?>
						<h2 class="agx-footer__heading agx-mt-4"><?php esc_html_e( 'Follow', 'agrinexus' ); ?></h2>
						<ul class="agx-footer__social">
							<?php foreach ( $socials as $network => $url ) : ?>
								<?php if ( ! $url ) : ?>
									<?php continue; ?>
								<?php endif; ?>
								<li>
									<a href="<?php echo esc_url( $url ); ?>" rel="noopener noreferrer" target="_blank">
										<span class="agx-visually-hidden">
											<?php
											printf(
												/* translators: %s: social network name. */
												esc_html__( 'Agrinexus on %s', 'agrinexus' ),
												esc_html( ucfirst( $network ) )
											);
											?>
										</span>
										<span aria-hidden="true">
											<?php
											if ( 'whatsapp' === $network ) {
												agrinexus_icon( 'whatsapp', 18 );
											} else {
												echo esc_html( strtoupper( substr( $network, 0, 2 ) ) );
											}
											?>
										</span>
									</a>
								</li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				</div>

			</div>

		</div>

		<div class="agx-footer__bottom">
			<p class="agx-mb-0">
				<?php
				printf(
					/* translators: 1: current year, 2: site name. */
					esc_html__( '© %1$s %2$s. All rights reserved.', 'agrinexus' ),
					esc_html( gmdate( 'Y' ) ),
					esc_html( get_bloginfo( 'name' ) )
				);
				?>
			</p>

			<?php
			if ( has_nav_menu( 'footer_legal' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'footer_legal',
						'container'      => false,
						'menu_class'     => 'agx-footer__legal',
						'depth'          => 1,
						'fallback_cb'    => false,
					)
				);
			}
			?>
		</div>

	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
