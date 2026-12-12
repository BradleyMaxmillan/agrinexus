<?php
/**
 * Contact detail helpers.
 *
 * The client supplies contact details; every value is a Customizer setting so
 * it can be changed without code. The front end renders only what is set, so
 * an empty optional field is invisible rather than a broken link.
 *
 * Templates must call these helpers instead of reading theme mods directly, so
 * the "hide when empty" rule is enforced in one place.
 *
 * @package Agrinexus
 */

defined( 'ABSPATH' ) || exit;

/**
 * Return a trimmed contact setting, or an empty string when unset.
 *
 * @param string $key Setting suffix, e.g. 'phone'.
 * @return string
 */
function agrinexus_contact_value( $key ) {
	$value = get_theme_mod( 'agrinexus_contact_' . $key, '' );

	return is_string( $value ) ? trim( $value ) : '';
}

/**
 * Return the telephone number, or '' when not supplied.
 *
 * @return string
 */
function agrinexus_phone() {
	return agrinexus_contact_value( 'phone' );
}

/**
 * Return the email address, or '' when not supplied.
 *
 * @return string
 */
function agrinexus_email() {
	return agrinexus_contact_value( 'email' );
}

/**
 * Return the WhatsApp number, or '' when not supplied.
 *
 * @return string
 */
function agrinexus_whatsapp() {
	return agrinexus_contact_value( 'whatsapp' );
}

/**
 * Return the physical address, or '' when not supplied.
 *
 * @return string
 */
function agrinexus_address() {
	return agrinexus_contact_value( 'address' );
}

/**
 * Return the business hours, or '' when not supplied.
 *
 * @return string
 */
function agrinexus_hours() {
	return agrinexus_contact_value( 'hours' );
}

/**
 * Build a tel: URL from the stored phone number.
 *
 * Strips everything except digits and a leading plus, because tel: URLs must
 * not contain spaces or punctuation.
 *
 * @return string Empty string when no number is set.
 */
function agrinexus_phone_url() {
	$phone = agrinexus_phone();

	if ( ! $phone ) {
		return '';
	}

	$digits = preg_replace( '/[^0-9+]/', '', $phone );

	return $digits ? 'tel:' . $digits : '';
}

/**
 * Build a wa.me URL from the stored WhatsApp number.
 *
 * wa.me requires digits only, with no plus sign or separators.
 *
 * @return string Empty string when no number is set.
 */
function agrinexus_whatsapp_url() {
	$number = agrinexus_whatsapp();

	if ( ! $number ) {
		return '';
	}

	$digits = preg_replace( '/[^0-9]/', '', $number );

	return $digits ? 'https://wa.me/' . $digits : '';
}

/**
 * Return the social profiles that have a URL set.
 *
 * Brief §41 lists LinkedIn, Facebook, YouTube and WhatsApp. WhatsApp is handled
 * by agrinexus_whatsapp_url() because it is a number, not a profile URL.
 *
 * @return array<string,string> Network key => URL. Empty when none are set.
 */
function agrinexus_social_links() {
	$networks = array(
		'linkedin' => get_theme_mod( 'agrinexus_social_linkedin', '' ),
		'facebook' => get_theme_mod( 'agrinexus_social_facebook', '' ),
		'youtube'  => get_theme_mod( 'agrinexus_social_youtube', '' ),
	);

	$links = array();

	foreach ( $networks as $network => $url ) {
		$url = is_string( $url ) ? trim( $url ) : '';

		if ( $url ) {
			$links[ $network ] = $url;
		}
	}

	$whatsapp = agrinexus_whatsapp_url();

	if ( $whatsapp ) {
		$links['whatsapp'] = $whatsapp;
	}

	return $links;
}

/**
 * Whether any contact detail has been supplied at all.
 *
 * Used by the Contact page and footer to decide whether to render the contact
 * block or a "details coming soon" note.
 *
 * @return bool
 */
function agrinexus_has_contact_details() {
	return (bool) ( agrinexus_phone() || agrinexus_email() || agrinexus_whatsapp() || agrinexus_address() );
}

/**
 * Print a single contact detail as a labelled row.
 *
 * Renders nothing when the value is empty, which is the whole point: an
 * unfilled detail is invisible rather than a broken link or an empty label.
 *
 * @param string $type  One of 'phone', 'email', 'whatsapp', 'address', 'hours'.
 * @param string $label Visible label. Defaults to a sensible one per type.
 * @return void
 */
function agrinexus_contact_row( $type, $label = '' ) {
	$icon  = '';
	$value = '';
	$url   = '';

	switch ( $type ) {
		case 'phone':
			$value = agrinexus_phone();
			$url   = agrinexus_phone_url();
			$icon  = 'phone';
			$label = $label ? $label : __( 'Telephone', 'agrinexus' );
			break;

		case 'email':
			$value = agrinexus_email();
			$url   = $value ? 'mailto:' . $value : '';
			$icon  = 'mail';
			$label = $label ? $label : __( 'Email', 'agrinexus' );
			break;

		case 'whatsapp':
			$value = agrinexus_whatsapp();
			$url   = agrinexus_whatsapp_url();
			$icon  = 'whatsapp';
			$label = $label ? $label : __( 'WhatsApp', 'agrinexus' );
			break;

		case 'address':
			$value = agrinexus_address();
			$icon  = 'pin';
			$label = $label ? $label : __( 'Address', 'agrinexus' );
			break;

		case 'hours':
			$value = agrinexus_hours();
			$icon  = 'clock';
			$label = $label ? $label : __( 'Business hours', 'agrinexus' );
			break;
	}

	if ( ! $value ) {
		return;
	}

	?>
	<div class="agx-contact-row">
		<span class="agx-contact-row__icon" aria-hidden="true">
			<?php agrinexus_icon( $icon, 20 ); ?>
		</span>
		<div class="agx-contact-row__body">
			<span class="agx-contact-row__label"><?php echo esc_html( $label ); ?></span>
			<?php if ( $url ) : ?>
				<a class="agx-contact-row__value" href="<?php echo esc_url( $url ); ?>"
					<?php echo 'whatsapp' === $type ? 'rel="noopener noreferrer" target="_blank"' : ''; ?>>
					<?php echo esc_html( $value ); ?>
				</a>
			<?php else : ?>
				<span class="agx-contact-row__value"><?php echo nl2br( esc_html( $value ) ); ?></span>
			<?php endif; ?>
		</div>
	</div>
	<?php
}
