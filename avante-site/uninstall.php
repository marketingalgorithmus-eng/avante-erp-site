<?php
/**
 * Desinstalação: remove só a configuração do plugin. As páginas criadas são mantidas.
 *
 * @package AvanteSite
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'avs_page_id' );
delete_option( 'avs_pages' );
delete_option( 'avs_version' );
delete_transient( 'avs_activated_notice' );
