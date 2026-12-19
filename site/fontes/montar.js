// Monta as páginas do site. Uso, na pasta do projeto: node fontes/montar.js
// Menu e rodapé são os mesmos em todas; o resto do index.html é editado direto nele.
const fs = require('fs'), path = require('path');
const RAIZ = path.join(__dirname, '..'), U = 'https://avanteerp.com.br/';
const ler = f => fs.readFileSync(path.join(RAIZ, f), 'utf8');
const gravar = (f, t) => fs.writeFileSync(path.join(RAIZ, f), t);
const { textos, capa } = require('./blog.js');
const { icones, grupos, funcoes } = require('./funcoes.js');
const medidas = require('./medidas.json');

const ZAP = 'https://wa.me/5549920033448?text=Ol%C3%A1%21%20Quero%20conhecer%20o%20Avante%20ERP.';
const ENTRAR = 'https://app.avanteerp.com.br/log-in';
const MARCA = '<svg viewBox="0 0 40 32" aria-hidden="true"><path class="marca-azul" d="M15.6 2h7.6c1.2 0 2.2.6 2.8 1.7L39.4 29.1c.2.5-.1.9-.6.9H28.4c-1.4 0-2.6-.8-3.2-2L14.9 3.1c-.2-.5.1-1.1.7-1.1Z"/><path class="marca-clara" d="M10.6 13.7h8.6L11.9 28.2c-.6 1.1-1.7 1.8-3 1.8H.9c-.5 0-.8-.5-.5-.9l8.3-14.1c.4-.8 1.1-1.3 1.9-1.3Z"/></svg>';
const NOME = '<span class="marca-nome" aria-hidden="true">vante</span><span class="marca-erp" aria-hidden="true">ERP</span>';
const zap = (cls, id = '') => `<a class="botao ${cls}"${id && ` id="${id}"`} href="${ZAP}" target="_blank" rel="noopener"><svg aria-hidden="true"><use href="#conversa"/></svg>Chamar no WhatsApp</a>`;

const DESENHOS = `<svg class="guardado" aria-hidden="true" focusable="false">
  <symbol id="forma-direita" viewBox="14.5 1.5 25.5 29"><path d="M15.6 2h7.6c1.2 0 2.2.6 2.8 1.7L39.4 29.1c.2.5-.1.9-.6.9H28.4c-1.4 0-2.6-.8-3.2-2L14.9 3.1c-.2-.5.1-1.1.7-1.1Z"/></symbol>
  <symbol id="forma-esquerda" viewBox="0 13.2 19.7 17.3"><path d="M10.6 13.7h8.6L11.9 28.2c-.6 1.1-1.7 1.8-3 1.8H.9c-.5 0-.8-.5-.5-.9l8.3-14.1c.4-.8 1.1-1.3 1.9-1.3Z"/></symbol>
  <symbol id="conversa" viewBox="0 0 48 48"><path d="M7 8h34v24H22l-10 9v-9H7zM14 17h20M14 24h12"/></symbol>
</svg>`;

const icone = k => `<svg class="icone" viewBox="0 0 24 24" aria-hidden="true">${icones[k]}</svg>`;
const CORES = ['azul', 'ambar', 'verde', 'violeta'];
const listaFuncoes = (chaves, pagina, comIcone) => chaves.map(k => `<li><a href="${funcoes[k].arquivo}"${k === pagina ? ' aria-current="page"' : ''}>${comIcone ? icone(k) : ''}${funcoes[k].menu}</a></li>`).join('');

const menu = pagina => {
  const aqui = p => p === pagina ? ' aria-current="page"' : '';
  const casa = pagina === 'inicio' ? '' : 'index.html';
  return `<header class="topo">
  <div class="largura topo-linha">
    <a class="marca" href="${casa || '#conteudo'}" aria-label="Avante ERP, início">
      ${MARCA}
      ${NOME}
    </a>
    <button class="menu-abrir" type="button" aria-expanded="false" aria-controls="menu">Menu</button>
    <nav class="menu" id="menu" aria-label="Principal">
      <div class="menu-grupo">
        <button type="button" aria-expanded="false" aria-controls="menu-recursos">Recursos<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 9l7 7 7-7"/></svg></button>
        <div class="menu-painel" id="menu-recursos">
          <div class="menu-largura">
            ${grupos.map(([nome, chaves], i) => `<div class="menu-coluna ${CORES[i]}"><p>${nome}</p><ul>${listaFuncoes(chaves, pagina, true)}</ul>${i === 0 ? '<svg class="menu-forma" aria-hidden="true"><use href="#forma-direita"/></svg>' : i === 3 ? '<svg class="menu-forma" aria-hidden="true"><use href="#forma-esquerda"/></svg>' : ''}</div>`).join('\n            ')}
            <a class="menu-destaque" href="financeiro.html"${aqui('financeiro')}><b>O financeiro completo</b><span>Do vencimento da conta ao resultado do mês.</span><svg viewBox="0 0 220 90" aria-hidden="true"><path d="M4 70L45 52 82 60 124 34 162 42 216 8"/></svg></a>
            <a class="menu-todos" href="recursos.html"${aqui('recursos')}>Ver todos os recursos</a>
          </div>
        </div>
      </div>
      <a href="financeiro.html"${aqui('financeiro')}>Financeiro</a>
      <a href="blog.html"${aqui('blog')}>Blog</a>
      <a href="${casa && !['blog', 'recursos'].includes(pagina) ? '' : casa}#duvidas">Dúvidas</a>
      <a href="${ENTRAR}">Entrar no sistema</a>
      ${zap('botao-azul menu-zap').replace('Chamar no WhatsApp', 'WhatsApp')}
    </nav>
  </div>
</header>`;
};

const rodape = pagina => {
  const casa = pagina === 'inicio' ? '' : 'index.html';
  return `<footer class="rodape">
  <div class="largura rodape-grade">
    <div>
      <span class="marca">${MARCA}${NOME}</span>
      <p>ERP e ponto de venda na nuvem, desenvolvido pela <a href="https://algorithmusweb.com.br/" target="_blank" rel="noopener">Algorithmus</a>.</p>
    </div>
    <nav class="rodape-links" aria-label="Rodapé">
      ${grupos.map(([nome, chaves]) => `<div><h2>${nome}</h2>${chaves.map(k => `<a href="${funcoes[k].arquivo}">${funcoes[k].menu}</a>`).join('')}</div>`).join('\n      ')}
      <div><h2>Avante</h2><a href="recursos.html">Todos os recursos</a><a href="financeiro.html">Financeiro completo</a><a href="blog.html">Blog</a><a href="${casa && !['blog', 'recursos'].includes(pagina) ? '' : casa}#duvidas">Dúvidas</a><a href="${ENTRAR}">Entrar no sistema</a></div>
    </nav>
  </div>
</footer>`;
};

// Cada palavra em um span, para subir ou acender em sequência
const sobe = t => t.split(' ').map((p, i) => `<span class="sobe"><span style="--i:${i}">${p}</span></span>`).join(' ');
const acende = t => t.split(' ').map((p, i) => `<span style="--i:${i}">${p}</span>`).join(' ');
const NOMES = Object.values(funcoes).map(f => `<tspan>${f.menu}</tspan>`).join('<tspan>  /  </tspan>');
const faixa = `<div class="faixa" aria-hidden="true"><svg viewBox="0 0 1440 280"><path id="onda" d="M-80 150C160 20 400 40 640 130S1180 250 1520 80"/><text dy="13"><textPath href="#onda" startOffset="40">${NOMES}</textPath></text></svg></div>`;

const final = (titulo, texto) => `  <section class="final" aria-labelledby="titulo-final">
    <svg class="final-logo" aria-hidden="true" viewBox="0 0 40 32"><use class="cheia" href="#forma-esquerda" x="0" y="13.2" width="19.7" height="17.3"/><use class="linha" href="#forma-direita" x="14.5" y="1.5" width="25.5" height="29"/></svg>
    <div class="largura">
      <h2 id="titulo-final">${titulo}</h2>
      <p>${texto}</p>
      ${zap('botao-claro', 'zap-final')}
    </div>
  </section>`;

const inteira = ({ arquivo, pagina, titulo, descricao, corpo, tipo = 'website', rascunho, dados = [] }) => gravar(arquivo, `<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>${titulo}</title>
  <meta name="description" content="${descricao}">${rascunho ? '\n  <meta name="robots" content="noindex">' : ''}
  <link rel="canonical" href="${U}${arquivo}">
  <meta name="theme-color" content="#f1f0eb">
  <meta property="og:type" content="${tipo}">
  <meta property="og:locale" content="pt_BR">
  <meta property="og:title" content="${titulo}">
  <meta property="og:description" content="${descricao}">
  <meta property="og:url" content="${U}${arquivo}">
  <meta property="og:image" content="${U}assets/img/compartilhar.jpg">
  <meta name="twitter:card" content="summary_large_image">
  <link rel="icon" href="assets/marca/avante-v3-mark.svg" type="image/svg+xml">
  <link rel="preload" href="assets/fontes/dm-sans-bold.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="preload" href="assets/fontes/dm-sans-regular.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="stylesheet" href="css/paleta.css">
  <link rel="stylesheet" href="css/site.css">
  <link rel="stylesheet" href="css/paginas.css">
  <link rel="stylesheet" href="css/movimento.css">
${dados.map(d => `  <script type="application/ld+json">${JSON.stringify({ '@context': 'https://schema.org', ...d }).replace(/</g, '\\u003c')}</script>\n`).join('')}  <script>document.documentElement.classList.add('js')</script>
  <script src="js/site.js" defer></script>
  <script src="js/paginas.js" defer></script>
</head>
<body>
<a class="pular" href="#conteudo">Ir para o conteúdo</a>

${DESENHOS}

${menu(pagina)}

<main id="conteudo">
${corpo}
</main>

${rodape(pagina)}

${zap('botao-azul zap-fixo')}
</body>
</html>
`);

/* Página inicial: só o menu, o rodapé e os links dos quadros */
let h = ler('index.html');
h = h.replace(/<header class="topo">[\s\S]*?<\/header>/, () => menu('inicio')).replace(/<footer class="rodape">[\s\S]*?<\/footer>/, () => rodape('inicio'));
h = h.replace(/<a class="quadro-link"[^>]*>[^<]*<\/a>/g, '');
const link = (k, texto) => `<a class="quadro-link" href="${funcoes[k].arquivo}">${texto}</a>`;
const LINKS = [['contas', 'contas', 'contas', 'Ver contas a pagar e a receber'], ['fluxo', 'fluxo', 'fluxo', 'Ver o fluxo de caixa'], ['conciliacao', 'conciliacao', 'conciliacao', 'Ver a conciliação bancária'], ['cartoes', 'bancos', 'cartoes', 'Ver maquininhas e cartões'], ['resultado', 'resultado', 'resultado', 'Ver o resultado do mês']];
for (const [quadro, , k, texto] of LINKS) h = h.replace(new RegExp(`(quadro quadro-${quadro}">.*?<div class="quadro-texto">.*?)</div>`), (_, a) => `${a}${link(k, texto)}</div>`);
h = h.replace(/<a class="area-link"[^>]*>[^<]*<\/a>/g, '');
for (const [area, arquivo, texto] of [['vendas', funcoes.pdv.arquivo, 'Conhecer o PDV'], ['orcamentos', funcoes.orcamento.arquivo, 'Conhecer os orçamentos'], ['estoque', funcoes.estoque.arquivo, 'Conhecer o controle de estoque'], ['financeiro', 'financeiro.html', 'Conhecer o financeiro'], ['relatorios', funcoes.relatorios.arquivo, 'Conhecer os relatórios']]) h = h.replace(new RegExp(`(id="area-${area}"><h3>.*?</p>)`), (_, a) => `${a}<a class="area-link" href="${arquivo}">${texto}</a>`);
h = h.replace(/  <div class="faixa"[\s\S]*?<\/svg><\/div>\n\n/, '').replace('  <section class="acesso"', () => `  ${faixa}\n\n  <section class="acesso"`);
gravar('index.html', h);
let fin = ler('fontes/financeiro.html').replace(/<h1>(.*?)<\/h1>/, (_, t) => `<h1>${sobe(t)}</h1>`);
for (const [, id, k, texto] of LINKS) fin = fin.replace(new RegExp(`(id="${id}"[\\s\\S]*?)(\\n      </div>)`), (_, a, b) => `${a}\n        ${link(k, texto)}${b}`);

inteira({ arquivo: 'financeiro.html', pagina: 'financeiro', titulo: 'Financeiro do Avante ERP: contas, fluxo de caixa e conciliação', descricao: 'Contas a pagar e a receber, fluxo de caixa, conciliação bancária, cartões, centros de custo e resultado do mês no Avante ERP, da Algorithmus.',
  corpo: fin + final('Traga as contas da sua empresa para a conversa', 'Conte pelo WhatsApp como você cuida do financeiro hoje. Mostramos como fica no Avante e montamos uma proposta.') });

/* Uma página por função */
const trilha = itens => ({ '@type': 'BreadcrumbList', itemListElement: itens.map(([name, f], i) => ({ '@type': 'ListItem', position: i + 1, name, item: U + f })) });
const foto = (t, jeito, primeira) => {
  const nome = t.pdv ? t.nome : t.nome.startsWith('d-') ? 'janela-' + t.nome.slice(2) : 'tela-' + t.nome;
  const [w, h] = t.pdv ? [1440, 960] : medidas[nome], gr = medidas[nome + '-grande'];
  const [menor, conjunto] = t.pdv ? [nome + '-1440', `assets/img/${nome}-1440.webp 1440w, assets/img/${nome}-2160.webp 2160w`] : [nome, gr ? `assets/img/${nome}.webp ${w}w, assets/img/${nome}-grande.webp ${gr[0]}w` : ''];
  const cel = t.pdv || medidas[nome + '-celular'];
  const tam = jeito === 'cheia' ? '(max-width: 1247px) 94vw, 1200px' : '(max-width: 1023px) 94vw, 700px';
  return `<picture class="foto foto-${jeito}${cel ? ' tem-celular' : ''}${nome.startsWith('janela') && !t.corte ? ' foto-janela' : ''}${t.corte ? ' foto-corte' : ''}${h > w ? ' foto-alta' : ''}">${cel ? `<source media="(max-width: 719px)" srcset="assets/img/${nome}-celular.webp">` : ''}<img src="assets/img/${menor}.webp"${conjunto ? ` srcset="${conjunto}" sizes="${tam}"` : ''} width="${w}" height="${h}" ${primeira ? 'fetchpriority="high"' : 'loading="lazy"'} alt="${t.alt}"></picture>`;
};
// As demonstrações vêm da página do financeiro; só a do preço é própria
const bruto = ler('fontes/financeiro.html'), pega = (a, b) => { const i = bruto.indexOf(a); return bruto.slice(i, bruto.indexOf(b, i)); };
const DEMOS = {
  baixas: pega('<div class="folha baixas"', '\n    </div>\n  </section>'),
  periodo: pega('<div class="folha grafico periodo">', '\n      </div>\n    </div>\n  </section>'),
  conferir: `<div class="quadro-peca pares conferir">${pega('<div class="par aberto">', '\n      </div>\n    </div>\n  </section>')}</div><p class="conferidos" role="status"><b>0 de 3</b> movimentos conferidos</p>`,
  escada: pega('<div class="folha escada">', '<div class="folha centros">').trim(),
  preco: `<div class="folha preco">
          <label for="custo">Custo do produto <output id="custo-v">R$ 40,00</output></label><input type="range" id="custo" min="5" max="200" step="1" value="40">
          <label for="acrescimo">Acréscimo <output id="acrescimo-v">80%</output></label><input type="range" id="acrescimo" min="0" max="200" step="5" value="80">
          <div class="etiqueta" role="status"><span>Preço de venda</span><b id="preco-v">R$ 72,00</b></div>
          <p class="preco-conta"><span>Lucro por unidade <b id="lucro-v">R$ 32,00</b></span><span>Margem <b id="margem-v">44,4%</b></span></p>
        </div>`
};
DEMOS.baixas = DEMOS.baixas.trim();
const bloco = {
  tela: b => b.lado === 'cheia'
    ? `<section class="fn-cheia ${b.cor}"><div class="largura"><div class="fn-cabeca"><h2>${b.h2}</h2><p>${b.texto}</p></div>${foto(b.tela, 'cheia')}</div></section>`
    : `<section class="fn-lado ${b.cor} ${b.lado}"><div class="largura fn-lado-grade"><div><h2>${b.h2}</h2><p>${b.texto}</p></div>${foto(b.tela, 'meia')}</div></section>`,
  demo: b => `<section class="fn-lado ${b.cor} dir"><div class="largura fn-lado-grade"><div><h2>${b.h2}</h2><p>${b.texto}</p></div><div class="fn-demo">${DEMOS[b.demo]}</div></div></section>`,
  passos: b => `<section class="fn-passos"><div class="largura"><h2>${b.h2}</h2><ol>${b.passos.map(([t, d]) => `<li><h3>${t}</h3><p>${d}</p></li>`).join('')}</ol></div></section>`,
  frase: b => `<section class="fn-frase"><div class="largura"><h2>${acende(b.h2)}</h2><p>${b.texto}</p></div></section>`,
  lista: b => `<section class="fn-lista"><div class="largura"><h2>${b.h2}</h2><ul>${b.itens.map(x => `<li>${x}</li>`).join('')}</ul></div></section>`
};
const grupoDe = k => grupos.find(([, c]) => c.includes(k))[0];
const JEITO = { lado: 'quadra', baixo: 'linha', demo: 'fileira' };
for (const [k, f] of Object.entries(funcoes)) {
  const abre = `<nav class="trilha" aria-label="Você está em"><a href="recursos.html">Recursos</a><span>${grupoDe(k)}</span></nav><h1>${sobe(f.h1)}</h1><p>${f.lead}</p>${zap(f.cor === 'azul' ? 'botao-claro' : 'botao-azul', 'zap-abertura')}`;
  const peca = f.topo === 'demo' ? `<div class="fn-demo">${DEMOS[f.demo]}</div>` : foto(f.tela, f.topo === 'baixo' ? 'cheia' : 'meia', true);
  inteira({ arquivo: f.arquivo, pagina: k, titulo: f.titulo, descricao: f.descricao,
    dados: [trilha([['Início', ''], ['Recursos', 'recursos.html'], [f.menu, f.arquivo]]), { '@type': 'FAQPage', mainEntity: f.duvidas.map(([name, text]) => ({ '@type': 'Question', name, acceptedAnswer: { '@type': 'Answer', text } })) }],
    corpo: `  <section class="fn-abre fn-${f.topo} ${f.cor}"><div class="largura fn-abre-grade"><div class="fn-abre-texto">${abre}</div>${peca}</div></section>
  <section class="fn-pontos ${JEITO[f.topo]}"><div class="largura"><h2>${f.pontosTitulo}</h2><dl>${f.pontos.map(([t, d]) => `<div><dt>${t}</dt><dd>${d}</dd></div>`).join('')}</dl></div></section>
  ${f.blocos.map(b => bloco[b.tipo](b)).join('\n  ')}
  <section class="duvidas" id="duvidas" aria-labelledby="titulo-duvidas"><div class="largura duvidas-grade"><h2 id="titulo-duvidas">Dúvidas comuns</h2><div>${f.duvidas.map(([p, r]) => `<details><summary>${p}<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 9l7 7 7-7"/></svg></summary><p>${r}</p></details>`).join('')}</div></div></section>
  <section class="fn-veja" aria-labelledby="titulo-veja"><div class="largura"><h2 id="titulo-veja">Funciona junto com</h2><ul>${f.veja.map(v => `<li><a href="${funcoes[v].arquivo}">${icone(v)}<b>${funcoes[v].menu}</b><span>${funcoes[v].h1}</span></a></li>`).join('')}</ul></div></section>
${final('Veja com a rotina da sua empresa', 'Conte pelo WhatsApp como você trabalha hoje. Mostramos como fica no Avante e montamos uma proposta.')}` });
}
inteira({ arquivo: 'recursos.html', pagina: 'recursos', titulo: 'Recursos do Avante ERP: vendas, estoque, financeiro e gestão', descricao: 'Conheça os recursos do Avante ERP: PDV, orçamentos, controle de estoque, produção, financeiro, relatórios, automações e permissões.',
  dados: [trilha([['Início', ''], ['Recursos', 'recursos.html']])],
  corpo: `  <section class="rec-abre"><div class="largura"><h1>${sobe('O que o Avante faz pela sua empresa')}</h1><p>Do balcão ao resultado do mês. Escolha por onde quer começar.</p></div></section>
  <section class="rec-grupos" aria-label="Recursos por área"><div class="largura">${grupos.map(([nome, chaves], i) => `<div class="rec-grupo ${CORES[i]}"><div><h2>${nome}</h2>${nome === 'Financeiro' ? '<a href="financeiro.html">Ver o financeiro completo</a>' : ''}</div><ul>${chaves.map(k => `<li><a href="${funcoes[k].arquivo}">${icone(k)}<b>${funcoes[k].menu}</b><span>${funcoes[k].h1}</span></a></li>`).join('')}</ul></div>`).join('')}<p class="rec-nota">Os recursos variam conforme a contratação. Notas fiscais, equipamentos e integrações são conferidos na proposta.</p></div></section>
  ${faixa}
${final('Não sabe por onde começar?', 'Conte pelo WhatsApp o que mais toma o seu tempo. A conversa parte daí.')}` });

/* Mapa do site para os buscadores. O blog entra quando os textos forem aprovados */
gravar('sitemap.xml', `<?xml version="1.0" encoding="UTF-8"?>\n<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">\n${['', 'recursos.html', 'financeiro.html', ...Object.values(funcoes).map(f => f.arquivo)].map(f => `  <url><loc>${U}${f}</loc></url>`).join('\n')}\n</urlset>\n`);

/* Blog */
const meta = t => `<span>${t.categoria}</span><span>${t.minutos} min de leitura</span>`;
const cartao = (t, destaque) => `<article class="texto${destaque ? ' texto-destaque' : ''}" data-categoria="${t.categoria}">
        <div class="capa capa-${t.capa}" aria-hidden="true">${capa(t.capa)}</div>
        <div class="texto-dados"><h2><a href="${t.arquivo}">${t.titulo}</a></h2><p>${t.resumo}</p><p class="texto-meta">${meta(t)}</p></div>
      </article>`;
const AVISO = '<p class="aviso-exemplo"><span class="largura">Textos de exemplo, para ver como o blog fica. Revise ou troque antes de publicar.</span></p>';
const categorias = [...new Set(textos.map(t => t.categoria))];
inteira({ arquivo: 'blog.html', pagina: 'blog', titulo: 'Blog do Avante ERP: gestão sem complicar', descricao: 'Textos curtos sobre financeiro, estoque e vendas para quem cuida de uma empresa.', rascunho: true,
  corpo: `  ${AVISO}
  <section class="blog-topo">
    <div class="largura">
      <h1>${sobe('Gestão sem complicar.')}</h1>
      <p>Textos curtos sobre financeiro, estoque e vendas, para quem cuida da empresa e tem pouco tempo.</p>
      <div class="filtros" role="group" aria-label="Filtrar por assunto">${['Todos', ...categorias].map((x, i) => `<button type="button" aria-pressed="${!i}">${x}</button>`).join('')}</div>
      <p class="so-leitor" role="status" id="filtro-recado"></p>
    </div>
  </section>
  <section class="largura textos" aria-label="Textos">
      ${textos.map((t, i) => cartao(t, !i)).join('\n      ')}
  </section>
${final('Quer ver isso no seu dia a dia?', 'Conte pelo WhatsApp como a sua empresa trabalha. Mostramos o Avante com a sua rotina.')}` });

textos.forEach((t, i) => inteira({ arquivo: t.arquivo, pagina: 'blog', titulo: `${t.titulo} | Blog do Avante ERP`, descricao: t.resumo, tipo: 'article', rascunho: true,
  corpo: `  ${AVISO}
  <article class="artigo">
    <header class="artigo-topo">
      <a class="voltar" href="blog.html">Voltar ao blog</a>
      <h1>${t.titulo}</h1>
      <p class="texto-meta">${meta(t)}<span>Equipe Avante</span></p>
    </header>
    <div class="capa capa-${t.capa} artigo-capa" aria-hidden="true">${capa(t.capa)}</div>
    <div class="artigo-corpo">
${t.corpo}
    </div>
  </article>
  <section class="continue" aria-labelledby="titulo-continue">
    <div class="largura">
      <h2 id="titulo-continue">Continue lendo</h2>
      <div class="continue-lista">
      ${[1, 2].map(n => cartao(textos[(i + n) % textos.length])).join('\n      ')}
      </div>
    </div>
  </section>
${final('Quer ver isso no seu dia a dia?', 'Conte pelo WhatsApp como a sua empresa trabalha. Mostramos o Avante com a sua rotina.')}` }));
console.log('Páginas montadas:', 4 + textos.length + Object.keys(funcoes).length);
