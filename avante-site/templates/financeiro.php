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
  <title>Financeiro do Avante ERP: contas, fluxo de caixa e conciliação</title>
  <meta name="description" content="Contas a pagar e a receber, fluxo de caixa, conciliação bancária, cartões, centros de custo e resultado do mês no Avante ERP, da Algorithmus.">
  <link rel="canonical" href="<?php echo esc_url( get_permalink() ); ?>">
  <meta name="theme-color" content="#f1f0eb">
  <meta property="og:type" content="website">
  <meta property="og:locale" content="pt_BR">
  <meta property="og:title" content="Financeiro do Avante ERP: contas, fluxo de caixa e conciliação">
  <meta property="og:description" content="Contas a pagar e a receber, fluxo de caixa, conciliação bancária, cartões, centros de custo e resultado do mês no Avante ERP, da Algorithmus.">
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
            <div class="menu-coluna verde"><p>Financeiro</p><ul><li><a href="<?php echo esc_url( AVS_Page::url( 'contas-a-pagar-e-receber' ) ); ?>"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16v15H4zM4 10.500h16M8.500 3v5M15.500 3v5M8 15l2 2 4-4"/></svg>Contas a pagar e receber</a></li><li><a href="<?php echo esc_url( AVS_Page::url( 'fluxo-de-caixa' ) ); ?>"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 15L9 9l4 3.500L20 5M15.500 5H20v4.500M4 20h16"/></svg>Fluxo de caixa</a></li><li><a href="<?php echo esc_url( AVS_Page::url( 'conciliacao-bancaria' ) ); ?>"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M10 7H4v10h6M14 7h6v10h-6M8 12h8"/></svg>Conciliação bancária</a></li><li><a href="<?php echo esc_url( AVS_Page::url( 'maquininhas-e-cartoes' ) ); ?>"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 6h16l-2 13H3zM4.300 11h16M7 15.500h4"/></svg>Maquininhas e cartões</a></li><li><a href="<?php echo esc_url( AVS_Page::url( 'dre-gerencial' ) ); ?>"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5h16M4 10h11M4 15h7M4 20h4M16 15.500l2 2 3.500-4"/></svg>Resultado e DRE</a></li></ul></div>
            <div class="menu-coluna violeta"><p>Gestão</p><ul><li><a href="<?php echo esc_url( AVS_Page::url( 'relatorios-gerenciais' ) ); ?>"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 20V4M4 20h16M8.500 16v-4M13 16V7.500M17.500 16v-6"/></svg>Relatórios</a></li><li><a href="<?php echo esc_url( AVS_Page::url( 'automacoes' ) ); ?>"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M3.500 4h7l1.500 6H5zM13 14h7l1.500 6h-7zM8.500 10v7H13"/></svg>Automações e Radar</a></li><li><a href="<?php echo esc_url( AVS_Page::url( 'controle-de-acesso' ) ); ?>"><svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l8 3v6c0 5-4 8-8 9.500C8 20 4 17 4 12V6zM9 12l2 2 4-4"/></svg>Equipe e permissões</a></li></ul><svg class="menu-forma" aria-hidden="true"><use href="#forma-esquerda"/></svg></div>
            <a class="menu-destaque" href="<?php echo esc_url( AVS_Page::url( 'financeiro' ) ); ?>" aria-current="page"><b>O financeiro completo</b><span>Do vencimento da conta ao resultado do mês.</span><svg viewBox="0 0 220 90" aria-hidden="true"><path d="M4 70L45 52 82 60 124 34 162 42 216 8"/></svg></a>
            <a class="menu-todos" href="<?php echo esc_url( AVS_Page::url( 'recursos' ) ); ?>">Ver todos os recursos</a>
          </div>
        </div>
      </div>
      <a href="<?php echo esc_url( AVS_Page::url( 'financeiro' ) ); ?>" aria-current="page">Financeiro</a>
      <?php if ( AVS_Page::has( 'blog' ) ) : ?><a href="<?php echo esc_url( AVS_Page::url( 'blog' ) ); ?>">Blog</a><?php endif; ?>
      <a href="#duvidas">Dúvidas</a>
      <a href="https://app.avanteerp.com.br/log-in">Entrar no sistema</a>
      <a class="botao botao-azul menu-zap" href="https://wa.me/5549920033448?text=Ol%C3%A1%21%20Quero%20conhecer%20o%20Avante%20ERP." target="_blank" rel="noopener"><svg aria-hidden="true"><use href="#conversa"/></svg>WhatsApp</a>
    </nav>
  </div>
</header>

<main id="conteudo">
  <section class="fin-abre">
    <div class="largura fin-abre-grade">
      <div>
        <h1><span class="sobe"><span style="--i:0">O</span></span> <span class="sobe"><span style="--i:1">dinheiro</span></span> <span class="sobe"><span style="--i:2">da</span></span> <span class="sobe"><span style="--i:3">empresa,</span></span> <span class="sobe"><span style="--i:4">do</span></span> <span class="sobe"><span style="--i:5">vencimento</span></span> <span class="sobe"><span style="--i:6">ao</span></span> <span class="sobe"><span style="--i:7">resultado.</span></span></h1>
        <p>Contas, bancos, cartões e resultado no mesmo sistema das suas vendas. Você vê o que entra, o que sai e quanto sobra.</p>
        <a class="botao botao-azul" id="zap-abertura" href="https://wa.me/5549920033448?text=Ol%C3%A1%21%20Quero%20conhecer%20o%20financeiro%20do%20Avante%20ERP." target="_blank" rel="noopener"><svg aria-hidden="true"><use href="#conversa"/></svg>Chamar no WhatsApp</a>
      </div>
      <div class="folha baixas" data-saldo="18420">
        <p class="baixas-saldo"><span>Saldo da conta</span><b>R$ 18.420,00</b></p>
        <ul>
          <li data-valor="489"><p><b>Venda #304, parcela 2</b><span>A receber hoje</span></p><strong>+ R$ 489,00</strong><button type="button" data-feito="Recebido">Receber</button></li>
          <li data-valor="-412.3"><p><b>Energia elétrica</b><span>Vence hoje</span></p><strong>- R$ 412,30</strong><button type="button" data-feito="Pago">Pagar</button></li>
          <li data-valor="312.4"><p><b>Venda #311, parcela 1</b><span>A receber hoje</span></p><strong>+ R$ 312,40</strong><button type="button" data-feito="Recebido">Receber</button></li>
          <li data-valor="-129.9"><p><b>Internet da loja</b><span>Vence amanhã</span></p><strong>- R$ 129,90</strong><button type="button" data-feito="Pago">Pagar</button></li>
        </ul>
        <p class="baixas-nota" role="status">Demonstração: dê baixa nas contas e veja o saldo mudar.</p>
      </div>
    </div>
  </section>

  <section class="funcoes" aria-labelledby="titulo-funcoes">
    <div class="largura">
      <h2 id="titulo-funcoes">Tudo o que o financeiro do Avante faz</h2>
      <div class="funcao-grupo verde">
        <h3>O que vence e o que entra</h3>
        <dl>
          <div><dt>Contas a pagar</dt><dd>Veja o que vence hoje, nos próximos dias e o que passou do prazo.</dd></div>
          <div><dt>Contas a receber</dt><dd>Acompanhe as parcelas das vendas e dê baixa quando o dinheiro entrar.</dd></div>
          <div><dt>Despesas avulsas</dt><dd>Registre o gasto do dia que não tinha uma conta cadastrada.</dd></div>
          <div><dt>Contratos</dt><dd>Reúna os contratos da empresa no mesmo lugar das contas.</dd></div>
        </dl>
      </div>
      <div class="funcao-grupo azul">
        <h3>Quanto tem e onde está</h3>
        <dl>
          <div><dt>Contas e bancos</dt><dd>Consulte o saldo de cada conta e do caixa, e registre transferências.</dd></div>
          <div><dt>Fluxo de caixa</dt><dd>Compare entradas e saídas no período que você escolher.</dd></div>
          <div><dt>Movimentações</dt><dd>Encontre cada entrada, saída e estorno por data.</dd></div>
          <div><dt>Aplicações financeiras</dt><dd>Acompanhe o que está aplicado, separado do dinheiro do dia.</dd></div>
        </dl>
      </div>
      <div class="funcao-grupo violeta">
        <h3>O que banco e cartões dizem</h3>
        <dl>
          <div><dt>Conciliação bancária</dt><dd>Importe o extrato e confira com os lançamentos do sistema.</dd></div>
          <div><dt>Cartões da empresa</dt><dd>Veja a fatura, o fechamento e o vencimento de cada cartão.</dd></div>
          <div><dt>Maquininhas e repasses</dt><dd>Acompanhe o que foi vendido no cartão e o que falta cair na conta.</dd></div>
          <div><dt>Empréstimos e consórcios</dt><dd>Registre os compromissos mais longos da empresa.</dd></div>
        </dl>
      </div>
      <div class="funcao-grupo ambar">
        <h3>Para onde foi e quanto sobrou</h3>
        <dl>
          <div><dt>Resumo financeiro</dt><dd>Contas, saldos e movimentos do período em uma tela.</dd></div>
          <div><dt>Centros de custo</dt><dd>Separe os gastos por área da empresa.</dd></div>
          <div><dt>Operações financeiras</dt><dd>Classifique cada entrada e saída para saber do que se trata.</dd></div>
          <div><dt>Resultado do período</dt><dd>Veja o que ficou depois dos custos e das despesas.</dd></div>
        </dl>
      </div>
      <p class="funcoes-nota">Os recursos variam conforme a contratação. Equipamentos e integrações são conferidos na proposta.</p>
    </div>
  </section>

  <section class="fin-contas" id="contas" aria-labelledby="titulo-contas">
    <div class="largura">
      <div class="fin-contas-cabeca">
        <h2 id="titulo-contas">A conta certa, no dia certo</h2>
        <div class="troca" role="tablist" aria-label="Escolha a lista">
          <button role="tab" type="button" id="aba-pagar" aria-controls="lista-pagar" aria-selected="true">Contas a pagar</button>
          <button role="tab" type="button" id="aba-receber" aria-controls="lista-receber" aria-selected="false" tabindex="-1">Contas a receber</button>
        </div>
        <a class="quadro-link" href="<?php echo esc_url( AVS_Page::url( 'contas-a-pagar-e-receber' ) ); ?>">Ver contas a pagar e a receber</a>
      </div>
      <div class="troca-telas">
        <div class="troca-tela ativo" id="lista-pagar"><p>Fornecedores, aluguel, energia e parcelas em uma lista só, pela data de vencimento. O que passou do prazo fica à vista.</p><img class="tela" src="<?php echo esc_url( AVS_URL ); ?>assets/img/pagar.webp" srcset="<?php echo esc_url( AVS_URL ); ?>assets/img/pagar.webp 1121w, <?php echo esc_url( AVS_URL ); ?>assets/img/pagar-grande.webp 2018w" sizes="(max-width: 1247px) 96vw, 1200px" width="1121" height="375" loading="lazy" alt="Lista de contas a pagar com vencimento, valor e situação."><ul class="contas-lista"><li><b>Fornecedor de utilidades, parcela 2</b><strong>R$ 860,00</strong><span>Vence em 15/12</span></li><li><b>Energia elétrica</b><strong>R$ 412,30</strong><span>Vence em 16/12</span></li><li><b>Internet da loja</b><strong>R$ 129,90</strong><span>Vence em 17/12</span></li><li><b>Embalagens e sacolas</b><strong>R$ 245,60</strong><span>Vence em 18/12</span></li><li><b>Serviços de contabilidade</b><strong>R$ 500,00</strong><span>Vence em 19/12</span></li></ul></div>
        <div class="troca-tela" id="lista-receber"><p>As parcelas das vendas chegam aqui com a data de cada uma. Você sabe quem falta pagar e quanto vai entrar.</p><img class="tela" src="<?php echo esc_url( AVS_URL ); ?>assets/img/receber.webp" srcset="<?php echo esc_url( AVS_URL ); ?>assets/img/receber.webp 1121w, <?php echo esc_url( AVS_URL ); ?>assets/img/receber-grande.webp 2018w" sizes="(max-width: 1247px) 96vw, 1200px" width="1121" height="375" loading="lazy" alt="Lista de contas a receber com vencimento, valor e situação."><ul class="contas-lista"><li><b>Venda #304, parcela 2</b><strong>R$ 489,00</strong><span>Vence em 12/12</span></li><li><b>Venda #311, parcela 1</b><strong>R$ 312,40</strong><span>Vence em 14/12</span></li><li><b>Venda #298, parcela 3</b><strong>R$ 658,00</strong><span>Vence em 15/12</span></li><li><b>Venda #315</b><strong>R$ 214,90</strong><span>Vence em 15/12</span></li><li><b>Venda #302, parcela 2</b><strong>R$ 542,00</strong><span>Vence em 16/12</span></li></ul></div>
      </div>
    </div>
  </section>

  <section class="quadro quadro-fluxo" id="fluxo" aria-labelledby="titulo-fluxo">
    <div class="largura quadro-grade">
      <div class="quadro-texto">
        <h2 id="titulo-fluxo">Perceba cedo quando o caixa aperta</h2>
        <p>Escolha o período e compare o que entrou com o que saiu. Transferências entre as suas contas ficam de fora, para não confundir o total.</p>
        <a class="quadro-link" href="<?php echo esc_url( AVS_Page::url( 'fluxo-de-caixa' ) ); ?>">Ver o fluxo de caixa</a>
      </div>
      <div class="quadro-peca">
        <div class="folha grafico periodo">
          <div class="folha-topo"><b>Fluxo do período</b><span class="leg azul">Entradas</span><span class="leg laranja">Saídas</span></div>
          <svg viewBox="0 0 600 260" preserveAspectRatio="none" aria-hidden="true"><path class="grade" d="M0 20H600M0 80H600M0 140H600M0 200H600M0 259H600"/><path class="area-entra" d="M0 210L75 176 150 188 225 132 300 146 375 92 450 104 525 52 600 34V260H0Z"/><path class="traco entra" pathLength="1" d="M0 210L75 176 150 188 225 132 300 146 375 92 450 104 525 52 600 34"/><path class="traco sai" pathLength="1" d="M0 236L75 222 150 196 225 214 300 182 375 204 450 168 525 190 600 160"/></svg>
          <div class="periodo-botoes" role="group" aria-label="Período"><button type="button" aria-pressed="false">7 dias</button><button type="button" aria-pressed="true">30 dias</button><button type="button" aria-pressed="false">90 dias</button></div>
        </div>
        <div class="folha trio" aria-live="polite"><p><span>Entradas</span><b>R$ 45.525,20</b></p><p><span>Saídas</span><b>R$ 17.809,30</b></p><p><span>Variação</span><b>R$ 27.715,90</b></p></div>
      </div>
    </div>
  </section>

  <section class="quadro quadro-conciliacao" id="conciliacao" aria-labelledby="titulo-conciliacao">
    <div class="largura quadro-grade">
      <div class="quadro-texto">
        <h2 id="titulo-conciliacao">Cada linha do banco encontra o seu par</h2>
        <p>Importe o extrato e ligue cada movimento ao lançamento do Avante. O que ainda não tem par fica em "A conferir".</p>
        <p class="conferidos" role="status"><b>0 de 3</b> movimentos conferidos</p>
        <a class="quadro-link" href="<?php echo esc_url( AVS_Page::url( 'conciliacao-bancaria' ) ); ?>">Ver a conciliação bancária</a>
      </div>
      <div class="quadro-peca pares conferir">
        <div class="par aberto"><div><span>Banco</span><b>Pix recebido</b><strong>+ R$ 214,90</strong></div><button type="button">Conciliar<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12.500l4.500 4.500L19 7.500"/></svg></button><div><span>Avante</span><b>Venda #315</b><strong>+ R$ 214,90</strong></div></div>
        <div class="par aberto"><div><span>Banco</span><b>Conta de luz</b><strong>- R$ 412,30</strong></div><button type="button">Conciliar<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12.500l4.500 4.500L19 7.500"/></svg></button><div><span>Avante</span><b>Energia elétrica</b><strong>- R$ 412,30</strong></div></div>
        <div class="par aberto"><div><span>Banco</span><b>Pagamento</b><strong>- R$ 129,90</strong></div><button type="button">Conciliar<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12.500l4.500 4.500L19 7.500"/></svg></button><div><span>Avante</span><b>Internet da loja</b><strong>- R$ 129,90</strong></div></div>
      </div>
    </div>
  </section>

  <section class="quadro quadro-cartoes" id="bancos" aria-labelledby="titulo-bancos">
    <div class="largura quadro-grade">
      <div class="quadro-texto">
        <h2 id="titulo-bancos">Banco, caixa e cartão lado a lado</h2>
        <p>Consulte o saldo de cada conta sem abrir vários aplicativos. Nos cartões da empresa, veja a fatura atual, o dia em que fecha e o dia em que vence.</p>
        <a class="quadro-link" href="<?php echo esc_url( AVS_Page::url( 'maquininhas-e-cartoes' ) ); ?>">Ver maquininhas e cartões</a>
      </div>
      <div class="quadro-peca bancos" aria-hidden="true">
        <div class="folha saldos"><p><span>Conta do banco</span><b class="conta" data-conta="18420">R$ 18.420,00</b><i style="--w:100%"></i></p><p><span>Aplicação</span><b class="conta" data-conta="6000">R$ 6.000,00</b><i style="--w:32.6%"></i></p><p><span>Caixa da loja</span><b class="conta" data-conta="1240">R$ 1.240,00</b><i style="--w:6.7%"></i></p></div>
        <div class="bancos-cartao">
          <div class="cartao"><svg class="cartao-forma" viewBox="14.5 1.5 25.5 29"><use href="#forma-direita" x="14.5" y="1.5" width="25.5" height="29"/></svg><span class="cartao-marca"><svg viewBox="0 0 40 32"><path d="M15.6 2h7.6c1.2 0 2.2.6 2.8 1.7L39.4 29.1c.2.5-.1.9-.6.9H28.4c-1.4 0-2.6-.8-3.2-2L14.9 3.1c-.2-.5.1-1.1.7-1.1Z"/><path d="M10.6 13.7h8.6L11.9 28.2c-.6 1.1-1.7 1.8-3 1.8H.9c-.5 0-.8-.5-.5-.9l8.3-14.1c.4-.8 1.1-1.3 1.9-1.3Z"/></svg>vante</span><i class="chip"></i><span class="cartao-nome">Sua Empresa</span><span class="cartao-fim">•••• 4417</span></div>
          <div class="folha fatura"><p><span>Fatura atual</span><b class="conta" data-conta="1284.5">R$ 1.284,50</b></p><p><span>Fecha dia</span><b>1</b></p><p><span>Vence dia</span><b>10</b></p></div>
        </div>
      </div>
    </div>
  </section>

  <section class="quadro quadro-resultado" id="resultado" aria-labelledby="titulo-resultado">
    <div class="largura quadro-grade">
      <div class="quadro-texto">
        <h2 id="titulo-resultado">Quanto sobrou, e para onde foi o resto</h2>
        <p>O Avante desconta os custos e as despesas do que foi vendido. Com os centros de custo, você vê quais áreas da empresa gastaram mais.</p>
        <a class="quadro-link" href="<?php echo esc_url( AVS_Page::url( 'dre-gerencial' ) ); ?>">Ver o resultado do mês</a>
      </div>
      <div class="quadro-peca" aria-hidden="true">
        <div class="folha escada"><p style="--i:0"><span>Receita líquida</span><b class="conta" data-conta="46846.8">R$ 46.846,80</b><i style="--x:0%;--w:100%"></i></p><p class="menos" style="--i:1"><span>Custo dos itens</span><b>- R$ 23.180,40</b><i style="--x:50.5%;--w:49.5%"></i></p><p class="menos" style="--i:2"><span>Despesas</span><b>- R$ 6.240,00</b><i style="--x:37.2%;--w:13.3%"></i></p><p class="fim" style="--i:3"><span>Resultado</span><b class="conta" data-conta="17426.4">R$ 17.426,40</b><i style="--x:0%;--w:37.2%"></i></p></div>
        <div class="folha centros"><b>Despesas por centro de custo</b><div class="centros-barra"><i style="--w:52.6%"></i><i style="--w:26.3%"></i><i style="--w:21.1%"></i></div><div class="centros-nomes"><p><span>Loja</span><b>R$ 3.280,00</b></p><p><span>Entregas</span><b>R$ 1.640,00</b></p><p><span>Escritório</span><b>R$ 1.320,00</b></p></div></div>
      </div>
    </div>
  </section>

  <section class="duvidas" id="duvidas" aria-labelledby="titulo-duvidas">
    <div class="largura duvidas-grade">
      <h2 id="titulo-duvidas">Dúvidas sobre o financeiro</h2>
      <div>
        <details><summary>Preciso entender de contabilidade?<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 9l7 7 7-7"/></svg></summary><p>Não. O financeiro do Avante é gerencial: ajuda você a acompanhar o dia a dia da empresa. Ele não substitui o trabalho do seu contador.</p></details>
        <details><summary>O Avante se conecta sozinho ao meu banco?<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 9l7 7 7-7"/></svg></summary><p>Para conciliar, você importa o extrato do banco. Integrações são conferidas com você na proposta, antes de contratar.</p></details>
        <details><summary>Quem da equipe consegue ver o financeiro?<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 9l7 7 7-7"/></svg></summary><p>Cada pessoa tem o próprio acesso, conforme as permissões. Quem atende no balcão não precisa ver os saldos da empresa.</p></details>
        <details><summary>Consigo trazer as contas que já controlo em planilha?<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 9l7 7 7-7"/></svg></summary><p>A migração de dados é conferida na proposta, conforme o que você tem hoje. Conte pelo WhatsApp como é o seu controle.</p></details>
      </div>
    </div>
  </section>

  <section class="final" aria-labelledby="titulo-final">
    <svg class="final-logo" aria-hidden="true" viewBox="0 0 40 32"><use class="cheia" href="#forma-esquerda" x="0" y="13.2" width="19.7" height="17.3"/><use class="linha" href="#forma-direita" x="14.5" y="1.5" width="25.5" height="29"/></svg>
    <div class="largura">
      <h2 id="titulo-final">Traga as contas da sua empresa para a conversa</h2>
      <p>Conte pelo WhatsApp como você cuida do financeiro hoje. Mostramos como fica no Avante e montamos uma proposta.</p>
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
