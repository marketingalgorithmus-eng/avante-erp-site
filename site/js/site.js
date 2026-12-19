// Menu: a lista de recursos abre com clique ou mouse; no celular, o menu inteiro abre pelo botão
const botaoMenu = document.querySelector('.menu-abrir'), menuTopo = document.getElementById('menu');
if (menuTopo) {
  const grupo = menuTopo.querySelector('.menu-grupo'), botaoLista = grupo.querySelector('button'), largo = matchMedia('(min-width: 1024px)');
  const lista = v => botaoLista.setAttribute('aria-expanded', v);
  const gaveta = v => { menuTopo.classList.toggle('aberto', v); botaoMenu.setAttribute('aria-expanded', v); botaoMenu.textContent = v ? 'Fechar' : 'Menu'; if (!v) lista(false); };
  const fechar = () => { gaveta(false); lista(false); };
  let espera, pelaPassagem = false;
  botaoMenu.addEventListener('click', () => gaveta(!menuTopo.classList.contains('aberto')));
  botaoLista.addEventListener('click', () => {
    if (pelaPassagem) { pelaPassagem = false; return; }
    lista(botaoLista.getAttribute('aria-expanded') !== 'true');
  });
  grupo.addEventListener('pointerenter', e => { if (e.pointerType !== 'mouse' || !largo.matches) return; clearTimeout(espera); if (botaoLista.getAttribute('aria-expanded') !== 'true') { pelaPassagem = true; lista(true); } });
  grupo.addEventListener('pointerleave', e => { if (e.pointerType !== 'mouse' || !largo.matches) return; pelaPassagem = false; espera = setTimeout(() => lista(false), 220); });
  grupo.addEventListener('focusout', e => { if (largo.matches && e.relatedTarget && !grupo.contains(e.relatedTarget)) lista(false); });
  document.addEventListener('click', e => { if (!e.target.closest('.topo')) fechar(); });
  menuTopo.addEventListener('click', e => { if (e.target.closest('a')) fechar(); });
  document.addEventListener('keydown', e => {
    if (e.key !== 'Escape') return;
    if (botaoLista.getAttribute('aria-expanded') === 'true') { lista(false); botaoLista.focus(); }
    else if (menuTopo.classList.contains('aberto')) { gaveta(false); botaoMenu.focus(); }
  });
  largo.addEventListener('change', fechar);
}

// Frase de entrada: sai sozinha depois da última palavra, ou na hora se a pessoa clicar, rolar ou usar o teclado
const raiz = document.documentElement;
if (raiz.classList.contains('entrando')) {
  const entrada = document.querySelector('.entrada');
  const gestos = ['pointerdown', 'wheel', 'touchmove', 'keydown'];
  let saiu = false;
  const sair = () => {
    if (saiu) return;
    saiu = true;
    gestos.forEach(g => removeEventListener(g, sair));
    entrada.classList.add('saindo');
    raiz.classList.remove('esperando');
    setTimeout(() => raiz.classList.remove('entrando'), 650);
  };
  gestos.forEach(g => addEventListener(g, sair, { passive: true }));
  entrada.querySelector('span:last-child').addEventListener('animationend', () => setTimeout(sair, 550));
  setTimeout(sair, 3500);
}

// Áreas do sistema: clique, toque ou setas do teclado trocam a tela
for (const lista of document.querySelectorAll('[role=tablist]')) {
  const botoes = [...lista.querySelectorAll('[role=tab]')];
  const telas = botoes.map(b => document.getElementById(b.getAttribute('aria-controls')));
  telas.forEach((t, i) => { t.setAttribute('role', 'tabpanel'); t.setAttribute('aria-labelledby', botoes[i].id); t.tabIndex = 0; });
  const abrir = n => botoes.forEach((b, i) => {
    b.setAttribute('aria-selected', i === n);
    b.tabIndex = i === n ? 0 : -1;
    telas[i].classList.toggle('ativo', i === n);
    if (i === n) lista.scrollTo({ left: b.offsetLeft - lista.offsetLeft - 20 });
  });
  botoes.forEach((b, i) => b.addEventListener('click', () => abrir(i)));
  lista.addEventListener('keydown', e => {
    const atual = botoes.indexOf(document.activeElement), fim = botoes.length - 1;
    const n = { ArrowRight: atual + 1, ArrowDown: atual + 1, ArrowLeft: atual - 1, ArrowUp: atual - 1, Home: 0, End: fim }[e.key];
    if (n === undefined) return;
    e.preventDefault();
    const novo = (n + botoes.length) % botoes.length;
    abrir(novo); botoes[novo].focus();
  });
}

// Link do menu para uma área: abre a aba certa
const abrirArea = () => {
  const area = /^#area-\w+$/.test(location.hash) && document.querySelector(location.hash);
  if (!area) return;
  document.getElementById(area.getAttribute('aria-labelledby'))?.click();
  document.getElementById('recursos').scrollIntoView();
};
addEventListener('hashchange', abrirArea);
addEventListener('load', () => setTimeout(abrirArea));
// Clicar de novo no mesmo link não muda o endereço, então abre por aqui
document.addEventListener('click', e => { const a = e.target.closest('a[href*="#area-"]'); if (a && a.hash === location.hash && a.pathname === location.pathname) { e.preventDefault(); abrirArea(); } });

// Celular: o botão fixo some enquanto o da abertura ou o do final está na tela
const fixo = document.querySelector('.zap-fixo');
const botoesNaPagina = [document.getElementById('zap-abertura'), document.getElementById('zap-final')].filter(Boolean);
if (fixo && 'IntersectionObserver' in window) {
  const visiveis = new Set();
  const olho = new IntersectionObserver(lista => {
    for (const e of lista) visiveis[e.isIntersecting ? 'add' : 'delete'](e.target);
    fixo.classList.toggle('recolhido', visiveis.size > 0);
  });
  botoesNaPagina.forEach(b => olho.observe(b));
}

// Uma venda atualiza o resto: ao concluir, estoque, caixa e painel mudam
const fluxo = document.querySelector('.fluxo');
if (fluxo) {
  const botao = fluxo.querySelector('.concluir'), recado = fluxo.querySelector('[role=status]');
  const destinos = [...fluxo.querySelectorAll('.destinos > div')];
  const calmo = matchMedia('(prefers-reduced-motion: reduce)');
  const escrever = (b, v) => { b.textContent = 'real' in b.dataset ? 'R$ ' + v.toLocaleString('pt-BR', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) : Math.round(v); };
  const contar = b => {
    const de = +b.dataset.de, ate = +b.dataset.ate, inicio = performance.now();
    if (calmo.matches) return escrever(b, ate);
    const passo = t => {
      const p = Math.min(1, Math.max(0, (t - inicio) / 600));
      escrever(b, de + (ate - de) * (1 - (1 - p) ** 3));
      if (p < 1) requestAnimationFrame(passo);
    };
    requestAnimationFrame(passo);
  };
  let feita = false, ocupada = false;
  const concluir = () => {
    if (feita) return;
    ocupada = feita = true;
    fluxo.classList.add('andando');
    botao.textContent = 'Venda concluída';
    destinos.forEach((d, i) => setTimeout(() => {
      d.classList.add('mudou');
      d.querySelectorAll('b').forEach(contar);
    }, calmo.matches ? 0 : 600 + i * 220));
    setTimeout(() => {
      ocupada = false;
      fluxo.classList.remove('andando');
      botao.textContent = 'Ver de novo';
      recado.textContent = 'Venda concluída. Estoque, caixa e painel atualizados.';
    }, calmo.matches ? 0 : 1900);
  };
  botao.addEventListener('click', () => {
    if (ocupada) return;
    if (!feita) return concluir();
    ocupada = true;
    feita = false;
    recado.textContent = '';
    botao.textContent = 'Concluir venda';
    destinos.forEach(d => { d.classList.remove('mudou'); d.querySelectorAll('b').forEach(b => escrever(b, +b.dataset.de)); });
    setTimeout(concluir, calmo.matches ? 0 : 500);
  });
  // Na primeira vez, a venda acontece sozinha quando aparece
  if ('IntersectionObserver' in window && !calmo.matches) {
    const olhoVenda = new IntersectionObserver(([e]) => {
      if (!e.isIntersecting) return;
      olhoVenda.disconnect();
      setTimeout(concluir, 900);
    }, { threshold: .7 });
    olhoVenda.observe(fluxo.querySelector('.caixa'));
  }
}

// Financeiro: cada quadro se monta quando aparece, e os valores contam até o total
const quadros = [...document.querySelectorAll('.quadro')];
if (quadros.length) {
  const financeiro = document.querySelector('.financeiro'), menu = [...document.querySelectorAll('.fita-menu button')];
  const parado = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const reais = v => 'R$ ' + v.toLocaleString('pt-BR', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
  const somar = b => {
    const ate = +b.dataset.conta, inicio = performance.now();
    const passo = t => {
      const p = Math.min(1, Math.max(0, (t - inicio) / 1300));
      b.textContent = reais(ate * (1 - (1 - p) ** 3));
      if (p < 1) requestAnimationFrame(passo);
    };
    requestAnimationFrame(passo);
  };
  if (parado || !('IntersectionObserver' in window)) quadros.forEach(q => q.classList.add('visto'));
  else {
    const olhoQuadros = new IntersectionObserver(lista => lista.forEach(e => {
      if (!e.isIntersecting) return;
      olhoQuadros.unobserve(e.target);
      e.target.classList.add('visto');
      e.target.querySelectorAll('[data-conta]').forEach(somar);
    }), { threshold: .3 });
    quadros.forEach(q => olhoQuadros.observe(q));
  }
  // Menu dos quadros, na página inicial: marca o atual e leva até o escolhido
  if (financeiro) {
  const atual = new IntersectionObserver(lista => lista.forEach(e => {
    if (!e.isIntersecting) return;
    menu.forEach((b, i) => i === quadros.indexOf(e.target) ? b.setAttribute('aria-current', 'true') : b.removeAttribute('aria-current'));
  }), { threshold: .55 });
  quadros.forEach(q => atual.observe(q));
  menu.forEach((b, i) => b.addEventListener('click', () => {
    const r = financeiro.getBoundingClientRect(), curso = r.height - innerHeight;
    scrollTo({ top: r.top + scrollY + curso * (.06 + i * .22), behavior: parado ? 'instant' : 'smooth' });
  }));
  }
}

// Faixa dos recursos: o texto corre pela onda conforme a rolagem
const faixa = document.querySelector('.faixa');
if (faixa && 'IntersectionObserver' in window && !matchMedia('(prefers-reduced-motion: reduce)').matches) {
  const trilho = faixa.querySelector('textPath');
  let pedido = 0;
  const correr = () => {
    pedido = 0;
    const r = faixa.getBoundingClientRect(), p = (innerHeight - r.top) / (innerHeight + r.height);
    trilho.setAttribute('startOffset', Math.round(260 - 1500 * Math.min(1, Math.max(0, p))));
  };
  const pedir = () => { pedido ||= requestAnimationFrame(correr); };
  new IntersectionObserver(([e]) => {
    if (e.isIntersecting) { addEventListener('scroll', pedir, { passive: true }); pedir(); } else removeEventListener('scroll', pedir);
  }).observe(faixa);
}
