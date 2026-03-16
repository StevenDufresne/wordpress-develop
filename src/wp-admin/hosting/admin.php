<?php
/**
 * WordPress Hosting Administration Bootstrap
 *
 * @package WordPress
 * @subpackage Administration
 * @since 6.8.0
 */

define( 'WP_HOSTING_ADMIN', true );

/** Load WordPress Administration Bootstrap */
require_once dirname( __DIR__ ) . '/admin.php';

/**
 * Filters whether to redirect the request to the Hosting Admin.
 *
 * @since 6.8.0
 *
 * @param bool $redirect_hosting_admin_request Whether the request should be redirected.
 */
$redirect_hosting_admin_request = apply_filters( 'redirect_hosting_admin_request', false );

if ( $redirect_hosting_admin_request ) {
	wp_redirect( hosting_admin_url() );
	exit;
}

unset( $redirect_hosting_admin_request );
