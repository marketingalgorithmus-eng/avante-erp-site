<?php
/**
 * Desinstalação: remove só a configuração do plugin. A página criada é mantida.
 *
 * @package AvanteSite
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'avs_page_id' );
delete_transient( 'avs_activated_notice' );
