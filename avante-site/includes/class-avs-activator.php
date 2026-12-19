<?php
/**
 * Ativação e atualização do plugin.
 *
 * @package AvanteSite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Cria as páginas em rascunho e avisa o que falta. Não muda a página inicial do site.
 */
class AVS_Activator {

	/** Página inicial criada pela versão 1.0.0. */
	const OPTION  = 'avs_page_id';
	const PAGES   = 'avs_pages';
	const VERSION = 'avs_version';
	const NOTICE  = 'avs_activated_notice';

	/**
	 * Cria as páginas que faltam. As que já existem não são alteradas.
	 */
	public static function activate() {
		update_option( self::VERSION, AVS_VERSION, false );

		$ids = (array) get_option( self::PAGES, array() );
		if ( empty( $ids['inicio'] ) ) {
			$ids['inicio'] = (int) get_option( self::OPTION );
		}

		foreach ( AVS_Page::pages() as $key => $title ) {
			$page = empty( $ids[ $key ] ) ? null : get_post( (int) $ids[ $key ] );
			if ( $page && 'page' === $page->post_type && 'trash' !== $page->post_status ) {
				continue;
			}
			$start = 'inicio' === $key;
			$id    = wp_insert_post(
				array(
					'post_type'      => 'page',
					'post_status'    => 'draft',
					'post_title'     => $title,
					'post_name'      => $start ? 'avante-erp' : $key,
					'post_content'   => $start ? '[' . AVS_SHORTCODE . ']' : '[' . AVS_SHORTCODE . ' pagina="' . $key . '"]',
					'comment_status' => 'closed',
					'ping_status'    => 'closed',
				)
			);
			if ( $id && ! is_wp_error( $id ) ) {
				$ids[ $key ] = (int) $id;
			}
		}

		update_option( self::PAGES, $ids, false );
		update_option( self::OPTION, (int) $ids['inicio'], false );
		set_transient( self::NOTICE, 1, 5 * MINUTE_IN_SECONDS );
	}

	/**
	 * Ao trocar os arquivos por uma versão nova, o WordPress não chama a ativação.
	 */
	public static function upgrade() {
		if ( AVS_VERSION !== get_option( self::VERSION ) && ! wp_doing_ajax() && current_user_can( 'activate_plugins' ) ) {
			self::activate();
		}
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
			'<div class="notice notice-success is-dismissible"><p><strong>Avante ERP - Site:</strong> as páginas novas foram criadas em rascunho e o site atual não mudou. <a href="%1$s">Ver prévia</a>. Para colocar no ar: <a href="%2$s">publique as páginas</a> e escolha "Avante ERP" como página inicial em <a href="%3$s">Configurações &rsaquo; Leitura</a>.</p></div>',
			esc_url( get_preview_post_link( $id ) ),
			esc_url( admin_url( 'edit.php?post_type=page&post_status=draft' ) ),
			esc_url( admin_url( 'options-reading.php' ) )
		);
	}
}
