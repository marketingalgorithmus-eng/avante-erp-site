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
		return AVS_PATH . 'templates/site.php';
	}
}
