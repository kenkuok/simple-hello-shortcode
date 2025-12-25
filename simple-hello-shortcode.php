<?php
/**
 * Plugin Name: Simple Hello Shortcode
 * Plugin URI: https://github.com/kenkuok/simple-hello-shortcode
 * Description: A simple plugin that adds a [hello] shortcode to display a greeting message.
 * Version: 1.0.0
 * Author: Ken Kuok
 * Author URI: https://github.com/kenkuok
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: simple-hello-shortcode
 * Domain Path: /languages
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Display hello message shortcode
 * Usage: [hello] or [hello name="John"]
 */
function shs_hello_shortcode( $atts ) {
    $atts = shortcode_atts( array(
        'name' => 'World',
    ), $atts, 'hello' );

    $name = sanitize_text_field( $atts['name'] );
    
    return '<p class="shs-greeting">' . sprintf( 
        esc_html__( 'Hello, %s!', 'simple-hello-shortcode' ), 
        esc_html( $name ) 
    ) . '</p>';
}
add_shortcode( 'hello', 'shs_hello_shortcode' );
