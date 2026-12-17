// Atualiza o plugin a partir da pasta site/. Uso: node montar-plugin.js
// Gera avante-site/templates/site.php e copia css, js e assets.
const fs = require('fs'), path = require('path');
const SITE = path.join(__dirname, 'site'), PLUGIN = path.join(__dirname, 'avante-site');
const DOMINIO = 'https://avanteerp.com.br/';

let html = fs.readFileSync(path.join(SITE, 'index.html'), 'utf8');
const trocar = (de, para) => {
  if (!html.includes(de)) throw new Error('Não encontrei no index.html: ' + de);
  html = html.replace(de, () => para);
};
const versao = fs.readFileSync(path.join(PLUGIN, 'avante-site.php'), 'utf8').match(/Version:\s+(\S+)/)[1];

// Endereços: arquivos passam a sair da pasta do plugin, e o da página vem do WordPress
html = html.replaceAll(DOMINIO + 'assets/', '<?php echo esc_url( AVS_URL ); ?>assets/');
html = html.replace(/(["\s,])((?:assets|css|js)\/[\w./-]+)/g, (_, antes, arq) =>
  `${antes}<?php echo esc_url( AVS_URL ); ?>${arq}${/\.(css|js)$/.test(arq) ? '?ver=' + versao : ''}`);
trocar(`rel="canonical" href="${DOMINIO}"`, 'rel="canonical" href="<?php echo esc_url( get_permalink() ); ?>"');
trocar(`property="og:url" content="${DOMINIO}"`, 'property="og:url" content="<?php echo esc_url( get_permalink() ); ?>"');

// Ganchos do WordPress, usados por outros plugins
trocar('</head>', '<?php wp_head(); ?>\n</head>');
trocar('<body>', '<body>\n<?php wp_body_open(); ?>');
trocar('</body>', '<?php wp_footer(); ?>\n</body>');

const topo = `<?php
/**
 * Página do Avante ERP. Arquivo gerado por montar-plugin.js: edite site/index.html.
 *
 * @package AvanteSite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>`;
fs.mkdirSync(path.join(PLUGIN, 'templates'), { recursive: true });
fs.writeFileSync(path.join(PLUGIN, 'templates/site.php'), topo + html);
for (const pasta of ['css', 'js', 'assets']) fs.cpSync(path.join(SITE, pasta), path.join(PLUGIN, pasta), { recursive: true });

const vazio = "<?php\n// Silence is golden.\n";
for (const pasta of ['', 'includes', 'templates', 'css', 'js', 'assets', 'assets/img', 'assets/fontes', 'assets/marca']) {
  fs.writeFileSync(path.join(PLUGIN, pasta, 'index.php'), vazio);
}
console.log('Plugin atualizado, versão ' + versao);
