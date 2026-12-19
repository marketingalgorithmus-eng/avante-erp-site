<?php
/**
 * Mostra o site em tela cheia nas páginas que têm o shortcode.
 *
 * @package AvanteSite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Página do Avante, sem cabeçalho, rodapé nem estilos do tema.
 */
class AVS_Page {

	/**
	 * Hooks.
	 */
	public static function init() {
		// O shortcode só marca a página: quem desenha é o template.
		add_shortcode( AVS_SHORTCODE, '__return_empty_string' );
		add_action( 'wp', array( __CLASS__, 'prepare' ) );
		add_filter( 'template_include', array( __CLASS__, 'template' ), 9999 );
	}

	/**
	 * Páginas do site: nome do arquivo em templates/ e título.
	 *
	 * @return string[]
	 */
	public static function pages() {
		static $pages = null;
		if ( null === $pages ) {
			$pages = require AVS_PATH . 'includes/pages.php';
		}
		return $pages;
	}

	/**
	 * Página do WordPress que mostra este template, se a pessoa puder vê-la.
	 *
	 * @param string $key Nome do template.
	 * @return WP_Post|null
	 */
	private static function post( $key ) {
		static $posts = null;
		if ( null === $posts ) {
			$posts = array();
			$ids   = array_filter( array_map( 'intval', (array) get_option( AVS_Activator::PAGES, array() ) ) );
			$found = $ids ? get_posts(
				array(
					'post_type'   => 'page',
					'post_status' => array( 'publish', 'draft', 'pending', 'future', 'private' ),
					'include'     => array_values( $ids ),
				)
			) : array();
			foreach ( $found as $page ) {
				if ( 'publish' === $page->post_status || current_user_can( 'edit_post', $page->ID ) ) {
					$posts[ array_search( $page->ID, $ids, true ) ] = $page;
				}
			}
		}
		return isset( $posts[ $key ] ) ? $posts[ $key ] : null;
	}

	/**
	 * A página já pode ser vista por quem está no site?
	 *
	 * @param string $key Nome do template.
	 * @return bool
	 */
	public static function has( $key ) {
		return null !== self::post( $key );
	}

	/**
	 * Endereço de uma página do site. Rascunhos abrem em prévia para quem pode editar.
	 *
	 * @param string $key Nome do template.
	 * @return string
	 */
	public static function url( $key ) {
		$page = self::post( $key );
		if ( ! $page ) {
			return home_url( '/' );
		}
		return 'publish' === $page->post_status ? get_permalink( $page ) : get_preview_post_link( $page );
	}

	/**
	 * Template pedido no shortcode da página atual.
	 *
	 * @return string
	 */
	private static function current() {
		preg_match_all( '/' . get_shortcode_regex( array( AVS_SHORTCODE ) ) . '/', get_queried_object()->post_content, $found );
		$atts = isset( $found[3][0] ) ? shortcode_parse_atts( $found[3][0] ) : array();
		$key  = is_array( $atts ) && isset( $atts['pagina'] ) ? $atts['pagina'] : 'inicio';
		return array_key_exists( $key, self::pages() ) ? $key : 'inicio';
	}

	/**
	 * A requisição atual é de uma página com o shortcode?
	 *
	 * @return bool
	 */
	public static function is_request() {
		if ( ! is_page() ) {
			return false;
		}
		$post = get_queried_object();
		return $post instanceof WP_Post
			&& has_shortcode( $post->post_content, AVS_SHORTCODE )
			&& ! post_password_required( $post );
	}

	/**
	 * Evita que o tema e o WordPress mudem a aparência ou repitam informações da página.
	 */
	public static function prepare() {
		if ( ! self::is_request() ) {
			return;
		}
		// O template já traz título, endereço canônico e dados para buscadores.
		remove_action( 'wp_head', '_wp_render_title_tag', 1 );
		remove_action( 'wp_head', 'rel_canonical' );
		remove_action( 'wp_head', 'wp_custom_css_cb', 101 );
		remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
		remove_action( 'wp_print_styles', 'print_emoji_styles' );
		remove_action( 'wp_enqueue_scripts', 'wp_enqueue_emoji_styles' );

		// A barra do painel cobriria o menu do site.
		add_filter( 'show_admin_bar', '__return_false' );

		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'dequeue' ), 9999 );
		add_action( 'wp_print_styles', array( __CLASS__, 'dequeue' ), 9999 );
		add_action( 'wp_print_footer_scripts', array( __CLASS__, 'dequeue' ), 0 );
		add_action( 'wp_print_scripts', array( __CLASS__, 'dequeue' ), 9999 );
	}

	/**
	 * Tira da página os estilos e scripts do tema e os estilos de blocos.
	 * Os de outros plugins, como os de métricas, continuam.
	 */
	public static function dequeue() {
		$roots = array_unique( array( get_stylesheet_directory_uri(), get_template_directory_uri() ) );

		foreach ( array( wp_styles(), wp_scripts() ) as $deps ) {
			foreach ( (array) $deps->queue as $handle ) {
				$src = isset( $deps->registered[ $handle ] ) ? (string) $deps->registered[ $handle ]->src : '';
				foreach ( $roots as $root ) {
					if ( '' !== $src && 0 === strpos( $src, $root ) ) {
						$deps->dequeue( $handle );
					}
				}
			}
		}

		/**
		 * Outros estilos a tirar da página.
		 *
		 * @param string[] $handles Handles de estilos.
		 */
		$extra = apply_filters( 'avs_dequeue_styles', array( 'global-styles', 'classic-theme-styles', 'wp-block-library', 'wp-block-library-theme', 'core-block-supports' ) );
		foreach ( (array) $extra as $handle ) {
			wp_dequeue_style( $handle );
		}
	}

	/**
	 * Troca o template do tema pelo do plugin.
	 *
	 * @param string $template Template escolhido pelo WordPress.
	 * @return string
	 */
	public static function template( $template ) {
		if ( ! self::is_request() ) {
			return $template;
		}
		// Temas de blocos acrescentam estes itens só depois de escolher o template.
		remove_action( 'wp_head', '_block_template_render_title_tag', 1 );
		remove_action( 'wp_head', '_block_template_viewport_meta_tag', 0 );
		remove_action( 'wp_enqueue_scripts', 'wp_enqueue_block_template_skip_link' );
		remove_action( 'wp_footer', 'the_block_template_skip_link' );
		return AVS_PATH . 'templates/' . self::current() . '.php';
	}
}
