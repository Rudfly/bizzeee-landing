<?php
/**
 * Plugin Name: Bizzeee Landing
 * Plugin URI: https://bizzeee.com
 * Description: Standalone Landing Page fuer bizzeee.com - ersetzt die Elementor-Startseite.
 * Version: 1.0.0
 * Author: Bizzeee
 * Author URI: https://bizzeee.com
 * Text Domain: bizzeee-landing
 * Requires at least: 5.8
 * Requires PHP: 7.4
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'BZL_VERSION', '1.0.0' );
define( 'BZL_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'BZL_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

/**
 * Homepage abfangen - laeuft vor Urlaubsmagnet (wp Hook, Priority -1)
 * Urlaubsmagnet nutzt: add_action( 'wp', 'um_intercept_homepage', 0 )
 * Wir nutzen Priority -1 um davor zu sein.
 *
 * NUR die exakte Root-URL wird abgefangen - basierend auf REQUEST_URI,
 * nicht auf is_front_page()/is_home() da diese in bestimmten
 * Konfigurationen auch fuer andere Seiten true zurueckgeben koennen.
 */
add_action( 'wp', 'bzl_intercept_homepage', -1 );

function bzl_intercept_homepage() {
    if ( is_admin() || wp_doing_ajax() ) {
        return;
    }

    $request_uri = isset( $_SERVER['REQUEST_URI'] ) ? $_SERVER['REQUEST_URI'] : '';
    $path = trim( parse_url( $request_uri, PHP_URL_PATH ), '/' );

    // Home-Pfad entfernen falls WordPress in einem Unterverzeichnis laeuft
    $home_path = trim( parse_url( home_url(), PHP_URL_PATH ), '/' );
    if ( ! empty( $home_path ) ) {
        if ( $path === $home_path ) {
            $path = '';
        } else {
            return; // Hat einen Sub-Pfad -> nicht die Startseite
        }
    }

    // NUR die exakte Startseite abfangen (leerer Pfad)
    if ( $path === '' ) {
        include BZL_PLUGIN_DIR . 'public/views/landing-page.php';
        exit;
    }
}
