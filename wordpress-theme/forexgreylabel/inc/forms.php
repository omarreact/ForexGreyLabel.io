<?php
/**
 * Enquiry forms: markup for the forexgreylabel/form block and the handler that emails submissions.
 *
 * Submissions go to admin-post.php (works with or without JavaScript), are checked with a nonce and a
 * honeypot field, and are sent with wp_mail() to the block's recipient or the site admin email.
 *
 * @package forexgreylabel
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Field lists for each form type: name => [label, type, required, options, full width, placeholder].
 */
function fgl_form_fields( $type ) {
	if ( 'subscribe' === $type ) {
		return array( 'email' => array( __( 'Email address', 'forexgreylabel' ), 'email', true, array(), true, __( 'Your email address', 'forexgreylabel' ) ) );
	}
	if ( 'quote' === $type ) {
		return array(
			'request_type' => array( __( 'Request type', 'forexgreylabel' ), 'select', true, array( 'Quote', 'Demo', 'Quote and demo' ), false, '' ),
			'name'         => array( __( 'Full name', 'forexgreylabel' ), 'text', true, array(), false, '' ),
			'email'        => array( __( 'Email', 'forexgreylabel' ), 'email', true, array(), false, '' ),
			'phone'        => array( __( 'Phone', 'forexgreylabel' ), 'tel', false, array(), false, '' ),
			'company'      => array( __( 'Company', 'forexgreylabel' ), 'text', false, array(), false, '' ),
			'stage'        => array( __( 'Business stage', 'forexgreylabel' ), 'select', true, array( 'Starting from scratch', 'Moving from an IB model', 'Switching providers', 'Expanding an existing brokerage' ), false, '' ),
			'platform'     => array( __( 'Platform preference', 'forexgreylabel' ), 'select', true, array( 'MT4', 'MT5', 'Both', 'Not sure' ), false, '' ),
			'model'        => array( __( 'Model', 'forexgreylabel' ), 'select', true, array( 'Grey label', 'White label', 'Admin license', 'Turnkey package', 'Not sure, please recommend' ), false, '' ),
			'licence'      => array( __( 'Licence status', 'forexgreylabel' ), 'select', false, array( 'I already have a company and licence', 'I need help with formation and licensing', 'In progress' ), false, '' ),
			'timeline'     => array( __( 'Timeline', 'forexgreylabel' ), 'select', false, array( 'As soon as possible', 'Within 1 month', 'Within 3 months', 'Later / exploring' ), false, '' ),
			'markets'      => array( __( 'Target markets', 'forexgreylabel' ), 'text', false, array(), true, __( 'Countries and regions your clients will come from', 'forexgreylabel' ) ),
			'instruments'  => array( __( 'Instruments', 'forexgreylabel' ), 'checks', false, array( 'Forex', 'Metals', 'Indices', 'Energies', 'Shares', 'Crypto CFDs' ), true, '' ),
			'extras'       => array( __( 'Extras', 'forexgreylabel' ), 'checks', false, array( 'Copy trading', 'PAMM', 'Branding', 'Website', 'Marketing', 'Banking support', 'Custom development' ), true, '' ),
			'message'      => array( __( 'Anything else?', 'forexgreylabel' ), 'textarea', false, array(), true, __( 'Tell us about your plans', 'forexgreylabel' ) ),
		);
	}
	return array(
		'name'       => array( __( 'Full name', 'forexgreylabel' ), 'text', true, array(), false, '' ),
		'email'      => array( __( 'Email', 'forexgreylabel' ), 'email', true, array(), false, '' ),
		'phone'      => array( __( 'Phone', 'forexgreylabel' ), 'tel', false, array(), false, '' ),
		'department' => array( __( 'Who would you like to contact?', 'forexgreylabel' ), 'select', true, array( 'New Business and Sales', 'Existing Client Support', 'Partnerships', 'Media and General Enquiries' ), false, '' ),
		'message'    => array( __( 'Message', 'forexgreylabel' ), 'textarea', true, array(), true, __( 'Tell us what you need', 'forexgreylabel' ) ),
	);
}

/**
 * Default texts per form type.
 */
function fgl_form_defaults( $type ) {
	$thanks = __( 'Thank you. A real person from our team will reply, usually within one business day.', 'forexgreylabel' );
	$map    = array(
		'quote'     => array( __( 'Request Your Quote or Demo', 'forexgreylabel' ), __( 'Send My Request', 'forexgreylabel' ), $thanks ),
		'contact'   => array( __( 'Send Us a Message', 'forexgreylabel' ), __( 'Send Message', 'forexgreylabel' ), $thanks ),
		'subscribe' => array( '', __( 'Subscribe', 'forexgreylabel' ), __( 'Thanks, you are subscribed.', 'forexgreylabel' ) ),
	);
	return isset( $map[ $type ] ) ? $map[ $type ] : $map['contact'];
}

/**
 * Form markup.
 *
 * @param array $attributes Block attributes.
 */
function fgl_render_form( $attributes ) {
	static $count = 0;
	++$count;
	$type = isset( $attributes['formType'] ) && in_array( $attributes['formType'], array( 'quote', 'contact', 'subscribe' ), true ) ? $attributes['formType'] : 'contact';
	list( $def_title, $def_submit, $def_thanks ) = fgl_form_defaults( $type );
	$title  = ! empty( $attributes['title'] ) ? $attributes['title'] : $def_title;
	$submit = ! empty( $attributes['submitLabel'] ) ? $attributes['submitLabel'] : $def_submit;
	$uid    = 'fgl-form-' . $count;

	// Settings that must not be editable by visitors stay on the server, keyed by a hash of the block's attributes.
	$key = substr( md5( wp_json_encode( array( $type, $attributes ) ) ), 0, 12 );
	if ( false === get_transient( 'fgl_form_' . $key ) ) {
		set_transient( 'fgl_form_' . $key, array(
			'type'      => $type,
			'recipient' => isset( $attributes['recipient'] ) ? sanitize_email( $attributes['recipient'] ) : '',
		), MONTH_IN_SECONDS );
	}

	$status = isset( $_GET['fgl_form'], $_GET['fgl_key'] ) && sanitize_key( wp_unslash( $_GET['fgl_key'] ) ) === $key ? sanitize_key( wp_unslash( $_GET['fgl_form'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- display only.
	$notice = '';
	if ( 'sent' === $status ) {
		$notice = '<p class="fgl-form__notice fgl-form__notice--ok" role="status">' . esc_html( ! empty( $attributes['successMessage'] ) ? $attributes['successMessage'] : $def_thanks ) . '</p>';
	} elseif ( 'error' === $status ) {
		$notice = '<p class="fgl-form__notice fgl-form__notice--error" role="alert">' . esc_html__( 'Sorry, your message could not be sent. Please check the required fields and try again, or email us directly.', 'forexgreylabel' ) . '</p>';
	}

	$hidden  = '<input type="hidden" name="action" value="fgl_form">';
	$hidden .= '<input type="hidden" name="fgl_key" value="' . esc_attr( $key ) . '">';
	$hidden .= '<input type="hidden" name="fgl_back" value="' . esc_attr( fgl_current_url() ) . '">';
	$hidden .= wp_nonce_field( 'fgl_form', 'fgl_nonce', false, false );
	$hidden .= '<div class="fgl-form__hp" aria-hidden="true"><label for="' . esc_attr( $uid ) . '-website">Website</label><input type="text" id="' . esc_attr( $uid ) . '-website" name="fgl_website" tabindex="-1" autocomplete="off"></div>';

	$action = esc_url( admin_url( 'admin-post.php' ) );
	$wrap   = get_block_wrapper_attributes( array( 'class' => 'fgl-form fgl-form--' . $type, 'id' => 'fgl-form-' . $key ) );

	if ( 'subscribe' === $type ) {
		return '<form ' . $wrap . ' method="post" action="' . $action . '">' . $notice . $hidden
			. '<div class="fgl-form__row"><label class="screen-reader-text" for="' . esc_attr( $uid ) . '-email">' . esc_html__( 'Email address', 'forexgreylabel' ) . '</label>'
			. '<input id="' . esc_attr( $uid ) . '-email" name="email" type="email" required placeholder="' . esc_attr__( 'Your email address', 'forexgreylabel' ) . '">'
			. '<button type="submit" class="fgl-form__submit">' . esc_html( $submit ) . '</button></div></form>';
	}

	$fields = '';
	foreach ( fgl_form_fields( $type ) as $name => $f ) {
		list( $label, $kind, $required, $options, $full, $placeholder ) = $f;
		$id   = $uid . '-' . $name;
		$req  = $required ? ' required' : '';
		$star = $required ? ' <span class="fgl-req">*</span>' : '';
		$cls  = $full ? ' class="fgl-form__full"' : '';
		if ( 'checks' === $kind ) {
			$boxes = '';
			foreach ( $options as $opt ) {
				$boxes .= '<label><input type="checkbox" name="' . esc_attr( $name ) . '[]" value="' . esc_attr( $opt ) . '">' . esc_html( $opt ) . '</label>';
			}
			$fields .= '<fieldset' . $cls . '><legend>' . esc_html( $label ) . '</legend><div class="fgl-form__checks">' . $boxes . '</div></fieldset>';
			continue;
		}
		$lab = '<label for="' . esc_attr( $id ) . '">' . esc_html( $label ) . $star . '</label>';
		if ( 'select' === $kind ) {
			$opts = '<option value="">' . esc_html__( 'Select an option', 'forexgreylabel' ) . '</option>';
			foreach ( $options as $opt ) {
				$opts .= '<option>' . esc_html( $opt ) . '</option>';
			}
			$ctl = '<select id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '"' . $req . '>' . $opts . '</select>';
		} elseif ( 'textarea' === $kind ) {
			$ctl = '<textarea id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" rows="4" placeholder="' . esc_attr( $placeholder ) . '"' . $req . '></textarea>';
		} else {
			$ctl = '<input id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" type="' . esc_attr( $kind ) . '" placeholder="' . esc_attr( $placeholder ) . '"' . $req . '>';
		}
		$fields .= '<div' . $cls . '>' . $lab . $ctl . '</div>';
	}
	$privacy = function_exists( 'get_privacy_policy_url' ) && get_privacy_policy_url() ? get_privacy_policy_url() : home_url( '/privacy-policy/' );
	$consent = '<div class="fgl-form__full fgl-form__consent"><label><input type="checkbox" name="consent" value="1" required><span>'
		. sprintf(
			/* translators: %s: privacy policy link */
			esc_html__( 'I agree that my details will be used to respond to my enquiry, as described in the %s.', 'forexgreylabel' ),
			'<a href="' . esc_url( $privacy ) . '">' . esc_html__( 'privacy policy', 'forexgreylabel' ) . '</a>'
		) . '</span></label></div>';

	return '<form ' . $wrap . ' method="post" action="' . $action . '">'
		. ( $title ? '<p class="fgl-form__title">' . esc_html( $title ) . '</p>' : '' )
		. $notice . $hidden
		. '<div class="fgl-form__grid">' . $fields . $consent . '</div>'
		. '<button type="submit" class="fgl-form__submit">' . esc_html( $submit ) . '</button></form>';
}

/**
 * URL of the page being viewed (where the visitor returns after sending).
 */
function fgl_current_url() {
	$obj = get_queried_object();
	if ( $obj instanceof WP_Post ) {
		return get_permalink( $obj );
	}
	return home_url( '/' );
}

/**
 * Handles a submission and redirects back with a status.
 */
function fgl_handle_form() {
	$back = isset( $_POST['fgl_back'] ) ? wp_validate_redirect( esc_url_raw( wp_unslash( $_POST['fgl_back'] ) ), home_url( '/' ) ) : home_url( '/' );
	$key  = isset( $_POST['fgl_key'] ) ? sanitize_key( wp_unslash( $_POST['fgl_key'] ) ) : '';
	$conf = $key ? get_transient( 'fgl_form_' . $key ) : false;
	$ok   = false;

	$nonce_ok = isset( $_POST['fgl_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['fgl_nonce'] ) ), 'fgl_form' );
	$is_bot   = ! empty( $_POST['fgl_website'] );
	if ( $nonce_ok && $conf && ! $is_bot ) {
		$type   = $conf['type'];
		$lines  = array();
		$valid  = true;
		$email  = '';
		foreach ( fgl_form_fields( $type ) as $name => $f ) {
			$raw = isset( $_POST[ $name ] ) ? wp_unslash( $_POST[ $name ] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- sanitized below.
			if ( is_array( $raw ) ) {
				$value = implode( ', ', array_map( 'sanitize_text_field', array_intersect( $raw, $f[3] ) ) );
			} elseif ( 'textarea' === $f[1] ) {
				$value = sanitize_textarea_field( $raw );
			} elseif ( 'email' === $f[1] ) {
				$value = sanitize_email( $raw );
				$email = $value;
			} else {
				$value = sanitize_text_field( $raw );
			}
			if ( $f[2] && '' === $value ) {
				$valid = false;
			}
			if ( '' !== $value ) {
				$lines[] = $f[0] . ': ' . $value;
			}
		}
		if ( 'subscribe' !== $type && empty( $_POST['consent'] ) ) {
			$valid = false;
		}
		if ( $valid && is_email( $email ) ) {
			$to      = $conf['recipient'] && is_email( $conf['recipient'] ) ? $conf['recipient'] : get_option( 'admin_email' );
			$labels  = array(
				'quote'     => __( 'Quote or demo request', 'forexgreylabel' ),
				'contact'   => __( 'Contact message', 'forexgreylabel' ),
				'subscribe' => __( 'Newsletter sign-up', 'forexgreylabel' ),
			);
			$subject = sprintf( '[%s] %s', wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ), $labels[ $type ] );
			$body    = implode( "\n", $lines ) . "\n\n" . __( 'Sent from:', 'forexgreylabel' ) . ' ' . $back;
			$ok      = wp_mail( $to, $subject, $body, array( 'Reply-To: ' . $email ) );
			/**
			 * Fires after a form submission was processed (for CRMs or newsletter tools).
			 *
			 * @param string $type  Form type.
			 * @param array  $lines Submitted "Label: value" lines.
			 * @param bool   $ok    Whether the email was sent.
			 */
			do_action( 'fgl_form_submitted', $type, $lines, $ok );
		}
	}
	$url = add_query_arg( array( 'fgl_form' => $ok ? 'sent' : 'error', 'fgl_key' => $key ), $back );
	wp_safe_redirect( $url . '#fgl-form-' . $key );
	exit;
}
add_action( 'admin_post_fgl_form', 'fgl_handle_form' );
add_action( 'admin_post_nopriv_fgl_form', 'fgl_handle_form' );
