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
  <title>Avante ERP: vendas, estoque e financeiro em um só sistema</title>
  <meta name="description" content="ERP e ponto de venda na nuvem, da Algorithmus. Abra o caixa, venda, acompanhe o estoque e o financeiro no mesmo sistema. Converse com a gente pelo WhatsApp.">
  <link rel="canonical" href="<?php echo esc_url( get_permalink() ); ?>">
  <meta name="theme-color" content="#f1f0eb">
  <meta property="og:type" content="website">
  <meta property="og:locale" content="pt_BR">
  <meta property="og:title" content="Avante ERP: vendas, estoque e financeiro em um só sistema">
  <meta property="og:description" content="ERP e ponto de venda na nuvem, da Algorithmus. Conheça pelo WhatsApp.">
  <meta property="og:url" content="<?php echo esc_url( get_permalink() ); ?>">
  <meta property="og:image" content="<?php echo esc_url( AVS_URL ); ?>assets/img/compartilhar.jpg">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">
  <meta property="og:image:alt" content="Avante ERP: sua loja inteira em um só sistema.">
  <meta name="twitter:card" content="summary_large_image">
  <link rel="icon" href="<?php echo esc_url( AVS_URL ); ?>assets/marca/avante-v3-mark.svg" type="image/svg+xml">
  <link rel="preload" href="<?php echo esc_url( AVS_URL ); ?>assets/fontes/dm-sans-bold.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="preload" href="<?php echo esc_url( AVS_URL ); ?>assets/fontes/dm-sans-regular.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="stylesheet" href="<?php echo esc_url( AVS_URL ); ?>css/paleta.css?ver=1.1.0">
  <link rel="stylesheet" href="<?php echo esc_url( AVS_URL ); ?>css/site.css?ver=1.1.0">
  <link rel="stylesheet" href="<?php echo esc_url( AVS_URL ); ?>css/movimento.css?ver=1.1.0">
  <script>
    document.documentElement.classList.add('js');
    // Frase de entrada: em toda chegada ao site, menos ao voltar pelo navegador, em link para uma parte da página ou com movimento reduzido
    if (!location.hash && !matchMedia('(prefers-reduced-motion: reduce)').matches &&
        performance.getEntriesByType('navigation')[0]?.type !== 'back_forward') document.documentElement.classList.add('entrando', 'esperando');
  </script>
  <script src="<?php echo esc_url( AVS_URL ); ?>js/site.js?ver=1.1.0" defer></script>
  <script type="application/ld+json">{"@context":"https://schema.org","@graph":[{"@type":"Organization","@id":"https://avanteerp.com.br/#avante-algorithmus","name":"Algorithmus","url":"https://algorithmusweb.com.br/"},{"@type":"SoftwareApplication","@id":"https://avanteerp.com.br/#avante-erp","name":"Avante ERP","url":"https://avanteerp.com.br/","applicationCategory":"BusinessApplication","operatingSystem":"Web","inLanguage":"pt-BR","description":"ERP e ponto de venda na nuvem, da Algorithmus. Abra o caixa, venda, acompanhe o estoque e o financeiro no mesmo sistema. Converse com a gente pelo WhatsApp.","creator":{"@id":"https://avanteerp.com.br/#avante-algorithmus"},"featureList":["Vendas e ponto de venda","Orçamentos","Controle de estoque e compras","Contas a pagar e a receber","Fluxo de caixa e conciliação bancária","Relatórios"]},{"@type":"WebPage","@id":"https://avanteerp.com.br/#avante-home","url":"https://avanteerp.com.br/","name":"Avante ERP: vendas, estoque e financeiro em um só sistema","description":"ERP e ponto de venda na nuvem, da Algorithmus. Abra o caixa, venda, acompanhe o estoque e o financeiro no mesmo sistema. Converse com a gente pelo WhatsApp.","inLanguage":"pt-BR","about":{"@id":"https://avanteerp.com.br/#avante-erp"},"publisher":{"@id":"https://avanteerp.com.br/#avante-algorithmus"},"isPartOf":{"@id":"https://avanteerp.com.br/#avante-website"}},{"@type":"WebSite","@id":"https://avanteerp.com.br/#avante-website","url":"https://avanteerp.com.br/","name":"Avante ERP, da Algorithmus","publisher":{"@id":"https://avanteerp.com.br/#avante-algorithmus"},"inLanguage":"pt-BR"}]}</script>
<?php wp_head(); ?>
</head>
<body>
<?php wp_body_open(); ?>
<div class="entrada" aria-hidden="true"><p><span class="azul" style="--i:0">Tecnologia</span> <span style="--i:1">para</span> <span style="--i:2">o</span> <span style="--i:3">seu</span> <span style="--i:4">jeito</span> <span style="--i:5">de</span> <span class="azul" style="--i:6">trabalhar.</span></p></div>

<a class="pular" href="#conteudo">Ir para o conteúdo</a>

<!-- Desenhos usados em mais de um lugar -->
<svg class="guardado" aria-hidden="true" focusable="false">
  <symbol id="forma-direita" viewBox="14.5 1.5 25.5 29"><path d="M15.6 2h7.6c1.2 0 2.2.6 2.8 1.7L39.4 29.1c.2.5-.1.9-.6.9H28.4c-1.4 0-2.6-.8-3.2-2L14.9 3.1c-.2-.5.1-1.1.7-1.1Z"/></symbol>
  <symbol id="forma-esquerda" viewBox="0 13.2 19.7 17.3"><path d="M10.6 13.7h8.6L11.9 28.2c-.6 1.1-1.7 1.8-3 1.8H.9c-.5 0-.8-.5-.5-.9l8.3-14.1c.4-.8 1.1-1.3 1.9-1.3Z"/></symbol>
  <symbol id="conversa" viewBox="0 0 48 48"><path d="M7 8h34v24H22l-10 9v-9H7zM14 17h20M14 24h12"/></symbol>
</svg>

<header class="topo">
  <div class="largura topo-linha">
    <a class="marca" href="#conteudo" aria-label="Avante ERP, início">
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
            <div class="menu-coluna ambar"><p>Estoque e produção</p><ul><li><a href="<?php echo esc_url( AVS_Page::url( 'controle-de-estoque' ) ); ?>"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 20V9h7v11M13 20v-7h7v7M8 9l1.500-5h6L17 13M2.500 20h19"/></svg>Controle de estoque</a></li><li><a href="<?php echo esc_url( AVS_Page::url( 'cadastro-de-produtos' ) ); ?>"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 12L11 4h8.500v8.500L11.500 21zM15.500 8.500h.01"/></svg>Produtos e etiquetas</a></li><li><a href="<?php echo esc_url( AVS_Page::url( 'contagem-de-estoque' ) ); ?>"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 5h12v16H6zM9.500 3h5v4h-5zM9 13.500l2 2 4-4.500"/></svg>Contagem de estoque</a></li><li><a href="<?php echo esc_url( AVS_Page::url( 'ordem-de-producao' ) ); ?>"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 21V10l6 4v-4l6 4V4h4l2 17zM8 17.500h2M13.500 17.500h2"/></svg>Receitas e produção</a></li></ul></div>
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

  <section class="abertura">
    <div class="largura">
      <div class="abertura-texto">
        <h1><span class="sobe"><span style="--i:0">Sua</span></span> <span class="sobe"><span style="--i:1">loja</span></span> <span class="sobe"><span style="--i:2">inteira</span></span> <span class="sobe"><span style="--i:3">em</span></span> <span class="sobe"><span style="--i:4">um</span></span> <span class="sobe"><span style="--i:5">só</span></span> <span class="sobe"><span style="--i:6">sistema.</span></span></h1>
        <p>Vendas, estoque e financeiro no mesmo lugar. Você sabe o que vendeu, o que vai receber e o que precisa pagar.</p>
        <a class="botao botao-claro" id="zap-abertura" href="https://wa.me/5549920033448?text=Ol%C3%A1%21%20Quero%20conhecer%20o%20Avante%20ERP." target="_blank" rel="noopener"><svg aria-hidden="true"><use href="#conversa"/></svg>Chamar no WhatsApp</a>
        <a class="link-claro" href="#financeiro">Conhecer o financeiro</a>
      </div>
    </div>
    <div class="mural" aria-hidden="true">
      <div class="coluna coluna-1"><div class="peca p-numero verde"><b>Contas a receber</b><strong>R$ 3.862,40</strong><span>9 parcelas nos próximos 7 dias</span></div><div class="peca p-recebe"><b>Venda #304, parcela 2</b><strong>R$ 489,00</strong><span class="selo"><em>Em aberto</em><em>Recebido</em></span></div><div class="cartao "><svg class="cartao-forma" viewBox="14.5 1.5 25.5 29"><use href="#forma-direita" x="14.5" y="1.5" width="25.5" height="29"/></svg><span class="cartao-marca"><svg viewBox="0 0 40 32"><path d="M15.6 2h7.6c1.2 0 2.2.6 2.8 1.7L39.4 29.1c.2.5-.1.9-.6.9H28.4c-1.4 0-2.6-.8-3.2-2L14.9 3.1c-.2-.5.1-1.1.7-1.1Z"/><path d="M10.6 13.7h8.6L11.9 28.2c-.6 1.1-1.7 1.8-3 1.8H.9c-.5 0-.8-.5-.5-.9l8.3-14.1c.4-.8 1.1-1.3 1.9-1.3Z"/></svg>vante</span><i class="chip"></i><span class="cartao-nome">Sua Empresa</span><span class="cartao-fim">•••• 4417</span></div><div class="peca p-lista"><b>Contas a pagar</b><p><span>Energia elétrica</span><strong>R$ 412,30</strong></p><p><span>Internet da loja</span><strong>R$ 129,90</strong></p><p><span>Embalagens</span><strong>R$ 245,60</strong></p></div><div class="peca p-numero verde"><b>Contas a receber</b><strong>R$ 3.862,40</strong><span>9 parcelas nos próximos 7 dias</span></div><div class="peca p-recebe"><b>Venda #304, parcela 2</b><strong>R$ 489,00</strong><span class="selo"><em>Em aberto</em><em>Recebido</em></span></div><div class="cartao "><svg class="cartao-forma" viewBox="14.5 1.5 25.5 29"><use href="#forma-direita" x="14.5" y="1.5" width="25.5" height="29"/></svg><span class="cartao-marca"><svg viewBox="0 0 40 32"><path d="M15.6 2h7.6c1.2 0 2.2.6 2.8 1.7L39.4 29.1c.2.5-.1.9-.6.9H28.4c-1.4 0-2.6-.8-3.2-2L14.9 3.1c-.2-.5.1-1.1.7-1.1Z"/><path d="M10.6 13.7h8.6L11.9 28.2c-.6 1.1-1.7 1.8-3 1.8H.9c-.5 0-.8-.5-.5-.9l8.3-14.1c.4-.8 1.1-1.3 1.9-1.3Z"/></svg>vante</span><i class="chip"></i><span class="cartao-nome">Sua Empresa</span><span class="cartao-fim">•••• 4417</span></div></div>
      <div class="coluna coluna-2"><div class="peca p-saldo"><b>Saldos por conta</b><p><span>Conta do banco</span><strong>R$ 18.420,00</strong><i style="--h:88%"></i></p><p><span>Caixa da loja</span><strong>R$ 1.240,00</strong><i style="--h:22%"></i></p></div><div class="peca p-numero azul"><b>Vendas do mês</b><strong>R$ 46.846,80</strong><span>312 vendas</span></div><div class="peca p-grafico"><b>Entradas e saídas por dia</b><div class="barras"><i style="--h:38%;--i:0"></i><i class="sai" style="--h:14%;--i:0"></i><i style="--h:52%;--i:1"></i><i class="sai" style="--h:9%;--i:1"></i><i style="--h:30%;--i:2"></i><i class="sai" style="--h:40%;--i:2"></i><i style="--h:44%;--i:3"></i><i class="sai" style="--h:18%;--i:3"></i><i style="--h:60%;--i:4"></i><i class="sai" style="--h:12%;--i:4"></i><i style="--h:48%;--i:5"></i><i class="sai" style="--h:34%;--i:5"></i><i style="--h:72%;--i:6"></i><i class="sai" style="--h:16%;--i:6"></i><i style="--h:84%;--i:7"></i><i class="sai" style="--h:10%;--i:7"></i></div></div><div class="peca p-numero coral"><b>Contas a pagar</b><strong>R$ 2.147,80</strong><span>5 parcelas nos próximos 7 dias</span></div><div class="peca p-saldo"><b>Saldos por conta</b><p><span>Conta do banco</span><strong>R$ 18.420,00</strong><i style="--h:88%"></i></p><p><span>Caixa da loja</span><strong>R$ 1.240,00</strong><i style="--h:22%"></i></p></div><div class="peca p-numero azul"><b>Vendas do mês</b><strong>R$ 46.846,80</strong><span>312 vendas</span></div><div class="peca p-grafico"><b>Entradas e saídas por dia</b><div class="barras"><i style="--h:38%;--i:0"></i><i class="sai" style="--h:14%;--i:0"></i><i style="--h:52%;--i:1"></i><i class="sai" style="--h:9%;--i:1"></i><i style="--h:30%;--i:2"></i><i class="sai" style="--h:40%;--i:2"></i><i style="--h:44%;--i:3"></i><i class="sai" style="--h:18%;--i:3"></i><i style="--h:60%;--i:4"></i><i class="sai" style="--h:12%;--i:4"></i><i style="--h:48%;--i:5"></i><i class="sai" style="--h:34%;--i:5"></i><i style="--h:72%;--i:6"></i><i class="sai" style="--h:16%;--i:6"></i><i style="--h:84%;--i:7"></i><i class="sai" style="--h:10%;--i:7"></i></div></div></div>
      <div class="coluna coluna-3"><div class="peca p-linha"><b>Fluxo de caixa</b><svg viewBox="0 0 240 110" preserveAspectRatio="none"><path pathLength="1" d="M2 96L34 78 66 84 98 56 130 64 162 38 194 44 238 10"/></svg></div><div class="peca p-lista"><b>Contas a receber</b><p><span>Venda #311</span><strong>R$ 312,40</strong></p><p><span>Venda #315</span><strong>R$ 214,90</strong></p><p><span>Venda #302</span><strong>R$ 542,00</strong></p></div><div class="peca p-numero ambar"><b>Alertas de estoque</b><strong>3</strong><span>produtos abaixo do mínimo</span></div><div class="peca p-numero violeta"><b>Resultado do mês</b><strong>R$ 17.426,40</strong><span>depois dos custos e das despesas</span></div><div class="peca p-linha"><b>Fluxo de caixa</b><svg viewBox="0 0 240 110" preserveAspectRatio="none"><path pathLength="1" d="M2 96L34 78 66 84 98 56 130 64 162 38 194 44 238 10"/></svg></div><div class="peca p-lista"><b>Contas a receber</b><p><span>Venda #311</span><strong>R$ 312,40</strong></p><p><span>Venda #315</span><strong>R$ 214,90</strong></p><p><span>Venda #302</span><strong>R$ 542,00</strong></p></div><div class="peca p-numero ambar"><b>Alertas de estoque</b><strong>3</strong><span>produtos abaixo do mínimo</span></div></div>
    </div>
  </section>

  <section class="painel" aria-labelledby="titulo-painel">
    <div class="largura painel-cabeca">
      <h2 id="titulo-painel">Abra o painel e saiba como a empresa está</h2>
      <p>Vendas, contas e alertas de estoque ficam na primeira tela.</p>
    </div>
    <div class="palco">
      <div class="palco-fixo">
        <div class="palavras" aria-hidden="true"><span>vendas estoque compras</span><span>contas clientes relatórios</span></div>
        <picture class="tela palco-tela">
          <source media="(max-width: 719px)" srcset="<?php echo esc_url( AVS_URL ); ?>assets/img/painel-celular.webp" width="780" height="1360">
          <img src="<?php echo esc_url( AVS_URL ); ?>assets/img/painel-1440.webp" srcset="<?php echo esc_url( AVS_URL ); ?>assets/img/painel-1440.webp 1440w, <?php echo esc_url( AVS_URL ); ?>assets/img/painel-2160.webp 2160w" sizes="92vw" width="1440" height="960" loading="lazy" alt="Painel do Avante com as vendas do mês, as contas a receber e a pagar e os alertas de estoque de uma loja de exemplo.">
        </picture>
      </div>
    </div>
  </section>

  <section class="frase">
    <p class="largura"><span style="--i:0">Vender</span> <span style="--i:1">é</span> <span style="--i:2">só</span> <span style="--i:3">uma</span> <span style="--i:4">parte</span> <span style="--i:5">do</span> <span style="--i:6">trabalho.</span> <span style="--i:7">A</span> <span style="--i:8">outra</span> <span style="--i:9">é</span> <span style="--i:10">saber</span> <span style="--i:11">para</span> <span style="--i:12">onde</span> <span style="--i:13">foi</span> <span style="--i:14">o</span> <span style="--i:15">dinheiro.</span></p>
  </section>

  <section class="financeiro" id="financeiro" aria-label="Financeiro">
    <div class="fita">
      <div class="quadros">
        <article class="quadro quadro-contas"><div class="largura quadro-grade"><div class="quadro-texto"><h2>Cada conta no seu dia</h2><p>Veja no calendário o que vai entrar e o que vence. Dê baixa quando pagar ou receber.</p><a class="quadro-link" href="<?php echo esc_url( AVS_Page::url( 'contas-a-pagar-e-receber' ) ); ?>">Ver contas a pagar e a receber</a></div><div class="quadro-peca" aria-hidden="true"><div class="folha agenda"><div class="folha-topo"><b>Dezembro</b><span class="leg entra">A receber</span><span class="leg sai">A pagar</span></div><div class="semana"><span>D</span><span>S</span><span>T</span><span>Q</span><span>Q</span><span>S</span><span>S</span></div><div class="dias"><i class="" style="--i:0;grid-column:3">1</i><i class="" style="--i:1">2</i><i class="" style="--i:2">3</i><i class="" style="--i:3">4</i><i class="" style="--i:4">5</i><i class="" style="--i:5">6</i><i class="" style="--i:6">7</i><i class="" style="--i:7">8</i><i class="" style="--i:8">9</i><i class="" style="--i:9">10</i><i class="" style="--i:10">11</i><i class="entra" style="--i:11">12</i><i class="" style="--i:12">13</i><i class="entra" style="--i:13">14</i><i class="entra sai" style="--i:14">15</i><i class="entra sai" style="--i:15">16</i><i class="entra sai" style="--i:16">17</i><i class="entra sai" style="--i:17">18</i><i class="entra sai" style="--i:18">19</i><i class="" style="--i:19">20</i><i class="sai" style="--i:20">21</i><i class="" style="--i:21">22</i><i class="" style="--i:22">23</i><i class="" style="--i:23">24</i><i class="" style="--i:24">25</i><i class="" style="--i:25">26</i><i class="" style="--i:26">27</i><i class="" style="--i:27">28</i><i class="" style="--i:28">29</i><i class="" style="--i:29">30</i><i class="" style="--i:30">31</i></div></div><div class="folha resumo-contas"><p><span>A receber em 7 dias</span><b class="conta" data-conta="3862.4">R$ 3.862,40</b></p><p><span>A pagar em 7 dias</span><b class="conta" data-conta="2147.8">R$ 2.147,80</b></p></div></div></div></article>
        <article class="quadro quadro-fluxo"><div class="largura quadro-grade"><div class="quadro-texto"><h2>O caminho do dinheiro no mês</h2><p>Compare entradas e saídas no período que você escolher e perceba cedo quando o caixa aperta.</p><a class="quadro-link" href="<?php echo esc_url( AVS_Page::url( 'fluxo-de-caixa' ) ); ?>">Ver o fluxo de caixa</a></div><div class="quadro-peca" aria-hidden="true"><div class="folha grafico"><div class="folha-topo"><b>Fluxo do período</b><span class="leg azul">Entradas</span><span class="leg laranja">Saídas</span></div><svg viewBox="0 0 600 260" preserveAspectRatio="none"><path class="grade" d="M0 20H600M0 80H600M0 140H600M0 200H600M0 259H600"/><path class="area-entra" d="M0 210L75 176 150 188 225 132 300 146 375 92 450 104 525 52 600 34V260H0Z"/><path class="traco entra" pathLength="1" d="M0 210L75 176 150 188 225 132 300 146 375 92 450 104 525 52 600 34"/><path class="traco sai" pathLength="1" d="M0 236L75 222 150 196 225 214 300 182 375 204 450 168 525 190 600 160"/></svg></div><div class="folha trio"><p><span>Entradas</span><b class="conta" data-conta="45525.2">R$ 45.525,20</b></p><p><span>Saídas</span><b class="conta" data-conta="17809.3">R$ 17.809,30</b></p><p><span>Variação</span><b class="conta" data-conta="27715.9">R$ 27.715,90</b></p></div></div></div></article>
        <article class="quadro quadro-conciliacao"><div class="largura quadro-grade"><div class="quadro-texto"><h2>O banco e o sistema dizem o mesmo</h2><p>Importe o extrato e ligue cada movimento ao lançamento do Avante. O que falta conferir fica separado.</p><a class="quadro-link" href="<?php echo esc_url( AVS_Page::url( 'conciliacao-bancaria' ) ); ?>">Ver a conciliação bancária</a></div><div class="quadro-peca" aria-hidden="true"><div class="pares"><div class="par" style="--i:0"><div><span>Banco</span><b>Pix recebido</b><strong>+ R$ 214,90</strong></div><i><svg viewBox="0 0 24 24"><path pathLength="1" d="M5 12.500l4.500 4.500L19 7.500"/></svg></i><div><span>Avante</span><b>Venda #315</b><strong>+ R$ 214,90</strong></div></div><div class="par" style="--i:1"><div><span>Banco</span><b>Conta de luz</b><strong>- R$ 412,30</strong></div><i><svg viewBox="0 0 24 24"><path pathLength="1" d="M5 12.500l4.500 4.500L19 7.500"/></svg></i><div><span>Avante</span><b>Energia elétrica</b><strong>- R$ 412,30</strong></div></div><div class="par" style="--i:2"><div><span>Banco</span><b>Pix recebido</b><strong>+ R$ 312,40</strong></div><i><svg viewBox="0 0 24 24"><path pathLength="1" d="M5 12.500l4.500 4.500L19 7.500"/></svg></i><div><span>Avante</span><b>Venda #311, parcela 1</b><strong>+ R$ 312,40</strong></div></div><div class="par" style="--i:3"><div><span>Banco</span><b>Pagamento</b><strong>- R$ 129,90</strong></div><i><svg viewBox="0 0 24 24"><path pathLength="1" d="M5 12.500l4.500 4.500L19 7.500"/></svg></i><div><span>Avante</span><b>Internet da loja</b><strong>- R$ 129,90</strong></div></div></div></div></div></article>
        <article class="quadro quadro-cartoes"><div class="largura quadro-grade"><div class="quadro-texto"><h2>As faturas não pegam você de surpresa</h2><p>Cadastre os cartões da empresa e acompanhe o fechamento, o vencimento e os gastos de cada um.</p><a class="quadro-link" href="<?php echo esc_url( AVS_Page::url( 'maquininhas-e-cartoes' ) ); ?>">Ver maquininhas e cartões</a></div><div class="quadro-peca" aria-hidden="true"><div class="leque"><div class="cartao c3"><svg class="cartao-forma" viewBox="14.5 1.5 25.5 29"><use href="#forma-direita" x="14.5" y="1.5" width="25.5" height="29"/></svg><span class="cartao-marca"><svg viewBox="0 0 40 32"><path d="M15.6 2h7.6c1.2 0 2.2.6 2.8 1.7L39.4 29.1c.2.5-.1.9-.6.9H28.4c-1.4 0-2.6-.8-3.2-2L14.9 3.1c-.2-.5.1-1.1.7-1.1Z"/><path d="M10.6 13.7h8.6L11.9 28.2c-.6 1.1-1.7 1.8-3 1.8H.9c-.5 0-.8-.5-.5-.9l8.3-14.1c.4-.8 1.1-1.3 1.9-1.3Z"/></svg>vante</span><i class="chip"></i><span class="cartao-nome">Compras da loja</span><span class="cartao-fim">•••• 7702</span></div><div class="cartao c2"><svg class="cartao-forma" viewBox="14.5 1.5 25.5 29"><use href="#forma-direita" x="14.5" y="1.5" width="25.5" height="29"/></svg><span class="cartao-marca"><svg viewBox="0 0 40 32"><path d="M15.6 2h7.6c1.2 0 2.2.6 2.8 1.7L39.4 29.1c.2.5-.1.9-.6.9H28.4c-1.4 0-2.6-.8-3.2-2L14.9 3.1c-.2-.5.1-1.1.7-1.1Z"/><path d="M10.6 13.7h8.6L11.9 28.2c-.6 1.1-1.7 1.8-3 1.8H.9c-.5 0-.8-.5-.5-.9l8.3-14.1c.4-.8 1.1-1.3 1.9-1.3Z"/></svg>vante</span><i class="chip"></i><span class="cartao-nome">Viagens</span><span class="cartao-fim">•••• 5518</span></div><div class="cartao c1"><svg class="cartao-forma" viewBox="14.5 1.5 25.5 29"><use href="#forma-direita" x="14.5" y="1.5" width="25.5" height="29"/></svg><span class="cartao-marca"><svg viewBox="0 0 40 32"><path d="M15.6 2h7.6c1.2 0 2.2.6 2.8 1.7L39.4 29.1c.2.5-.1.9-.6.9H28.4c-1.4 0-2.6-.8-3.2-2L14.9 3.1c-.2-.5.1-1.1.7-1.1Z"/><path d="M10.6 13.7h8.6L11.9 28.2c-.6 1.1-1.7 1.8-3 1.8H.9c-.5 0-.8-.5-.5-.9l8.3-14.1c.4-.8 1.1-1.3 1.9-1.3Z"/></svg>vante</span><i class="chip"></i><span class="cartao-nome">Sua Empresa</span><span class="cartao-fim">•••• 4417</span></div></div><div class="folha fatura"><p><span>Fatura atual</span><b class="conta" data-conta="1284.5">R$ 1.284,50</b></p><p><span>Fecha dia</span><b>1</b></p><p><span>Vence dia</span><b>10</b></p></div></div></div></article>
        <article class="quadro quadro-resultado"><div class="largura quadro-grade"><div class="quadro-texto"><h2>No fim das contas, quanto ficou</h2><p>Do total vendido, o Avante desconta os custos e as despesas e mostra o resultado do período.</p><a class="quadro-link" href="<?php echo esc_url( AVS_Page::url( 'dre-gerencial' ) ); ?>">Ver o resultado do mês</a></div><div class="quadro-peca" aria-hidden="true"><div class="folha escada"><p class="" style="--i:0"><span>Receita líquida</span><b class="conta" data-conta="46846.8">R$ 46.846,80</b><i style="--x:0%;--w:100%"></i></p><p class="menos" style="--i:1"><span>Custo dos itens</span><b>- R$ 23.180,40</b><i style="--x:50.5%;--w:49.5%"></i></p><p class="menos" style="--i:2"><span>Despesas</span><b>- R$ 6.240,00</b><i style="--x:37.2%;--w:13.3%"></i></p><p class="fim" style="--i:3"><span>Resultado</span><b class="conta" data-conta="17426.4">R$ 17.426,40</b><i style="--x:0%;--w:37.2%"></i></p></div></div></div></article>
      </div>
      <nav class="fita-menu" aria-label="Partes do financeiro"><button type="button" aria-current="true">Contas a pagar e a receber</button><button type="button">Fluxo de caixa</button><button type="button">Conciliação bancária</button><button type="button">Cartões da empresa</button><button type="button">Resultado do mês</button></nav>
    </div>
  </section>

  <section class="conectado" id="conectado" aria-labelledby="titulo-conectado">
    <div class="largura">
      <div class="conectado-cabeca">
        <h2 id="titulo-conectado">Uma venda no caixa atualiza o resto</h2>
        <p>Ninguém precisa anotar de novo em outro lugar. Conclua a venda e veja o que muda.</p>
      </div>
      <div class="fluxo">
        <div class="caixa">
          <h3>Venda atual</h3>
          <div class="item"><i aria-hidden="true">2</i><p>Caneca de cerâmica<span>2 unidades</span></p><strong>R$ 79,80</strong></div>
          <div class="item"><i aria-hidden="true">1</i><p>Jogo de toalhas<span>1 unidade</span></p><strong>R$ 129,90</strong></div>
          <div class="total"><span>Total</span><strong>R$ 209,70</strong></div>
          <button type="button" class="concluir">Concluir venda</button>
          <p class="so-leitor" role="status"></p>
        </div>
        <div class="trilhos" aria-hidden="true"><div><svg viewBox="0 0 19.7 17.3"><use href="#forma-esquerda" width="19.7" height="17.3"/></svg></div><div><svg viewBox="0 0 19.7 17.3"><use href="#forma-esquerda" width="19.7" height="17.3"/></svg></div><div><svg viewBox="0 0 19.7 17.3"><use href="#forma-esquerda" width="19.7" height="17.3"/></svg></div></div>
        <div class="destinos">
          <div><h3>Estoque</h3><p><span>Canecas</span><b data-de="48" data-ate="46">48</b></p><p><span>Jogos de toalhas</span><b data-de="14" data-ate="13">14</b></p></div>
          <div><h3>Caixa da loja</h3><p><span>Saldo do turno</span><b data-de="200" data-ate="409.7" data-real>R$ 200,00</b></p></div>
          <div><h3>Painel</h3><p><span>Vendas do mês</span><b data-de="46846.8" data-ate="47056.5" data-real>R$ 46.846,80</b></p><p><span>Número de vendas</span><b data-de="312" data-ate="313">312</b></p></div>
        </div>
      </div>
      <p class="aviso">Demonstração com dados de exemplo. Os recursos variam conforme a contratação.</p>
    </div>
  </section>

  <section class="areas" id="recursos" aria-labelledby="titulo-areas">
    <div class="largura">
      <h2 id="titulo-areas">Escolha uma área e veja por dentro</h2>
      <div class="areas-grade">
        <div class="areas-botoes" role="tablist" aria-label="Áreas do sistema" aria-orientation="vertical">
          <button role="tab" type="button" id="aba-vendas" aria-controls="area-vendas" aria-selected="true">Vendas e PDV</button>
          <button role="tab" type="button" id="aba-orcamentos" aria-controls="area-orcamentos" aria-selected="false" tabindex="-1">Orçamentos</button>
          <button role="tab" type="button" id="aba-estoque" aria-controls="area-estoque" aria-selected="false" tabindex="-1">Estoque e compras</button>
          <button role="tab" type="button" id="aba-financeiro" aria-controls="area-financeiro" aria-selected="false" tabindex="-1">Financeiro</button>
          <button role="tab" type="button" id="aba-relatorios" aria-controls="area-relatorios" aria-selected="false" tabindex="-1">Relatórios</button>
        </div>
        <div class="areas-telas">
          <div class="area area-vendas ativo" id="area-vendas"><h3>Vendas e PDV</h3><p>Encontre o produto pelo nome ou pelo código, feche a venda e receba no caixa.</p><a class="area-link" href="<?php echo esc_url( AVS_Page::url( 'sistema-pdv' ) ); ?>">Conhecer o PDV</a><div class="area-fotos"><picture><source media="(max-width: 719px)" srcset="<?php echo esc_url( AVS_URL ); ?>assets/img/pdv-venda-celular.webp"><img src="<?php echo esc_url( AVS_URL ); ?>assets/img/pdv-venda-1440.webp" srcset="<?php echo esc_url( AVS_URL ); ?>assets/img/pdv-venda-1440.webp 1440w, <?php echo esc_url( AVS_URL ); ?>assets/img/pdv-venda-2160.webp 2160w" sizes="(max-width: 1023px) 92vw, 860px" width="1440" height="960" loading="lazy" alt="Tela de atendimento do PDV com produtos de exemplo e a venda atual."></picture></div></div>
          <div class="area area-orcamentos" id="area-orcamentos"><h3>Orçamentos</h3><p>Monte a proposta com produtos e serviços. Quando o cliente aprova, ela vira venda.</p><a class="area-link" href="<?php echo esc_url( AVS_Page::url( 'sistema-de-orcamentos' ) ); ?>">Conhecer os orçamentos</a><div class="area-fotos"><picture><source media="(max-width: 719px)" srcset="<?php echo esc_url( AVS_URL ); ?>assets/img/orcamento-celular.webp"><img src="<?php echo esc_url( AVS_URL ); ?>assets/img/orcamento.webp" srcset="<?php echo esc_url( AVS_URL ); ?>assets/img/orcamento.webp 850w, <?php echo esc_url( AVS_URL ); ?>assets/img/orcamento-grande.webp 1530w" sizes="(max-width: 1023px) 92vw, 860px" width="850" height="616" loading="lazy" alt="Orçamento aprovado com três produtos e o botão Gerar venda."></picture></div></div>
          <div class="area area-estoque" id="area-estoque"><h3>Estoque e compras</h3><p>Veja o que está acabando, registre as movimentações e organize fornecedores e pedidos.</p><a class="area-link" href="<?php echo esc_url( AVS_Page::url( 'controle-de-estoque' ) ); ?>">Conhecer o controle de estoque</a><div class="area-fotos"><picture><img src="<?php echo esc_url( AVS_URL ); ?>assets/img/estoque.webp" srcset="<?php echo esc_url( AVS_URL ); ?>assets/img/estoque.webp 1123w, <?php echo esc_url( AVS_URL ); ?>assets/img/estoque-grande.webp 2021w" sizes="(max-width: 1023px) 92vw, 860px" width="1123" height="640" loading="lazy" alt="Lista de produtos com preço, custo, estoque e disponibilidade."></picture></div></div>
          <div class="area area-financeiro" id="area-financeiro"><h3>Financeiro</h3><p>Contas, bancos, cartões e centros de custo. Também há despesas avulsas, maquininhas e repasses, empréstimos e aplicações.</p><a class="area-link" href="<?php echo esc_url( AVS_Page::url( 'financeiro' ) ); ?>">Conhecer o financeiro</a><div class="area-fotos"><picture><img src="<?php echo esc_url( AVS_URL ); ?>assets/img/receber.webp" srcset="<?php echo esc_url( AVS_URL ); ?>assets/img/receber.webp 1121w, <?php echo esc_url( AVS_URL ); ?>assets/img/receber-grande.webp 2018w" sizes="(max-width: 1023px) 92vw, 860px" width="1121" height="375" loading="lazy" alt="Lista de contas a receber com vencimento, valor e situação."></picture><picture><img src="<?php echo esc_url( AVS_URL ); ?>assets/img/pagar.webp" srcset="<?php echo esc_url( AVS_URL ); ?>assets/img/pagar.webp 1121w, <?php echo esc_url( AVS_URL ); ?>assets/img/pagar-grande.webp 2018w" sizes="(max-width: 1023px) 92vw, 860px" width="1121" height="375" loading="lazy" alt="Lista de contas a pagar com vencimento, valor e situação."></picture></div></div>
          <div class="area area-relatorios" id="area-relatorios"><h3>Relatórios</h3><p>Compare entradas, saídas e resultado no período que você escolher.</p><a class="area-link" href="<?php echo esc_url( AVS_Page::url( 'relatorios-gerenciais' ) ); ?>">Conhecer os relatórios</a><div class="area-fotos"><picture><source media="(max-width: 719px)" srcset="<?php echo esc_url( AVS_URL ); ?>assets/img/dia-celular.webp"><img src="<?php echo esc_url( AVS_URL ); ?>assets/img/dia.webp" srcset="<?php echo esc_url( AVS_URL ); ?>assets/img/dia.webp 1123w, <?php echo esc_url( AVS_URL ); ?>assets/img/dia-grande.webp 2021w" sizes="(max-width: 1023px) 92vw, 860px" width="1123" height="745" loading="lazy" alt="Gráfico de entradas e saídas por dia e o resultado do período."></picture></div></div>
        </div>
      </div>
      <p class="areas-mais">O Avante também reúne os cadastros de clientes e fornecedores e os acessos da equipe, conforme a permissão de cada pessoa.</p>
    </div>
  </section>

  <div class="faixa" aria-hidden="true"><svg viewBox="0 0 1440 280"><path id="onda" d="M-80 150C160 20 400 40 640 130S1180 250 1520 80"/><text dy="13"><textPath href="#onda" startOffset="40"><tspan>PDV e caixa</tspan><tspan>  /  </tspan><tspan>Orçamentos</tspan><tspan>  /  </tspan><tspan>Vendas e clientes</tspan><tspan>  /  </tspan><tspan>Controle de estoque</tspan><tspan>  /  </tspan><tspan>Produtos e etiquetas</tspan><tspan>  /  </tspan><tspan>Contagem de estoque</tspan><tspan>  /  </tspan><tspan>Receitas e produção</tspan><tspan>  /  </tspan><tspan>Contas a pagar e receber</tspan><tspan>  /  </tspan><tspan>Fluxo de caixa</tspan><tspan>  /  </tspan><tspan>Conciliação bancária</tspan><tspan>  /  </tspan><tspan>Maquininhas e cartões</tspan><tspan>  /  </tspan><tspan>Resultado e DRE</tspan><tspan>  /  </tspan><tspan>Relatórios</tspan><tspan>  /  </tspan><tspan>Automações e Radar</tspan><tspan>  /  </tspan><tspan>Equipe e permissões</tspan></textPath></text></svg></div>

  <section class="acesso" aria-labelledby="titulo-acesso">
    <div class="largura acesso-grade">
      <div>
        <h2 id="titulo-acesso">Entre pelo navegador</h2>
        <p>O Avante fica na nuvem. Com internet, você acessa as mesmas informações no computador da loja ou em outro aparelho compatível.</p>
      </div>
      <div class="aparelhos">
        <img class="aparelho-mesa" src="<?php echo esc_url( AVS_URL ); ?>assets/img/pdv-pagar-1440.webp" srcset="<?php echo esc_url( AVS_URL ); ?>assets/img/pdv-pagar-1440.webp 1440w, <?php echo esc_url( AVS_URL ); ?>assets/img/pdv-pagar-2160.webp 2160w" sizes="(max-width: 1023px) 92vw, 860px" width="1440" height="960" loading="lazy" alt="Pagamento de uma venda no computador, com o troco calculado.">
        <img class="aparelho-mao" src="<?php echo esc_url( AVS_URL ); ?>assets/img/painel-celular.webp" width="780" height="1360" loading="lazy" alt="Painel na tela do celular, com vendas, contas a receber e contas a pagar.">
      </div>
    </div>
  </section>

  <section class="duvidas" id="duvidas" aria-labelledby="titulo-duvidas">
    <div class="largura duvidas-grade">
      <h2 id="titulo-duvidas">Perguntas frequentes</h2>
      <div>
        <details><summary>Qual é a diferença entre ERP e PDV?<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 9l7 7 7-7"/></svg></summary><p>O PDV é a tela do balcão, usada para atender e registrar a venda. O ERP cuida do resto da empresa, como estoque, compras e financeiro. No Avante, os dois trabalham juntos.</p></details>
        <details><summary>Preciso entender de tecnologia?<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 9l7 7 7-7"/></svg></summary><p>Não. As telas usam palavras do dia a dia, e há busca e atalhos para chegar rápido ao que você precisa. O tempo para se acostumar depende da sua equipe e da sua rotina.</p></details>
        <details><summary>Funciona no celular?<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 9l7 7 7-7"/></svg></summary><p>O acesso é pelo navegador, com internet, no computador ou em outro aparelho compatível. Para atender no balcão e usar equipamentos, o computador costuma ser melhor.</p></details>
        <details><summary>Quanto custa?<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 9l7 7 7-7"/></svg></summary><p>O valor depende dos recursos que a sua empresa vai usar. Conte como você trabalha pelo WhatsApp e receba uma proposta com o que está incluído.</p></details>
        <details><summary>E notas fiscais, maquininhas e integrações?<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 9l7 7 7-7"/></svg></summary><p>Isso muda conforme a cidade, o estado, a atividade e os equipamentos. Conferimos cada item com você na proposta, antes de contratar.</p></details>
        <details><summary>Como ficam a implantação, a migração de dados e o suporte?<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 9l7 7 7-7"/></svg></summary><p>As condições, os canais e os horários são combinados na proposta. Você sabe o que está incluído antes de começar.</p></details>
      </div>
    </div>
  </section>

  <section class="final" aria-labelledby="titulo-final">
    <svg class="final-logo" aria-hidden="true" viewBox="0 0 40 32"><use class="cheia" href="#forma-esquerda" x="0" y="13.2" width="19.7" height="17.3"/><use class="linha" href="#forma-direita" x="14.5" y="1.5" width="25.5" height="29"/></svg>
    <div class="largura">
      <h2 id="titulo-final">Veja o Avante com a rotina da sua loja</h2>
      <p>Conte pelo WhatsApp como você trabalha. Mostramos o sistema e montamos uma proposta com o que está incluído.</p>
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
