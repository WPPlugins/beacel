<?php
/**
 * Plugin Name:       Beacel
 * Plugin URI:        https://beacel.com/docs/install/wordpress
 * Description:       Puts the Beacel AI chat assistant on every page of your website. It answers visitors from your own pages and passes their enquiries to you.
 * Version:           1.1.0
 * Requires at least: 5.7
 * Requires PHP:      7.4
 * Author:            Beacel
 * Author URI:        https://beacel.com
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       beacel
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'BEACEL_BASE_URL', 'https://beacel.com' );

/** Site keys are base64url: letters, digits, "-" and "_". */
function beacel_valid_key( $key ) {
    return is_string( $key ) && 1 === preg_match( '/^[A-Za-z0-9_-]{4,64}\z/', $key );
}

/** The key in use: the one saved in Settings, Beacel (empty or not valid means no key, and no chat). */
function beacel_site_key() {
    $saved = get_option( 'beacel_site_key', '' );
    return beacel_valid_key( $saved ) ? $saved : '';
}

/** The chat script, on public pages only (never in the admin or in feeds), and only with a valid key. */
function beacel_print_script() {
    if ( is_admin() || is_feed() ) {
        return;
    }
    $key = beacel_site_key();
    if ( ! beacel_valid_key( $key ) ) {
        return;
    }
    wp_print_script_tag(
        array(
            'src'         => esc_url( BEACEL_BASE_URL . '/widget.js' ),
            'data-beacel' => $key,
            'async'       => true,
        )
    );
}
add_action( 'wp_footer', 'beacel_print_script' );

/** Settings, Beacel: the site key. */
function beacel_admin_menu() {
    add_options_page( esc_html__( 'Beacel', 'beacel' ), esc_html__( 'Beacel', 'beacel' ), 'manage_options', 'beacel', 'beacel_settings_page' );
}
add_action( 'admin_menu', 'beacel_admin_menu' );

function beacel_register_settings() {
    register_setting(
        'beacel',
        'beacel_site_key',
        array(
            'type'              => 'string',
            'sanitize_callback' => 'beacel_sanitize_key',
            'default'           => '',
        )
    );
}
add_action( 'admin_init', 'beacel_register_settings' );

/**
 * Takes a site key, or the whole code line from the dashboard (the value of data-beacel in it).
 * Empty turns the chat off; anything else that is not a key keeps the old value and shows an error.
 */
function beacel_sanitize_key( $value ) {
    $value = is_string( $value ) ? trim( $value ) : '';
    if ( '' === $value || beacel_valid_key( $value ) ) {
        return $value;
    }
    if ( 1 === preg_match( '/data-beacel\s*=\s*["\x27\x{201C}\x{201D}\x{2018}\x{2019}]?([A-Za-z0-9_-]{4,64})(?![A-Za-z0-9_-])/u', $value, $found ) ) {
        return $found[1];
    }
    add_settings_error( 'beacel_site_key', 'beacel_bad_key', esc_html__( 'That does not look like a Beacel site key. Copy it again from your Beacel dashboard.', 'beacel' ) );
    return get_option( 'beacel_site_key', '' );
}

function beacel_settings_page() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }
    $has_key = beacel_valid_key( beacel_site_key() );
    ?>
    <div class="wrap">
        <h1><?php esc_html_e( 'Beacel', 'beacel' ); ?></h1>
        <p>
            <?php if ( $has_key ) : ?>
                <?php esc_html_e( 'The Beacel chat is on every public page of this website.', 'beacel' ); ?>
            <?php else : ?>
                <?php esc_html_e( 'Paste your site key to put the Beacel chat on every public page of this website.', 'beacel' ); ?>
            <?php endif; ?>
        </p>
        <form method="post" action="options.php">
            <?php settings_fields( 'beacel' ); ?>
            <table class="form-table" role="presentation">
                <tr>
                    <th scope="row"><label for="beacel_site_key"><?php esc_html_e( 'Site key', 'beacel' ); ?></label></th>
                    <td>
                        <input name="beacel_site_key" id="beacel_site_key" type="text" class="regular-text code" value="<?php echo esc_attr( get_option( 'beacel_site_key', '' ) ); ?>">
                        <p class="description"><?php esc_html_e( 'In your Beacel dashboard, open Install: the site key is the value of data-beacel in the code line. You can paste the whole line here. Leave it empty to turn the chat off.', 'beacel' ); ?></p>
                    </td>
                </tr>
            </table>
            <?php submit_button(); ?>
        </form>
        <p><a href="<?php echo esc_url( BEACEL_BASE_URL . '/dashboard' ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Open your Beacel dashboard', 'beacel' ); ?></a></p>
        <?php if ( ! $has_key ) : ?>
            <p><a href="<?php echo esc_url( BEACEL_BASE_URL . '/' ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'No account yet? Start at beacel.com', 'beacel' ); ?></a></p>
        <?php endif; ?>
    </div>
    <?php
}

/** Without a key the chat is off: say so on the Plugins screen and the Dashboard, to people who can fix it. */
function beacel_admin_notice() {
    if ( ! current_user_can( 'manage_options' ) || beacel_valid_key( beacel_site_key() ) ) {
        return;
    }
    if ( ! function_exists( 'get_current_screen' ) ) {
        return;
    }
    $screen = get_current_screen();
    if ( ! $screen || ! in_array( $screen->id, array( 'plugins', 'dashboard' ), true ) ) {
        return;
    }
    ?>
    <div class="notice notice-warning is-dismissible">
        <p>
            <?php esc_html_e( 'Beacel is active, but the chat needs your site key. Copy it from your Beacel dashboard (Install).', 'beacel' ); ?>
            <a href="<?php echo esc_url( admin_url( 'options-general.php?page=beacel' ) ); ?>"><?php esc_html_e( 'Add it in Settings, Beacel', 'beacel' ); ?></a>
        </p>
    </div>
    <?php
}
add_action( 'admin_notices', 'beacel_admin_notice' );

function beacel_action_links( $links ) {
    array_unshift( $links, '<a href="' . esc_url( admin_url( 'options-general.php?page=beacel' ) ) . '">' . esc_html__( 'Settings', 'beacel' ) . '</a>' );
    return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), 'beacel_action_links' );
