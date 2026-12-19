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
  <title>Fluxo de caixa: entradas, saídas e vencimentos | Avante ERP</title>
  <meta name="description" content="Compare entradas e saídas por período, veja os próximos vencimentos e descubra cedo quando o caixa vai apertar.">
  <link rel="canonical" href="<?php echo esc_url( get_permalink() ); ?>">
  <meta name="theme-color" content="#f1f0eb">
  <meta property="og:type" content="website">
  <meta property="og:locale" content="pt_BR">
  <meta property="og:title" content="Fluxo de caixa: entradas, saídas e vencimentos | Avante ERP">
  <meta property="og:description" content="Compare entradas e saídas por período, veja os próximos vencimentos e descubra cedo quando o caixa vai apertar.">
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
  <script type="application/ld+json">{"@context":"https://schema.org","@type":"BreadcrumbList","itemListElement":[{"@type":"ListItem","position":1,"name":"Início","item":"<?php echo esc_url( AVS_Page::url( 'inicio' ) ); ?>"},{"@type":"ListItem","position":2,"name":"Recursos","item":"<?php echo esc_url( AVS_Page::url( 'recursos' ) ); ?>"},{"@type":"ListItem","position":3,"name":"Fluxo de caixa","item":"<?php echo esc_url( AVS_Page::url( 'fluxo-de-caixa' ) ); ?>"}]}</script>
  <script type="application/ld+json">{"@context":"https://schema.org","@type":"FAQPage","mainEntity":[{"@type":"Question","name":"Qual é a diferença entre fluxo de caixa e lucro?","acceptedAnswer":{"@type":"Answer","text":"O fluxo mostra quando o dinheiro entra e sai. O lucro mostra se a venda valeu a pena. Uma empresa pode ter lucro e, mesmo assim, ficar sem dinheiro em um dia."}},{"@type":"Question","name":"Preciso lançar tudo à mão?","acceptedAnswer":{"@type":"Answer","text":"As vendas e as contas que já estão no Avante alimentam o fluxo. Você só registra o que aconteceu fora delas."}},{"@type":"Question","name":"Consigo levar esses números para uma reunião?","acceptedAnswer":{"@type":"Answer","text":"Sim. Há um relatório do fluxo para o período escolhido."}}]}</script>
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
            <div class="menu-coluna ambar"><p>Estoque e produção</p><ul><li><a href="<?php echo esc_url( AVS_Page::url( 'controle-de-estoque' ) ); ?>"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 20V9h7v11M13 20v-7h7v7M8 9l1.500-5h6L17 13M2.500 20h19"/></svg>Controle de estoque</a></li><li><a href="<?php echo esc_url( AVS_Page::url( 'cadastro-de-produtos' ) ); ?>"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 12L11 4h8.500v8.500L11.500 21zM15.500 8.500h.01"/></svg>Produtos e etiquetas</a></li><li><a href="<?php echo esc_url( AVS_Page::url( 'contagem-de-estoque' ) ); ?>"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 5h12v16H6zM9.500 3h5v4h-5zM9 13.500l2 2 4-4.500"/></svg>Contagem de estoque</a></li><li><a href="<?php echo esc_url( AVS_Page::url( 'ordem-de-producao' ) ); ?>"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 21V10l6 4v-4l6 4V4h4l2 17zM8 17.500h2M13.500 17.500h2"/></svg>Receitas e produção</a></li></ul></div>
            <div class="menu-coluna verde"><p>Financeiro</p><ul><li><a href="<?php echo esc_url( AVS_Page::url( 'contas-a-pagar-e-receber' ) ); ?>"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16v15H4zM4 10.500h16M8.500 3v5M15.500 3v5M8 15l2 2 4-4"/></svg>Contas a pagar e receber</a></li><li><a href="<?php echo esc_url( AVS_Page::url( 'fluxo-de-caixa' ) ); ?>" aria-current="page"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 15L9 9l4 3.500L20 5M15.500 5H20v4.500M4 20h16"/></svg>Fluxo de caixa</a></li><li><a href="<?php echo esc_url( AVS_Page::url( 'conciliacao-bancaria' ) ); ?>"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M10 7H4v10h6M14 7h6v10h-6M8 12h8"/></svg>Conciliação bancária</a></li><li><a href="<?php echo esc_url( AVS_Page::url( 'maquininhas-e-cartoes' ) ); ?>"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 6h16l-2 13H3zM4.300 11h16M7 15.500h4"/></svg>Maquininhas e cartões</a></li><li><a href="<?php echo esc_url( AVS_Page::url( 'dre-gerencial' ) ); ?>"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5h16M4 10h11M4 15h7M4 20h4M16 15.500l2 2 3.500-4"/></svg>Resultado e DRE</a></li></ul></div>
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
  <section class="fn-abre fn-lado azul"><div class="largura fn-abre-grade"><div class="fn-abre-texto"><nav class="trilha" aria-label="Você está em"><a href="<?php echo esc_url( AVS_Page::url( 'recursos' ) ); ?>">Recursos</a><span>Financeiro</span></nav><h1><span class="sobe"><span style="--i:0">Olhe</span></span> <span class="sobe"><span style="--i:1">para</span></span> <span class="sobe"><span style="--i:2">o</span></span> <span class="sobe"><span style="--i:3">caixa</span></span> <span class="sobe"><span style="--i:4">antes</span></span> <span class="sobe"><span style="--i:5">que</span></span> <span class="sobe"><span style="--i:6">ele</span></span> <span class="sobe"><span style="--i:7">aperte.</span></span></h1><p>Veja o que já entrou e saiu e, ao lado, o que ainda vai vencer. Um aperto no dia 20 aparece no dia 5.</p><a class="botao botao-claro" id="zap-abertura" href="https://wa.me/5549920033448?text=Ol%C3%A1%21%20Quero%20conhecer%20o%20Avante%20ERP." target="_blank" rel="noopener"><svg aria-hidden="true"><use href="#conversa"/></svg>Chamar no WhatsApp</a></div><picture class="foto foto-meia tem-celular"><source media="(max-width: 719px)" srcset="<?php echo esc_url( AVS_URL ); ?>assets/img/tela-fluxo-celular.webp"><img src="<?php echo esc_url( AVS_URL ); ?>assets/img/tela-fluxo.webp" srcset="<?php echo esc_url( AVS_URL ); ?>assets/img/tela-fluxo.webp 900w, <?php echo esc_url( AVS_URL ); ?>assets/img/tela-fluxo-grande.webp 1600w" sizes="(max-width: 1023px) 94vw, 700px" width="900" height="690" fetchpriority="high" alt="Fluxo de caixa com valores a receber, a pagar e gráficos do período."></picture></div></section>
  <section class="fn-pontos quadra"><div class="largura"><h2>O passado e os próximos dias, lado a lado</h2><dl><div><dt>O que aconteceu</dt><dd>Entradas e saídas registradas, dia a dia.</dd></div><div><dt>O que vem por aí</dt><dd>Recebimentos e pagamentos em aberto, na data de cada vencimento.</dd></div><div><dt>Sem contar duas vezes</dt><dd>Transferências entre as suas próprias contas ficam de fora do total.</dd></div><div><dt>Por área da empresa</dt><dd>Veja quais centros de custo movimentaram mais dinheiro.</dd></div></dl></div></section>
  <section class="fn-lado forte dir"><div class="largura fn-lado-grade"><div><h2>Uma semana ou três meses</h2><p>Troque o período e compare. A semana mostra o aperto de agora, e o trimestre mostra se ele se repete.</p></div><div class="fn-demo"><div class="folha grafico periodo">
          <div class="folha-topo"><b>Fluxo do período</b><span class="leg azul">Entradas</span><span class="leg laranja">Saídas</span></div>
          <svg viewBox="0 0 600 260" preserveAspectRatio="none" aria-hidden="true"><path class="grade" d="M0 20H600M0 80H600M0 140H600M0 200H600M0 259H600"/><path class="area-entra" d="M0 210L75 176 150 188 225 132 300 146 375 92 450 104 525 52 600 34V260H0Z"/><path class="traco entra" pathLength="1" d="M0 210L75 176 150 188 225 132 300 146 375 92 450 104 525 52 600 34"/><path class="traco sai" pathLength="1" d="M0 236L75 222 150 196 225 214 300 182 375 204 450 168 525 190 600 160"/></svg>
          <div class="periodo-botoes" role="group" aria-label="Período"><button type="button" aria-pressed="false">7 dias</button><button type="button" aria-pressed="true">30 dias</button><button type="button" aria-pressed="false">90 dias</button></div>
        </div>
        <div class="folha trio" aria-live="polite"><p><span>Entradas</span><b>R$ 45.525,20</b></p><p><span>Saídas</span><b>R$ 17.809,30</b></p><p><span>Variação</span><b>R$ 27.715,90</b></p></div></div></div></section>
  <section class="fn-lado ambar esq"><div class="largura fn-lado-grade"><div><h2>Os vencimentos que ainda estão em aberto</h2><p>Quando a linha de pagar sobe antes da linha de receber, é hora de negociar um prazo ou cobrar uma parcela.</p></div><picture class="foto foto-meia foto-janela foto-alta"><img src="<?php echo esc_url( AVS_URL ); ?>assets/img/janela-fluxo-previsto.webp" width="685" height="954" loading="lazy" alt="Gráfico dos vencimentos em aberto, com valores a receber e a pagar por dia."></picture></div></section>
  <section class="duvidas" id="duvidas" aria-labelledby="titulo-duvidas"><div class="largura duvidas-grade"><h2 id="titulo-duvidas">Dúvidas comuns</h2><div><details><summary>Qual é a diferença entre fluxo de caixa e lucro?<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 9l7 7 7-7"/></svg></summary><p>O fluxo mostra quando o dinheiro entra e sai. O lucro mostra se a venda valeu a pena. Uma empresa pode ter lucro e, mesmo assim, ficar sem dinheiro em um dia.</p></details><details><summary>Preciso lançar tudo à mão?<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 9l7 7 7-7"/></svg></summary><p>As vendas e as contas que já estão no Avante alimentam o fluxo. Você só registra o que aconteceu fora delas.</p></details><details><summary>Consigo levar esses números para uma reunião?<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 9l7 7 7-7"/></svg></summary><p>Sim. Há um relatório do fluxo para o período escolhido.</p></details></div></div></section>
  <section class="fn-veja" aria-labelledby="titulo-veja"><div class="largura"><h2 id="titulo-veja">Funciona junto com</h2><ul><li><a href="<?php echo esc_url( AVS_Page::url( 'contas-a-pagar-e-receber' ) ); ?>"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16v15H4zM4 10.500h16M8.500 3v5M15.500 3v5M8 15l2 2 4-4"/></svg><b>Contas a pagar e receber</b><span>Nenhuma conta esquecida. Nenhum recebimento perdido.</span></a></li><li><a href="<?php echo esc_url( AVS_Page::url( 'dre-gerencial' ) ); ?>"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5h16M4 10h11M4 15h7M4 20h4M16 15.500l2 2 3.500-4"/></svg><b>Resultado e DRE</b><span>Vendeu bem. E quanto sobrou?</span></a></li><li><a href="<?php echo esc_url( AVS_Page::url( 'conciliacao-bancaria' ) ); ?>"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M10 7H4v10h6M14 7h6v10h-6M8 12h8"/></svg><b>Conciliação bancária</b><span>O banco e o sistema, finalmente de acordo.</span></a></li></ul></div></section>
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
