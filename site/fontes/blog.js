// Textos de exemplo do blog e os desenhos das capas, feitos com as formas da logo
const forma = (lado, x, y, l, cls) => lado === 'd'
  ? `<use href="#forma-direita" class="${cls}" x="${x}" y="${y}" width="${l}" height="${l * 29 / 25.5}"/>`
  : `<use href="#forma-esquerda" class="${cls}" x="${x}" y="${y}" width="${l}" height="${l * 17.3 / 19.7}"/>`;
const svg = c => `<svg viewBox="0 0 640 400" preserveAspectRatio="xMidYMid slice">${c}</svg>`;

// Cada capa conta o assunto do texto
const capas = {
  // dinheiro que entra e sai
  fluxo: () => svg(`${forma('d', 300, -40, 420, 'k1')}<path class="traco-a" d="M-10 320L90 268 180 290 280 206 370 226 470 128 560 148 650 60"/><path class="traco-b" d="M-10 350L90 336 180 300 280 330 370 284 470 312 560 262 650 280"/>`),
  // dias do mês com contas
  agenda: () => svg([...Array(24)].map((_, i) => { const x = 92 + (i % 6) * 80, y = 66 + (i / 6 | 0) * 72; return `<rect class="${[8, 15].includes(i) ? 'k2' : [3, 10, 16, 21].includes(i) ? 'k3' : 'k1'}" x="${x}" y="${y}" width="66" height="58" rx="12"/>`; }).join('')),
  // banco e sistema que se encontram
  encontro: () => svg(`${forma('e', 40, 130, 330, 'k1')}${forma('d', 250, 20, 350, 'k2')}<rect class="k3" x="262" y="196" width="104" height="76" rx="20"/><path class="certo" d="M290 235l18 18 32-38"/>`),
  // prateleira que vai esvaziando
  estoque: () => svg(`${[0, 1, 2].map(l => `<path class="prateleira" d="M70 ${140 + l * 110}H570"/>`).join('')}${[[0, 5], [1, 3], [2, 1]].map(([l, n]) => [...Array(5)].map((_, i) => `<rect class="${i < n ? (l === 2 ? 'k3' : 'k2') : 'vazio'}" x="${86 + i * 96}" y="${66 + l * 110}" width="76" height="72" rx="10"/>`).join('')).join('')}`)
};

exports.capa = nome => capas[nome]();
exports.textos = [
  {
    arquivo: 'blog-vender-e-receber.html', capa: 'fluxo', categoria: 'Financeiro', minutos: 3,
    titulo: 'Vender bem e ficar sem dinheiro: por que acontece',
    resumo: 'O mês teve boas vendas, mas a conta está baixa. A resposta quase sempre está nas datas.',
    corpo: `<p class="abre">Uma venda parcelada entra no relatório de hoje, mas o dinheiro chega aos poucos. O fornecedor, o aluguel e a energia não esperam essas parcelas.</p>
<h2>Venda e recebimento são coisas diferentes</h2>
<p>O total vendido mostra o movimento da loja. O que entrou na conta mostra com quanto você pode contar. Quando os dois números ficam misturados, é fácil assumir um compromisso com um dinheiro que ainda não chegou.</p>
<p>Um exemplo: você vende R$ 3.000,00 em três vezes e paga R$ 1.800,00 ao fornecedor no mesmo mês. A venda é boa. Ainda assim, entraram R$ 1.000,00 e saíram R$ 1.800,00.</p>
<h2>Três perguntas para fazer toda semana</h2>
<ul>
<li>O que vence nos próximos sete dias?</li>
<li>O que tenho para receber nesse mesmo período?</li>
<li>Qual é o saldo de hoje, somando banco e caixa?</li>
</ul>
<p>Some o saldo com o que vai entrar e desconte o que vai sair. Se a conta não fechar, você descobre com uma semana de antecedência, e não no dia do vencimento.</p>
<blockquote>Descobrir cedo dá tempo de negociar um prazo, cobrar uma parcela atrasada ou adiar uma compra.</blockquote>
<h2>Como o Avante ajuda</h2>
<p>As vendas parceladas aparecem em contas a receber, com a data de cada parcela. O <a href="financeiro.html#fluxo">fluxo de caixa</a> coloca entradas e saídas lado a lado no período que você escolher.</p>` },
  {
    arquivo: 'blog-contas-em-dia.html', capa: 'agenda', categoria: 'Financeiro', minutos: 2,
    titulo: 'Uma rotina de quinze minutos para as contas',
    resumo: 'Escolha um horário fixo e siga sempre a mesma ordem. O resto do dia fica mais leve.',
    corpo: `<p class="abre">Cuidar das contas não precisa tomar a manhã. O que ajuda é fazer um pouco todo dia, sempre na mesma ordem.</p>
<h2>1. Veja o que vence hoje</h2>
<p>Comece pelas contas do dia e pelas que já passaram do prazo. Pague, agende ou anote o que falta para resolver.</p>
<h2>2. Dê baixa no que entrou</h2>
<p>Marque as parcelas recebidas. Assim, quem atende o cliente sabe se ele está em dia e ninguém cobra duas vezes.</p>
<h2>3. Registre os gastos soltos</h2>
<p>A gasolina, o café e o material comprado às pressas também contam. Anotados na hora, eles não viram uma diferença sem explicação no fim do mês.</p>
<h2>4. Olhe os próximos sete dias</h2>
<p>Termine vendo o que vem pela frente. Se um dia concentrar muitos pagamentos, dá tempo de se organizar.</p>
<p>No Avante, esses passos ficam em <a href="financeiro.html#contas">contas a pagar e a receber</a> e em despesas avulsas.</p>` },
  {
    arquivo: 'blog-conferir-o-extrato.html', capa: 'encontro', categoria: 'Financeiro', minutos: 2,
    titulo: 'Conciliação bancária, explicada sem complicar',
    resumo: 'É conferir se o extrato do banco e os seus registros contam a mesma história.',
    corpo: `<p class="abre">Conciliar é comparar duas listas: a do banco e a sua. Cada linha de uma precisa ter um par na outra.</p>
<h2>O que aparece quando você confere</h2>
<ul>
<li>Uma tarifa que o banco cobrou e ninguém registrou.</li>
<li>Um Pix recebido sem a baixa da parcela.</li>
<li>Uma conta lançada duas vezes.</li>
<li>Um valor digitado errado.</li>
</ul>
<h2>Com que frequência fazer</h2>
<p>Quanto menor o intervalo, menos linhas para conferir e mais fácil lembrar o que foi cada movimento. Uma vez por semana é um bom começo. Empresas com muitos recebimentos podem preferir todo dia.</p>
<h2>Como fica no Avante</h2>
<p>Você importa o extrato e liga cada movimento ao lançamento do sistema. O que ainda não tem par fica separado, para você conferir. Veja na parte de <a href="financeiro.html#conciliacao">conciliação bancária</a>.</p>` },
  {
    arquivo: 'blog-estoque-minimo.html', capa: 'estoque', categoria: 'Estoque', minutos: 2,
    titulo: 'Estoque mínimo: como escolher o número certo',
    resumo: 'Um número pequeno por produto já avisa a hora de comprar, antes de a prateleira esvaziar.',
    corpo: `<p class="abre">O estoque mínimo é a quantidade que acende o aviso de compra. Baixo demais, falta produto. Alto demais, o dinheiro fica parado na prateleira.</p>
<h2>Uma conta simples para começar</h2>
<p>Multiplique o que você vende por dia pelo número de dias que o fornecedor leva para entregar. Depois, some uma folga.</p>
<p>Se você vende 2 unidades por dia e a entrega leva 5 dias, precisa de pelo menos 10. Com uma folga de 4, o mínimo fica em 14.</p>
<h2>Revise de tempos em tempos</h2>
<p>A venda muda com a época do ano e o prazo muda com o fornecedor. Comece pelos produtos que mais saem e ajuste os números quando perceber sobra ou falta.</p>
<p>No Avante, os produtos abaixo do mínimo aparecem nos alertas de estoque do painel.</p>` }
];
