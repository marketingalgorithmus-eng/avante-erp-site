<?php
/**
 * Página do Avante ERP. Arquivo gerado por montar-plugin.js: edite a pasta site/.
 *
 * @package AvanteSite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?><!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Cadastro de produtos, preços e etiquetas | Avante ERP</title>
  <meta name="description" content="Cadastre produtos com variações, forme o preço a partir do custo, gere SKU e código de barras e prepare etiquetas no Avante ERP.">
  <link rel="canonical" href="<?php echo esc_url( get_permalink() ); ?>">
  <meta name="theme-color" content="#f1f0eb">
  <meta property="og:type" content="website">
  <meta property="og:locale" content="pt_BR">
  <meta property="og:title" content="Cadastro de produtos, preços e etiquetas | Avante ERP">
  <meta property="og:description" content="Cadastre produtos com variações, forme o preço a partir do custo, gere SKU e código de barras e prepare etiquetas no Avante ERP.">
  <meta property="og:url" content="<?php echo esc_url( get_permalink() ); ?>">
  <meta property="og:image" content="<?php echo esc_url( AVS_URL ); ?>assets/img/compartilhar.jpg">
  <meta name="twitter:card" content="summary_large_image">
  <link rel="icon" href="<?php echo esc_url( AVS_URL ); ?>assets/marca/avante-v3-mark.svg" type="image/svg+xml">
  <link rel="preload" href="<?php echo esc_url( AVS_URL ); ?>assets/fontes/dm-sans-bold.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="preload" href="<?php echo esc_url( AVS_URL ); ?>assets/fontes/dm-sans-regular.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="stylesheet" href="<?php echo esc_url( AVS_URL ); ?>css/paleta.css?ver=1.1.0">
  <link rel="stylesheet" href="<?php echo esc_url( AVS_URL ); ?>css/site.css?ver=1.1.0">
  <link rel="stylesheet" href="<?php echo esc_url( AVS_URL ); ?>css/paginas.css?ver=1.1.0">
  <link rel="stylesheet" href="<?php echo esc_url( AVS_URL ); ?>css/movimento.css?ver=1.1.0">
  <script type="application/ld+json">{"@context":"https://schema.org","@type":"BreadcrumbList","itemListElement":[{"@type":"ListItem","position":1,"name":"Início","item":"<?php echo esc_url( AVS_Page::url( 'inicio' ) ); ?>"},{"@type":"ListItem","position":2,"name":"Recursos","item":"<?php echo esc_url( AVS_Page::url( 'recursos' ) ); ?>"},{"@type":"ListItem","position":3,"name":"Produtos e etiquetas","item":"<?php echo esc_url( AVS_Page::url( 'cadastro-de-produtos' ) ); ?>"}]}</script>
  <script type="application/ld+json">{"@context":"https://schema.org","@type":"FAQPage","mainEntity":[{"@type":"Question","name":"Qual é a diferença entre acréscimo e margem?","acceptedAnswer":{"@type":"Answer","text":"O acréscimo é calculado sobre o custo. A margem é calculada sobre o preço de venda. Um produto de R$ 50 vendido por R$ 100 tem 100% de acréscimo e 50% de margem."}},{"@type":"Question","name":"Preciso cadastrar o mesmo item várias vezes por causa da cor?","acceptedAnswer":{"@type":"Answer","text":"Não. Use variações: um produto só, com saldo e preço separados para cada opção."}},{"@type":"Question","name":"Quem trabalha no balcão vê o custo?","acceptedAnswer":{"@type":"Answer","text":"Só se você permitir. Ver custo e ver lucro são permissões separadas."}}]}</script>
  <script>document.documentElement.classList.add('js')</script>
  <script src="<?php echo esc_url( AVS_URL ); ?>js/site.js?ver=1.1.0" defer></script>
  <script src="<?php echo esc_url( AVS_URL ); ?>js/paginas.js?ver=1.1.0" defer></script>
<?php wp_head(); ?>
</head>
<body>
<?php wp_body_open(); ?>
<a class="pular" href="#conteudo">Ir para o conteúdo</a>

<svg class="guardado" aria-hidden="true" focusable="false">
  <symbol id="forma-direita" viewBox="14.5 1.5 25.5 29"><path d="M15.6 2h7.6c1.2 0 2.2.6 2.8 1.7L39.4 29.1c.2.5-.1.9-.6.9H28.4c-1.4 0-2.6-.8-3.2-2L14.9 3.1c-.2-.5.1-1.1.7-1.1Z"/></symbol>
  <symbol id="forma-esquerda" viewBox="0 13.2 19.7 17.3"><path d="M10.6 13.7h8.6L11.9 28.2c-.6 1.1-1.7 1.8-3 1.8H.9c-.5 0-.8-.5-.5-.9l8.3-14.1c.4-.8 1.1-1.3 1.9-1.3Z"/></symbol>
  <symbol id="conversa" viewBox="0 0 48 48"><path d="M7 8h34v24H22l-10 9v-9H7zM14 17h20M14 24h12"/></symbol>
</svg>

<header class="topo">
  <div class="largura topo-linha">
    <a class="marca" href="<?php echo esc_url( AVS_Page::url( 'inicio' ) ); ?>" aria-label="Avante ERP, início">
      <svg viewBox="0 0 40 32" aria-hidden="true"><path class="marca-azul" d="M15.6 2h7.6c1.2 0 2.2.6 2.8 1.7L39.4 29.1c.2.5-.1.9-.6.9H28.4c-1.4 0-2.6-.8-3.2-2L14.9 3.1c-.2-.5.1-1.1.7-1.1Z"/><path class="marca-clara" d="M10.6 13.7h8.6L11.9 28.2c-.6 1.1-1.7 1.8-3 1.8H.9c-.5 0-.8-.5-.5-.9l8.3-14.1c.4-.8 1.1-1.3 1.9-1.3Z"/></svg>
      <span class="marca-nome" aria-hidden="true">vante</span><span class="marca-erp" aria-hidden="true">ERP</span>
    </a>
    <button class="menu-abrir" type="button" aria-expanded="false" aria-controls="menu">Menu</button>
    <nav class="menu" id="menu" aria-label="Principal">
      <div class="menu-grupo">
        <button type="button" aria-expanded="false" aria-controls="menu-recursos">Recursos<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 9l7 7 7-7"/></svg></button>
        <div class="menu-painel" id="menu-recursos">
          <div class="menu-largura">
            <div class="menu-coluna azul"><p>Vender</p><ul><li><a href="<?php echo esc_url( AVS_Page::url( 'sistema-pdv' ) ); ?>"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 4h12l2 8H7zM3 16h18v4H3zM10 12l.6 4"/></svg>PDV e caixa</a></li><li><a href="<?php echo esc_url( AVS_Page::url( 'sistema-de-orcamentos' ) ); ?>"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 3h10l4 5v13H5zM15 3v5h4M8.500 12.500h7M8.500 16.500h4"/></svg>Orçamentos</a></li><li><a href="<?php echo esc_url( AVS_Page::url( 'gestao-de-vendas-e-clientes' ) ); ?>"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 8h12l2 13H4zM9 8c0-6 6-6 6 0"/></svg>Vendas e clientes</a></li></ul><svg class="menu-forma" aria-hidden="true"><use href="#forma-direita"/></svg></div>
            <div class="menu-coluna ambar"><p>Estoque e produção</p><ul><li><a href="<?php echo esc_url( AVS_Page::url( 'controle-de-estoque' ) ); ?>"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 20V9h7v11M13 20v-7h7v7M8 9l1.500-5h6L17 13M2.500 20h19"/></svg>Controle de estoque</a></li><li><a href="<?php echo esc_url( AVS_Page::url( 'cadastro-de-produtos' ) ); ?>" aria-current="page"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 12L11 4h8.500v8.500L11.500 21zM15.500 8.500h.01"/></svg>Produtos e etiquetas</a></li><li><a href="<?php echo esc_url( AVS_Page::url( 'contagem-de-estoque' ) ); ?>"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 5h12v16H6zM9.500 3h5v4h-5zM9 13.500l2 2 4-4.500"/></svg>Contagem de estoque</a></li><li><a href="<?php echo esc_url( AVS_Page::url( 'ordem-de-producao' ) ); ?>"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 21V10l6 4v-4l6 4V4h4l2 17zM8 17.500h2M13.500 17.500h2"/></svg>Receitas e produção</a></li></ul></div>
            <div class="menu-coluna verde"><p>Financeiro</p><ul><li><a href="<?php echo esc_url( AVS_Page::url( 'contas-a-pagar-e-receber' ) ); ?>"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16v15H4zM4 10.500h16M8.500 3v5M15.500 3v5M8 15l2 2 4-4"/></svg>Contas a pagar e receber</a></li><li><a href="<?php echo esc_url( AVS_Page::url( 'fluxo-de-caixa' ) ); ?>"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 15L9 9l4 3.500L20 5M15.500 5H20v4.500M4 20h16"/></svg>Fluxo de caixa</a></li><li><a href="<?php echo esc_url( AVS_Page::url( 'conciliacao-bancaria' ) ); ?>"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M10 7H4v10h6M14 7h6v10h-6M8 12h8"/></svg>Conciliação bancária</a></li><li><a href="<?php echo esc_url( AVS_Page::url( 'maquininhas-e-cartoes' ) ); ?>"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 6h16l-2 13H3zM4.300 11h16M7 15.500h4"/></svg>Maquininhas e cartões</a></li><li><a href="<?php echo esc_url( AVS_Page::url( 'dre-gerencial' ) ); ?>"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5h16M4 10h11M4 15h7M4 20h4M16 15.500l2 2 3.500-4"/></svg>Resultado e DRE</a></li></ul></div>
            <div class="menu-coluna violeta"><p>Gestão</p><ul><li><a href="<?php echo esc_url( AVS_Page::url( 'relatorios-gerenciais' ) ); ?>"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 20V4M4 20h16M8.500 16v-4M13 16V7.500M17.500 16v-6"/></svg>Relatórios</a></li><li><a href="<?php echo esc_url( AVS_Page::url( 'automacoes' ) ); ?>"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M3.500 4h7l1.500 6H5zM13 14h7l1.500 6h-7zM8.500 10v7H13"/></svg>Automações e Radar</a></li><li><a href="<?php echo esc_url( AVS_Page::url( 'controle-de-acesso' ) ); ?>"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l8 3v6c0 5-4 8-8 9.500C8 20 4 17 4 12V6zM9 12l2 2 4-4"/></svg>Equipe e permissões</a></li></ul><svg class="menu-forma" aria-hidden="true"><use href="#forma-esquerda"/></svg></div>
            <a class="menu-destaque" href="<?php echo esc_url( AVS_Page::url( 'financeiro' ) ); ?>"><b>O financeiro completo</b><span>Do vencimento da conta ao resultado do mês.</span><svg viewBox="0 0 220 90" aria-hidden="true"><path d="M4 70L45 52 82 60 124 34 162 42 216 8"/></svg></a>
            <a class="menu-todos" href="<?php echo esc_url( AVS_Page::url( 'recursos' ) ); ?>">Ver todos os recursos</a>
          </div>
        </div>
      </div>
      <a href="<?php echo esc_url( AVS_Page::url( 'financeiro' ) ); ?>">Financeiro</a>
      <?php if ( AVS_Page::has( 'blog' ) ) : ?><a href="<?php echo esc_url( AVS_Page::url( 'blog' ) ); ?>">Blog</a><?php endif; ?>
      <a href="#duvidas">Dúvidas</a>
      <a href="https://app.avanteerp.com.br/log-in">Entrar no sistema</a>
      <a class="botao botao-azul menu-zap" href="https://wa.me/5549920033448?text=Ol%C3%A1%21%20Quero%20conhecer%20o%20Avante%20ERP." target="_blank" rel="noopener"><svg aria-hidden="true"><use href="#conversa"/></svg>WhatsApp</a>
    </nav>
  </div>
</header>

<main id="conteudo">
  <section class="fn-abre fn-demo coral"><div class="largura fn-abre-grade"><div class="fn-abre-texto"><nav class="trilha" aria-label="Você está em"><a href="<?php echo esc_url( AVS_Page::url( 'recursos' ) ); ?>">Recursos</a><span>Estoque e produção</span></nav><h1><span class="sobe"><span style="--i:0">Do</span></span> <span class="sobe"><span style="--i:1">custo</span></span> <span class="sobe"><span style="--i:2">ao</span></span> <span class="sobe"><span style="--i:3">preço</span></span> <span class="sobe"><span style="--i:4">na</span></span> <span class="sobe"><span style="--i:5">etiqueta.</span></span></h1><p>Informe quanto o produto custou e quanto quer acrescentar. O Avante calcula o preço e mostra o lucro de cada venda.</p><a class="botao botao-azul" id="zap-abertura" href="https://wa.me/5549920033448?text=Ol%C3%A1%21%20Quero%20conhecer%20o%20Avante%20ERP." target="_blank" rel="noopener"><svg aria-hidden="true"><use href="#conversa"/></svg>Chamar no WhatsApp</a></div><div class="fn-demo"><div class="folha preco">
          <label for="custo">Custo do produto <output id="custo-v">R$ 40,00</output></label><input type="range" id="custo" min="5" max="200" step="1" value="40">
          <label for="acrescimo">Acréscimo <output id="acrescimo-v">80%</output></label><input type="range" id="acrescimo" min="0" max="200" step="5" value="80">
          <div class="etiqueta" role="status"><span>Preço de venda</span><b id="preco-v">R$ 72,00</b></div>
          <p class="preco-conta"><span>Lucro por unidade <b id="lucro-v">R$ 32,00</b></span><span>Margem <b id="margem-v">44,4%</b></span></p>
        </div></div></div></section>
  <section class="fn-pontos fileira"><div class="largura"><h2>Um cadastro que trabalha por você</h2><dl><div><dt>Variações com vida própria</dt><dd>Cada cor ou tamanho tem o próprio SKU, preço e saldo.</dd></div><div><dt>Códigos gerados na hora</dt><dd>Se o produto não tem SKU ou código de barras, o Avante cria para você.</dd></div><div><dt>Preço promocional</dt><dd>Aplique a promoção e volte ao preço normal quando ela terminar.</dd></div><div><dt>Edição direto na lista</dt><dd>Clique no preço, no custo ou na categoria e altere ali mesmo.</dd></div></dl></div></section>
  <section class="fn-lado azul200 esq"><div class="largura fn-lado-grade"><div><h2>Tudo sobre o produto em um lugar</h2><p>Fotos, categoria, preço, estoque e fornecedor ficam em abas. Preencha o básico para começar a vender e complete o resto depois.</p></div><picture class="foto foto-meia foto-corte"><img src="<?php echo esc_url( AVS_URL ); ?>assets/img/janela-prod.webp" srcset="<?php echo esc_url( AVS_URL ); ?>assets/img/janela-prod.webp 800w, <?php echo esc_url( AVS_URL ); ?>assets/img/janela-prod-grande.webp 1400w" sizes="(max-width: 1023px) 94vw, 700px" width="800" height="589" loading="lazy" alt="Cadastro de produto com abas de cadastro, preços, estoque e fornecedor."></picture></div></section>
  <section class="fn-frase"><div class="largura"><h2><span style="--i:0">Etiquetas</span> <span style="--i:1">na</span> <span style="--i:2">medida</span> <span style="--i:3">da</span> <span style="--i:4">sua</span> <span style="--i:5">folha</span></h2><p>Informe a altura, o espaço e as margens. Se a folha já foi usada pela metade, escolha em qual posição começar e aproveite o resto.</p></div></section>
  <section class="duvidas" id="duvidas" aria-labelledby="titulo-duvidas"><div class="largura duvidas-grade"><h2 id="titulo-duvidas">Dúvidas comuns</h2><div><details><summary>Qual é a diferença entre acréscimo e margem?<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 9l7 7 7-7"/></svg></summary><p>O acréscimo é calculado sobre o custo. A margem é calculada sobre o preço de venda. Um produto de R$ 50 vendido por R$ 100 tem 100% de acréscimo e 50% de margem.</p></details><details><summary>Preciso cadastrar o mesmo item várias vezes por causa da cor?<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 9l7 7 7-7"/></svg></summary><p>Não. Use variações: um produto só, com saldo e preço separados para cada opção.</p></details><details><summary>Quem trabalha no balcão vê o custo?<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 9l7 7 7-7"/></svg></summary><p>Só se você permitir. Ver custo e ver lucro são permissões separadas.</p></details></div></div></section>
  <section class="fn-veja" aria-labelledby="titulo-veja"><div class="largura"><h2 id="titulo-veja">Funciona junto com</h2><ul><li><a href="<?php echo esc_url( AVS_Page::url( 'controle-de-estoque' ) ); ?>"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 20V9h7v11M13 20v-7h7v7M8 9l1.500-5h6L17 13M2.500 20h19"/></svg><b>Controle de estoque</b><span>Saiba o que tem, o que falta e quanto vale.</span></a></li><li><a href="<?php echo esc_url( AVS_Page::url( 'contagem-de-estoque' ) ); ?>"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 5h12v16H6zM9.500 3h5v4h-5zM9 13.500l2 2 4-4.500"/></svg><b>Contagem de estoque</b><span>Conte a prateleira. Ajuste só o que mudou.</span></a></li><li><a href="<?php echo esc_url( AVS_Page::url( 'sistema-pdv' ) ); ?>"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 4h12l2 8H7zM3 16h18v4H3zM10 12l.6 4"/></svg><b>PDV e caixa</b><span>O caixa da loja, ligado ao resto da empresa.</span></a></li></ul></div></section>
  <section class="final" aria-labelledby="titulo-final">
    <svg class="final-logo" aria-hidden="true" viewBox="0 0 40 32"><use class="cheia" href="#forma-esquerda" x="0" y="13.2" width="19.7" height="17.3"/><use class="linha" href="#forma-direita" x="14.5" y="1.5" width="25.5" height="29"/></svg>
    <div class="largura">
      <h2 id="titulo-final">Veja com a rotina da sua empresa</h2>
      <p>Conte pelo WhatsApp como você trabalha hoje. Mostramos como fica no Avante e montamos uma proposta.</p>
      <a class="botao botao-claro" id="zap-final" href="https://wa.me/5549920033448?text=Ol%C3%A1%21%20Quero%20conhecer%20o%20Avante%20ERP." target="_blank" rel="noopener"><svg aria-hidden="true"><use href="#conversa"/></svg>Chamar no WhatsApp</a>
    </div>
  </section>
</main>

<footer class="rodape">
  <div class="largura rodape-grade">
    <div>
      <span class="marca"><svg viewBox="0 0 40 32" aria-hidden="true"><path class="marca-azul" d="M15.6 2h7.6c1.2 0 2.2.6 2.8 1.7L39.4 29.1c.2.5-.1.9-.6.9H28.4c-1.4 0-2.6-.8-3.2-2L14.9 3.1c-.2-.5.1-1.1.7-1.1Z"/><path class="marca-clara" d="M10.6 13.7h8.6L11.9 28.2c-.6 1.1-1.7 1.8-3 1.8H.9c-.5 0-.8-.5-.5-.9l8.3-14.1c.4-.8 1.1-1.3 1.9-1.3Z"/></svg><span class="marca-nome" aria-hidden="true">vante</span><span class="marca-erp" aria-hidden="true">ERP</span></span>
      <p>ERP e ponto de venda na nuvem, desenvolvido pela <a href="https://algorithmusweb.com.br/" target="_blank" rel="noopener">Algorithmus</a>.</p>
    </div>
    <nav class="rodape-links" aria-label="Rodapé">
      <div><h2>Vender</h2><a href="<?php echo esc_url( AVS_Page::url( 'sistema-pdv' ) ); ?>">PDV e caixa</a><a href="<?php echo esc_url( AVS_Page::url( 'sistema-de-orcamentos' ) ); ?>">Orçamentos</a><a href="<?php echo esc_url( AVS_Page::url( 'gestao-de-vendas-e-clientes' ) ); ?>">Vendas e clientes</a></div>
      <div><h2>Estoque e produção</h2><a href="<?php echo esc_url( AVS_Page::url( 'controle-de-estoque' ) ); ?>">Controle de estoque</a><a href="<?php echo esc_url( AVS_Page::url( 'cadastro-de-produtos' ) ); ?>">Produtos e etiquetas</a><a href="<?php echo esc_url( AVS_Page::url( 'contagem-de-estoque' ) ); ?>">Contagem de estoque</a><a href="<?php echo esc_url( AVS_Page::url( 'ordem-de-producao' ) ); ?>">Receitas e produção</a></div>
      <div><h2>Financeiro</h2><a href="<?php echo esc_url( AVS_Page::url( 'contas-a-pagar-e-receber' ) ); ?>">Contas a pagar e receber</a><a href="<?php echo esc_url( AVS_Page::url( 'fluxo-de-caixa' ) ); ?>">Fluxo de caixa</a><a href="<?php echo esc_url( AVS_Page::url( 'conciliacao-bancaria' ) ); ?>">Conciliação bancária</a><a href="<?php echo esc_url( AVS_Page::url( 'maquininhas-e-cartoes' ) ); ?>">Maquininhas e cartões</a><a href="<?php echo esc_url( AVS_Page::url( 'dre-gerencial' ) ); ?>">Resultado e DRE</a></div>
      <div><h2>Gestão</h2><a href="<?php echo esc_url( AVS_Page::url( 'relatorios-gerenciais' ) ); ?>">Relatórios</a><a href="<?php echo esc_url( AVS_Page::url( 'automacoes' ) ); ?>">Automações e Radar</a><a href="<?php echo esc_url( AVS_Page::url( 'controle-de-acesso' ) ); ?>">Equipe e permissões</a></div>
      <div><h2>Avante</h2><a href="<?php echo esc_url( AVS_Page::url( 'recursos' ) ); ?>">Todos os recursos</a><a href="<?php echo esc_url( AVS_Page::url( 'financeiro' ) ); ?>">Financeiro completo</a><?php if ( AVS_Page::has( 'blog' ) ) : ?><a href="<?php echo esc_url( AVS_Page::url( 'blog' ) ); ?>">Blog</a><?php endif; ?><a href="#duvidas">Dúvidas</a><a href="https://app.avanteerp.com.br/log-in">Entrar no sistema</a></div>
    </nav>
  </div>
</footer>

<a class="botao botao-azul zap-fixo" href="https://wa.me/5549920033448?text=Ol%C3%A1%21%20Quero%20conhecer%20o%20Avante%20ERP." target="_blank" rel="noopener"><svg aria-hidden="true"><use href="#conversa"/></svg>Chamar no WhatsApp</a>
<?php wp_footer(); ?>
</body>
</html>
