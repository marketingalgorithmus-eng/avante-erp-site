<?php
/**
 * Plugin Name:       Avante ERP - Site
 * Plugin URI:        https://avanteerp.com.br/
 * Description:       Site do Avante ERP, isolado do tema. Cria as páginas em rascunho; cada uma usa o shortcode [avante_site].
 * Version:           1.1.0
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            Algorithmus
 * Author URI:        https://algorithmusweb.com.br/
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       avante-site
 *
 * @package AvanteSite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'AVS_VERSION', '1.1.0' );
define( 'AVS_FILE', __FILE__ );
define( 'AVS_PATH', plugin_dir_path( __FILE__ ) );
define( 'AVS_URL', plugin_dir_url( __FILE__ ) );
define( 'AVS_SHORTCODE', 'avante_site' );

require_once AVS_PATH . 'includes/class-avs-page.php';
require_once AVS_PATH . 'includes/class-avs-activator.php';

register_activation_hook( __FILE__, array( 'AVS_Activator', 'activate' ) );

add_action( 'plugins_loaded', array( 'AVS_Page', 'init' ) );
add_action( 'admin_init', array( 'AVS_Activator', 'upgrade' ) );
add_action( 'admin_notices', array( 'AVS_Activator', 'notice' ) );
