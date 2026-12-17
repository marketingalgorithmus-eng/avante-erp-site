<?php
/**
 * Ativação do plugin.
 *
 * @package AvanteSite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Cria a página em rascunho e avisa o que falta. Não muda a página inicial do site.
 */
class AVS_Activator {

	const OPTION = 'avs_page_id';
	const NOTICE = 'avs_activated_notice';

	/**
	 * Cria a página com o shortcode, se ainda não existir.
	 */
	public static function activate() {
		$page = get_post( (int) get_option( self::OPTION ) );
		if ( ! $page || 'page' !== $page->post_type || 'trash' === $page->post_status ) {
			$id = wp_insert_post(
				array(
					'post_type'      => 'page',
					'post_status'    => 'draft',
					'post_title'     => 'Avante ERP',
					'post_content'   => '[' . AVS_SHORTCODE . ']',
					'comment_status' => 'closed',
					'ping_status'    => 'closed',
				)
			);
			if ( $id && ! is_wp_error( $id ) ) {
				update_option( self::OPTION, (int) $id, false );
			}
		}
		set_transient( self::NOTICE, 1, 5 * MINUTE_IN_SECONDS );
	}

	/**
	 * Aviso com os próximos passos, mostrado uma vez depois da ativação.
	 */
	public static function notice() {
		if ( ! current_user_can( 'activate_plugins' ) || ! get_transient( self::NOTICE ) ) {
			return;
		}
		delete_transient( self::NOTICE );
		$id = (int) get_option( self::OPTION );
		if ( ! $id || ! get_post( $id ) ) {
			return;
		}
		printf(
			'<div class="notice notice-success is-dismissible"><p><strong>Avante ERP - Site:</strong> a página foi criada em rascunho e o site atual não mudou. <a href="%1$s">Ver prévia</a>. Para colocar no ar: <a href="%2$s">publique a página</a> e escolha-a como página inicial em <a href="%3$s">Configurações &rsaquo; Leitura</a>.</p></div>',
			esc_url( get_preview_post_link( $id ) ),
			esc_url( get_edit_post_link( $id ) ),
			esc_url( admin_url( 'options-reading.php' ) )
		);
	}
}
