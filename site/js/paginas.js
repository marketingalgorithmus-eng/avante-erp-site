const semMovimento = matchMedia('(prefers-reduced-motion: reduce)');
const emReais = v => 'R$ ' + v.toLocaleString('pt-BR', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
// Chama desenhar(0 a 1) até o fim; devolve uma função que cancela
const animar = (tempo, desenhar) => {
  if (semMovimento.matches) { desenhar(1); return () => {}; }
  const inicio = performance.now();
  let id;
  const passo = t => {
    const p = Math.min(1, Math.max(0, (t - inicio) / tempo));
    desenhar(1 - (1 - p) ** 3);
    if (p < 1) id = requestAnimationFrame(passo);
  };
  id = requestAnimationFrame(passo);
  return () => cancelAnimationFrame(id);
};

// Baixas: cada conta paga ou recebida muda o saldo; clicar de novo desfaz
const baixas = document.querySelector('.baixas');
if (baixas) {
  const mostra = baixas.querySelector('.baixas-saldo b'), nota = baixas.querySelector('.baixas-nota');
  let saldo = +baixas.dataset.saldo, visto = saldo, parar = () => {};
  baixas.querySelectorAll('li').forEach(li => {
    const botao = li.querySelector('button'), antes = botao.textContent, nome = li.querySelector('b').textContent;
    botao.setAttribute('aria-label', `${antes}: ${nome}`);
    botao.addEventListener('click', () => {
      const feito = li.classList.toggle('feito');
      botao.textContent = feito ? botao.dataset.feito : antes;
      botao.setAttribute('aria-label', `${botao.textContent}: ${nome}${feito ? '. Clique para desfazer' : ''}`);
      saldo += feito ? +li.dataset.valor : -li.dataset.valor;
      const de = visto, ate = saldo;
      parar();
      parar = animar(600, p => { visto = de + (ate - de) * p; mostra.textContent = emReais(visto); });
      nota.textContent = `Saldo atualizado: ${emReais(saldo)}. Clique de novo para desfazer.`;
    });
  });
}

// Fluxo de caixa: o gráfico se transforma no período escolhido
const periodo = document.querySelector('.periodo');
if (periodo) {
  const dados = [
    { entra: [190, 150, 168, 120, 138, 96, 70, 84, 58], sai: [228, 214, 222, 186, 204, 196, 172, 188, 176], soma: [10982.4, 4310.2] },
    { entra: [210, 176, 188, 132, 146, 92, 104, 52, 34], sai: [236, 222, 196, 214, 182, 204, 168, 190, 160], soma: [45525.2, 17809.3] },
    { entra: [172, 190, 140, 156, 108, 124, 78, 66, 40], sai: [206, 178, 198, 150, 176, 162, 140, 158, 128], soma: [128940.6, 61275.1] }
  ];
  const linha = l => l.map((y, i) => `${i ? (i === 1 ? 'L' : ' ') : 'M'}${i * 75} ${y.toFixed(1)}`).join('');
  const [area, entra, sai] = ['.area-entra', '.entra.traco', '.sai.traco'].map(s => periodo.querySelector(s));
  const botoes = [...periodo.querySelectorAll('button')], totais = [...periodo.parentElement.querySelectorAll('.trio b')];
  let agora = dados[1], parar = () => {};
  botoes.forEach((b, n) => b.addEventListener('click', () => {
    botoes.forEach(x => x.setAttribute('aria-pressed', x === b));
    const de = agora, ate = dados[n], meio = (a, z, p) => a.map((v, i) => v + (z[i] - v) * p);
    parar();
    parar = animar(700, p => {
      agora = { entra: meio(de.entra, ate.entra, p), sai: meio(de.sai, ate.sai, p), soma: meio(de.soma, ate.soma, p) };
      entra.setAttribute('d', linha(agora.entra));
      sai.setAttribute('d', linha(agora.sai));
      area.setAttribute('d', linha(agora.entra) + 'V260H0Z');
      [agora.soma[0], agora.soma[1], agora.soma[0] - agora.soma[1]].forEach((v, i) => { totais[i].textContent = emReais(v); });
    });
  }));
}

// Conciliação: cada clique une o movimento do banco ao lançamento
const conferir = document.querySelector('.conferir');
if (conferir) {
  const pares = [...conferir.children], recado = document.querySelector('.conferidos');
  pares.forEach(par => {
    const botao = par.querySelector('button'), texto = botao.firstChild, nome = par.querySelector('div:last-child b').textContent;
    const rotulo = () => botao.setAttribute('aria-label', `${texto.data}: ${nome}`);
    rotulo();
    botao.addEventListener('click', () => {
      texto.data = par.classList.toggle('unido') ? 'Feito' : 'Conciliar';
      rotulo();
      recado.innerHTML = `<b>${pares.filter(p => p.classList.contains('unido')).length} de ${pares.length}</b> movimentos conferidos`;
    });
  });
}

// Preço: custo e acréscimo formam o preço, o lucro e a margem
const preco = document.querySelector('.preco');
if (preco) {
  const ve = id => preco.querySelector('#' + id), custo = ve('custo'), acrescimo = ve('acrescimo');
  const contar = () => {
    const c = +custo.value, a = +acrescimo.value, p = c * (1 + a / 100);
    ve('custo-v').textContent = emReais(c);
    ve('acrescimo-v').textContent = a + '%';
    ve('preco-v').textContent = emReais(p);
    ve('lucro-v').textContent = emReais(p - c);
    ve('margem-v').textContent = ((p - c) / p * 100).toLocaleString('pt-BR', { maximumFractionDigits: 1 }) + '%';
    [custo, acrescimo].forEach(i => i.style.setProperty('--p', (i.value - i.min) / (i.max - i.min) * 100 + '%'));
  };
  preco.addEventListener('input', contar);
  contar();
}

// Blog: filtra os textos por assunto
const filtros = [...document.querySelectorAll('.filtros button')];
if (filtros.length) {
  const textos = [...document.querySelectorAll('.texto')], recado = document.getElementById('filtro-recado');
  filtros.forEach((b, n) => b.addEventListener('click', () => {
    const trocar = () => {
      filtros.forEach(x => x.setAttribute('aria-pressed', x === b));
      textos.forEach(t => { t.hidden = n > 0 && t.dataset.categoria !== b.textContent; });
    };
    if (document.startViewTransition && !semMovimento.matches) document.startViewTransition(trocar); else trocar();
    const total = textos.filter(t => !n || t.dataset.categoria === b.textContent).length;
    recado.textContent = total === 1 ? '1 texto' : `${total} textos`;
  }));
}
