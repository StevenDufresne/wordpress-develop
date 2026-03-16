<?php
/**
 * Hosting administration panel.
 *
 * Redirects to the hosting admin overview page. The actual dashboard
 * content is provided by the hosting admin plugin via the
 * 'hosting_admin_menu' hook.
 *
 * @package WordPress
 * @subpackage Administration
 * @since 6.8.0
 */

/** Load WordPress Administration Bootstrap */
require_once __DIR__ . '/admin.php';

if ( ! current_user_can( 'manage_hosting' ) ) {
	wp_die( __( 'Sorry, you are not allowed to access this page.' ), 403 );
}

// Used in the HTML title tag.
$title       = __( 'Hosting' );
$parent_file = 'index.php';

require_once ABSPATH . 'wp-admin/admin-header.php';

?>

<div class="wrap">
<h1><?php echo esc_html( $title ); ?></h1>
<p><?php _e( 'Welcome to the Hosting Admin. Activate a hosting admin plugin to get started.' ); ?></p>
</div>

<?php
require_once ABSPATH . 'wp-admin/admin-footer.php';
