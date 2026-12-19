// Atualiza o plugin a partir da pasta site/. Uso: node montar-plugin.js
// Cada página de site/ vira um template do plugin; css, js e assets são copiados.
const fs = require('fs'), path = require('path');
const SITE = path.join(__dirname, 'site'), PLUGIN = path.join(__dirname, 'avante-site');
const DOMINIO = 'https://avanteerp.com.br/';
const versao = fs.readFileSync(path.join(PLUGIN, 'avante-site.php'), 'utf8').match(/Version:\s+(\S+)/)[1];

const arquivos = fs.readdirSync(SITE).filter(f => f.endsWith('.html')).sort((a, b) => (b === 'index.html') - (a === 'index.html') || a.localeCompare(b));
const chave = f => f === 'index.html' ? 'inicio' : f.replace('.html', '');
const url = f => `<?php echo esc_url( AVS_Page::url( '${chave(f)}' ) ); ?>`;

const topo = `<?php
/**
 * Página do Avante ERP. Arquivo gerado por montar-plugin.js: edite a pasta site/.
 *
 * @package AvanteSite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>`;

const converter = arquivo => {
  let html = fs.readFileSync(path.join(SITE, arquivo), 'utf8');
  const trocar = (de, para) => {
    if (!html.includes(de)) throw new Error(`Não encontrei em ${arquivo}: ${de}`);
    html = html.replace(de, () => para);
  };
  const aqui = DOMINIO + (arquivo === 'index.html' ? '' : arquivo);
  trocar(`rel="canonical" href="${aqui}"`, 'rel="canonical" href="<?php echo esc_url( get_permalink() ); ?>"');
  trocar(`property="og:url" content="${aqui}"`, 'property="og:url" content="<?php echo esc_url( get_permalink() ); ?>"');

  // O link do blog só aparece quando a página do blog pode ser vista
  if (!arquivo.startsWith('blog')) html = html.replace(/<a href="blog\.html"[^>]*>Blog<\/a>/g, a => `<?php if ( AVS_Page::has( 'blog' ) ) : ?>${a}<?php endif; ?>`);

  // Endereços: arquivos saem da pasta do plugin, e os das páginas vêm do WordPress
  html = html.replaceAll(DOMINIO + 'assets/', '<?php echo esc_url( AVS_URL ); ?>assets/');
  html = html.replace(/(["\s,])((?:assets|css|js)\/[\w./-]+)/g, (_, antes, arq) =>
    `${antes}<?php echo esc_url( AVS_URL ); ?>${arq}${/\.(css|js)$/.test(arq) ? '?ver=' + versao : ''}`);
  html = html.replace(/(href="|"item":"https:\/\/avanteerp\.com\.br\/)([\w-]+\.html)?(?=["#])/g, (tudo, antes, f) => {
    if (antes === 'href="') return f ? antes + url(f) : tudo;
    return '"item":"' + url(f || 'index.html');
  });
  const sobrou = html.match(/["/][\w-]+\.html/);
  if (sobrou) throw new Error(`Link sem converter em ${arquivo}: ${sobrou[0]}`);

  // Ganchos do WordPress, usados por outros plugins
  trocar('</head>', '<?php wp_head(); ?>\n</head>');
  trocar('<body>', '<body>\n<?php wp_body_open(); ?>');
  trocar('</body>', '<?php wp_footer(); ?>\n</body>');
  return topo + html;
};

// Títulos no painel do WordPress: o nome no menu ou, nos textos do blog, o título do texto
const { funcoes } = require('./site/fontes/funcoes.js'), { textos } = require('./site/fontes/blog.js');
const titulos = { 'index.html': 'Avante ERP', 'recursos.html': 'Recursos', 'financeiro.html': 'Financeiro', 'blog.html': 'Blog do Avante' };
Object.values(funcoes).forEach(f => { titulos[f.arquivo] = f.menu; });
textos.forEach(t => { titulos[t.arquivo] = t.titulo; });

const modelos = path.join(PLUGIN, 'templates');
fs.mkdirSync(modelos, { recursive: true });
fs.readdirSync(modelos).forEach(f => fs.unlinkSync(path.join(modelos, f)));
for (const f of arquivos) {
  if (!titulos[f]) throw new Error('Página sem título: ' + f);
  fs.writeFileSync(path.join(modelos, chave(f) + '.php'), converter(f));
}
fs.writeFileSync(path.join(PLUGIN, 'includes/pages.php'), `<?php
/**
 * Páginas do site. Arquivo gerado por montar-plugin.js.
 *
 * @package AvanteSite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
${arquivos.map(f => `\t'${chave(f)}' => '${titulos[f].replace(/'/g, "\\'")}',`).join('\n')}
);
`);
for (const pasta of ['css', 'js', 'assets']) fs.cpSync(path.join(SITE, pasta), path.join(PLUGIN, pasta), { recursive: true });

const vazio = "<?php\n// Silence is golden.\n";
for (const pasta of ['', 'includes', 'templates', 'css', 'js', 'assets', 'assets/img', 'assets/fontes', 'assets/marca']) {
  fs.writeFileSync(path.join(PLUGIN, pasta, 'index.php'), vazio);
}
console.log(`Plugin atualizado, versão ${versao}, ${arquivos.length} páginas`);
