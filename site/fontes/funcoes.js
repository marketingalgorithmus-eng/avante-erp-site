// Conteúdo de cada página de função. Tudo o que está aqui foi visto nas telas do Avante.
// Não citar nota fiscal, integrações e equipamentos como prontos: isso é conferido na proposta.

// Ícones em traço, com os cantos inclinados da logo
exports.icones = {
  pdv: '<path d="M5 4h12l2 8H7zM3 16h18v4H3zM10 12l.6 4"/>',
  orcamento: '<path d="M5 3h10l4 5v13H5zM15 3v5h4M8.500 12.500h7M8.500 16.500h4"/>',
  vendas: '<path d="M6 8h12l2 13H4zM9 8c0-6 6-6 6 0"/>',
  estoque: '<path d="M4 20V9h7v11M13 20v-7h7v7M8 9l1.500-5h6L17 13M2.500 20h19"/>',
  produtos: '<path d="M3 12L11 4h8.500v8.500L11.500 21zM15.500 8.500h.01"/>',
  contagem: '<path d="M6 5h12v16H6zM9.500 3h5v4h-5zM9 13.500l2 2 4-4.500"/>',
  producao: '<path d="M3 21V10l6 4v-4l6 4V4h4l2 17zM8 17.500h2M13.500 17.500h2"/>',
  financeiro: '<path d="M4 20L9 9h5M11.500 4H16l5 16h-5zM4 20h5"/>',
  contas: '<path d="M4 6h16v15H4zM4 10.500h16M8.500 3v5M15.500 3v5M8 15l2 2 4-4"/>',
  fluxo: '<path d="M4 15L9 9l4 3.500L20 5M15.500 5H20v4.500M4 20h16"/>',
  conciliacao: '<path d="M10 7H4v10h6M14 7h6v10h-6M8 12h8"/>',
  cartoes: '<path d="M5 6h16l-2 13H3zM4.300 11h16M7 15.500h4"/>',
  resultado: '<path d="M4 5h16M4 10h11M4 15h7M4 20h4M16 15.500l2 2 3.500-4"/>',
  relatorios: '<path d="M4 20V4M4 20h16M8.500 16v-4M13 16V7.500M17.500 16v-6"/>',
  automacoes: '<path d="M3.500 4h7l1.500 6H5zM13 14h7l1.500 6h-7zM8.500 10v7H13"/>',
  acesso: '<path d="M12 3l8 3v6c0 5-4 8-8 9.500C8 20 4 17 4 12V6zM9 12l2 2 4-4"/>'
};

exports.grupos = [
  ['Vender', ['pdv', 'orcamento', 'vendas']],
  ['Estoque e produção', ['estoque', 'produtos', 'contagem', 'producao']],
  ['Financeiro', ['contas', 'fluxo', 'conciliacao', 'cartoes', 'resultado']],
  ['Gestão', ['relatorios', 'automacoes', 'acesso']]
];

const tela = (nome, alt, w = 2160, h = 1350) => ({ nome, alt, w, h });

exports.funcoes = {
  pdv: {
    arquivo: 'sistema-pdv.html', menu: 'PDV e caixa', cor: 'azul', topo: 'lado',
    titulo: 'Sistema PDV para loja com controle de caixa | Avante ERP',
    descricao: 'PDV na nuvem ligado ao estoque e ao financeiro. Venda em espera, pagamento dividido, desconto e fechamento de caixa com conferência.',
    h1: 'O caixa da loja, ligado ao resto da empresa.',
    lead: 'Encontre o produto, receba e chame o próximo. O PDV do Avante usa o mesmo estoque e os mesmos preços do ERP.',
    tela: { ...tela('pdv-venda', 'Tela do PDV com produtos, carrinho e total da venda.', 1440, 960), pdv: true },
    pontosTitulo: 'Feito para a hora do movimento',
    pontos: [
      ['Busca rápida', 'Ache o item pelo nome, SKU ou código de barras, ou filtre pela categoria.'],
      ['Venda em espera', 'O cliente esqueceu alguma coisa? Guarde a venda, atenda o próximo e retome depois.'],
      ['Pagamento dividido', 'Receba parte em dinheiro e parte no Pix ou no cartão. O troco é calculado na tela.'],
      ['Pedido do balcão', 'Quem atende monta o pedido e envia ao caixa, que só confere e recebe.']
    ],
    blocos: [
      { tipo: 'tela', cor: 'verde', lado: 'dir', h2: 'Receber sem fazer conta de cabeça', texto: 'Escolha os meios de pagamento e veja quanto ainda falta. A venda só termina quando os valores fecham.', tela: { ...tela('pdv-pagar', 'Tela de pagamento do PDV com o valor recebido e o troco.', 1440, 960), pdv: true } },
      { tipo: 'passos', h2: 'Do abrir ao fechar do caixa', passos: [['Abrir o turno', 'Informe o dinheiro que está na gaveta para começar o dia.'], ['Atender', 'Cada venda atualiza o estoque e o movimento do caixa.'], ['Contar', 'No fim, conte as notas e moedas. Pix e cartão ficam separados.'], ['Conferir', 'O Avante compara o contado com o esperado e guarda a diferença com a sua observação.']] }
    ],
    duvidas: [
      ['E se a internet cair no meio de uma venda?', 'O atendimento pode ficar guardado como rascunho no aparelho. Quando a conexão volta, você revisa preços e estoque e conclui a venda.'],
      ['Dá para trocar ou devolver um produto?', 'Sim. A troca ou devolução parte da venda original, e os itens devolvidos ficam registrados.'],
      ['Funciona com a minha maquininha e a minha impressora?', 'Os equipamentos são conferidos com você na proposta, antes de contratar.']
    ],
    veja: ['orcamento', 'estoque', 'cartoes']
  },

  orcamento: {
    arquivo: 'sistema-de-orcamentos.html', menu: 'Orçamentos', cor: 'ambar', topo: 'baixo',
    titulo: 'Sistema de orçamentos com PDF e venda integrada | Avante ERP',
    descricao: 'Monte orçamentos com produtos e serviços, baixe em PDF, acompanhe a validade e transforme a proposta aprovada em venda sem digitar de novo.',
    h1: 'Da proposta à venda, sem digitar duas vezes.',
    lead: 'Monte o orçamento com produtos e serviços, envie ao cliente e acompanhe a resposta. Quando ele aprova, os itens já estão prontos para virar venda.',
    tela: tela('orcamentos', 'Lista de orçamentos com cliente, validade, total e situação.'),
    pontosTitulo: 'Uma proposta completa, em poucos minutos',
    pontos: [
      ['Produtos e serviços juntos', 'Some itens do estoque e mão de obra na mesma proposta.'],
      ['PDF para enviar', 'Baixe o orçamento em PDF, com os itens, as condições e a validade.'],
      ['Condições claras', 'Registre a forma de pagamento, a entrega e as observações. Dá para propor entrada e saldo.'],
      ['Fotos no orçamento', 'Anexe imagens para o cliente ver o que está aprovando.']
    ],
    blocos: [
      { tipo: 'tela', cor: 'azul200', lado: 'esq', h2: 'Aprovou? Escolha o próximo passo', texto: 'Na mesma tela, gere a venda, envie o pedido ao caixa ou abra uma ordem de produção.', tela: tela('d-orc', 'Orçamento aprovado com os itens, o total e os botões de gerar venda, enviar ao caixa e baixar PDF.', 1275, 1254) },
      { tipo: 'passos', h2: 'O caminho de um orçamento', passos: [['Rascunho', 'Escolha o cliente, os itens e o desconto.'], ['Enviado', 'Mande a proposta e acompanhe a data de validade.'], ['Aprovado', 'Marque a resposta do cliente.'], ['Venda', 'Os itens seguem como foram aprovados.']] }
    ],
    duvidas: [
      ['O orçamento reserva o estoque?', 'Não. O estoque só muda na venda. Assim, uma proposta parada não bloqueia o produto para outros clientes.'],
      ['Consigo saber quais propostas estão para vencer?', 'Sim. A lista mostra a validade de cada uma, e uma automação pode colocar no Radar as que vencem nos próximos dias.'],
      ['Dá para dar desconto?', 'Sim, por item ou no total, conforme a permissão de cada pessoa.']
    ],
    veja: ['producao', 'vendas', 'pdv']
  },

  vendas: {
    arquivo: 'gestao-de-vendas-e-clientes.html', menu: 'Vendas e clientes', cor: 'violeta', topo: 'lado',
    titulo: 'Gestão de vendas e histórico de clientes | Avante ERP',
    descricao: 'Veja em um só lugar as vendas do balcão e do ERP, com pagamento e situação. Consulte o que cada cliente já comprou.',
    h1: 'Todas as vendas e quem comprou, no mesmo lugar.',
    lead: 'O que foi vendido no balcão e no escritório aparece na mesma lista. Cada cliente leva junto o próprio histórico.',
    tela: tela('vendas', 'Vendas realizadas no mês, com total, cliente, situação e forma de pagamento.'),
    pontosTitulo: 'Respostas para as perguntas do dia',
    pontos: [
      ['Quanto vendemos hoje?', 'Veja o total e o número de vendas do período que você escolher.'],
      ['Como o cliente pagou?', 'Cada venda mostra a forma de pagamento, a data e a situação.'],
      ['Em que horário vende mais?', 'Abra a análise por hora para organizar a equipe e as folgas.'],
      ['Veio do balcão ou do ERP?', 'Compare os dois canais sem juntar planilhas.']
    ],
    blocos: [
      { tipo: 'tela', cor: 'verde', lado: 'dir', h2: 'O cliente já comprou aqui?', texto: 'Ao abrir o cadastro, você vê quantas compras ele fez e quanto já gastou. O atendimento começa de onde parou.', tela: tela('clientes', 'Lista de clientes com o número de compras e o valor gasto por cada um.') },
      { tipo: 'frase', h2: 'Precisou estornar? O histórico continua lá.', texto: 'A venda cancelada não some da lista. Ela fica marcada como estornada e sai do total do período.' }
    ],
    duvidas: [
      ['Um vendedor pode ver as vendas dos outros?', 'Você decide. Há uma permissão para ver só as próprias vendas e outra para ver as de toda a equipe.'],
      ['Consigo anexar um comprovante à venda?', 'Sim. O arquivo fica guardado junto do registro da venda.'],
      ['O cliente também pode ser fornecedor?', 'Pode. O mesmo cadastro atende os dois casos, sem repetir os dados.']
    ],
    veja: ['relatorios', 'contas', 'orcamento']
  },

  estoque: {
    arquivo: 'controle-de-estoque.html', menu: 'Controle de estoque', cor: 'ambar', topo: 'baixo',
    titulo: 'Controle de estoque para lojas | Avante ERP',
    descricao: 'Saldo atualizado pelas vendas, estoque mínimo com aviso, registro de perdas e custo médio. Controle o estoque da loja no Avante ERP.',
    h1: 'Saiba o que tem, o que falta e quanto vale.',
    lead: 'O saldo muda a cada venda. Você acompanha a quantidade, o custo e a disponibilidade de cada produto em uma lista só.',
    tela: tela('estoque', 'Lista de produtos com preço, custo, estoque e disponibilidade.'),
    pontosTitulo: 'O estoque deixa de ser um palpite',
    pontos: [
      ['Aviso de estoque baixo', 'Defina o mínimo de cada produto. Quando o saldo chega nele, o item aparece nos alertas.'],
      ['Histórico de movimentos', 'Veja cada entrada, saída e ajuste do produto, na ordem em que aconteceu.'],
      ['Ajuste na própria lista', 'Corrija uma quantidade sem abrir o cadastro inteiro.'],
      ['Serviços sem estoque', 'Cadastre serviços ao lado dos produtos, sem inventar quantidade para eles.']
    ],
    blocos: [
      { tipo: 'tela', cor: 'coral', lado: 'esq', h2: 'A perda também conta uma história', texto: 'Registre avarias, vencimentos e falhas com a causa. Com o tempo, você enxerga onde a loja perde e quanto isso custa.', tela: tela('perdas', 'Registro de perdas com evolução por dia, causas e custo estimado.') },
      { tipo: 'tela', cor: 'azul200', lado: 'dir', h2: 'Quanto dinheiro está na prateleira', texto: 'O custo médio de cada produto é calculado pelas entradas. Escolha uma data, veja o valor do estoque naquele dia e baixe em PDF.', tela: tela('custo-medio', 'Posição do estoque por custo médio, com quantidade e valor de cada produto.') }
    ],
    duvidas: [
      ['O que é estoque mínimo?', 'É a menor quantidade que você quer ter de um produto. Abaixo dela, o Avante avisa que está na hora de repor.'],
      ['A venda no caixa baixa o estoque sozinha?', 'Sim. O PDV e o ERP usam o mesmo saldo.'],
      ['Como corrijo uma diferença?', 'Para um item, faça o ajuste na lista. Para conferir uma prateleira inteira, use a contagem de estoque.']
    ],
    veja: ['contagem', 'produtos', 'producao']
  },

  produtos: {
    arquivo: 'cadastro-de-produtos.html', menu: 'Produtos e etiquetas', cor: 'coral', topo: 'demo', demo: 'preco',
    titulo: 'Cadastro de produtos, preços e etiquetas | Avante ERP',
    descricao: 'Cadastre produtos com variações, forme o preço a partir do custo, gere SKU e código de barras e prepare etiquetas no Avante ERP.',
    h1: 'Do custo ao preço na etiqueta.',
    lead: 'Informe quanto o produto custou e quanto quer acrescentar. O Avante calcula o preço e mostra o lucro de cada venda.',
    pontosTitulo: 'Um cadastro que trabalha por você',
    pontos: [
      ['Variações com vida própria', 'Cada cor ou tamanho tem o próprio SKU, preço e saldo.'],
      ['Códigos gerados na hora', 'Se o produto não tem SKU ou código de barras, o Avante cria para você.'],
      ['Preço promocional', 'Aplique a promoção e volte ao preço normal quando ela terminar.'],
      ['Edição direto na lista', 'Clique no preço, no custo ou na categoria e altere ali mesmo.']
    ],
    blocos: [
      { tipo: 'tela', cor: 'azul200', lado: 'esq', h2: 'Tudo sobre o produto em um lugar', texto: 'Fotos, categoria, preço, estoque e fornecedor ficam em abas. Preencha o básico para começar a vender e complete o resto depois.', tela: { ...tela('d-prod', 'Cadastro de produto com abas de cadastro, preços, estoque e fornecedor.', 1680, 1236), corte: 'dir' } },
      { tipo: 'frase', h2: 'Etiquetas na medida da sua folha', texto: 'Informe a altura, o espaço e as margens. Se a folha já foi usada pela metade, escolha em qual posição começar e aproveite o resto.' }
    ],
    duvidas: [
      ['Qual é a diferença entre acréscimo e margem?', 'O acréscimo é calculado sobre o custo. A margem é calculada sobre o preço de venda. Um produto de R$ 50 vendido por R$ 100 tem 100% de acréscimo e 50% de margem.'],
      ['Preciso cadastrar o mesmo item várias vezes por causa da cor?', 'Não. Use variações: um produto só, com saldo e preço separados para cada opção.'],
      ['Quem trabalha no balcão vê o custo?', 'Só se você permitir. Ver custo e ver lucro são permissões separadas.']
    ],
    veja: ['estoque', 'contagem', 'pdv']
  },

  contagem: {
    arquivo: 'contagem-de-estoque.html', menu: 'Contagem de estoque', cor: 'verde', topo: 'lado',
    titulo: 'Contagem de estoque e inventário com revisão | Avante ERP',
    descricao: 'Conte por prateleira, compare com o sistema e só ajuste o estoque depois da aprovação. Faça o inventário da loja com o Avante ERP.',
    h1: 'Conte a prateleira. Ajuste só o que mudou.',
    lead: 'A equipe conta e informa a quantidade. O responsável compara com o sistema e aprova antes de qualquer mudança no estoque.',
    tela: tela('d-contagem', 'Contagem da prateleira da cozinha com o saldo atual e a quantidade contada de cada produto.', 1275, 1159),
    pontosTitulo: 'Inventário sem fechar a loja',
    pontos: [
      ['Uma parte por vez', 'Conte só a vitrine hoje e o depósito amanhã. Cada contagem tem o próprio nome.'],
      ['Busca pelo código', 'Digite ou leia o código de barras para chegar direto ao item.'],
      ['Vendeu durante a contagem?', 'Se o estoque mudou no meio, o Avante marca o produto e pede para contar de novo.'],
      ['Quem conta não precisa aprovar', 'Contar e aprovar são permissões diferentes.']
    ],
    blocos: [
      { tipo: 'passos', h2: 'Quatro etapas, do papel ao ajuste', passos: [['Criar', 'Dê um nome e escolha os produtos que serão contados.'], ['Contar', 'Salve as quantidades aos poucos, no seu ritmo.'], ['Revisar', 'Envie para a pessoa responsável conferir as diferenças.'], ['Aprovar', 'O estoque é ajustado, e a contagem fica guardada.']] },
      { tipo: 'tela', cor: 'ambar', lado: 'dir', h2: 'As contagens anteriores ficam guardadas', texto: 'Veja quais estão em andamento, quais aguardam revisão e quais já foram aprovadas.', tela: tela('contagem', 'Lista de contagens de estoque com data e situação.') }
    ],
    duvidas: [
      ['O estoque muda enquanto a equipe conta?', 'Não por causa da contagem. As quantidades só são aplicadas depois da aprovação.'],
      ['Com que frequência devo contar?', 'Uma parte por semana costuma ser mais fácil do que tudo uma vez por ano. Comece pelos produtos que mais saem.'],
      ['Preciso de leitor de código de barras?', 'Não. Dá para buscar pelo nome ou SKU. Se quiser usar um leitor, o modelo é conferido na proposta.']
    ],
    veja: ['estoque', 'acesso', 'produtos']
  },

  producao: {
    arquivo: 'ordem-de-producao.html', menu: 'Receitas e produção', cor: 'violeta', topo: 'baixo',
    titulo: 'Ordem de produção e ficha técnica | Avante ERP',
    descricao: 'Monte a ficha técnica, controle os insumos, calcule o custo e acompanhe cada pedido da fila à entrega no Avante ERP.',
    h1: 'Para quem vende o que faz.',
    lead: 'Cadastre a receita de cada produto, acompanhe os pedidos em produção e saiba quanto de insumo ainda resta.',
    tela: tela('producao', 'Ordens de produção com pedidos na fila, em produção e prontos.'),
    pontosTitulo: 'Da matéria-prima ao pedido pronto',
    pontos: [
      ['Ficha técnica', 'Liste os insumos e a quantidade de cada um. O custo da receita vem junto.'],
      ['Perda prevista', 'Inclua a sobra ou a quebra normal do processo no cálculo.'],
      ['Prazo à vista', 'Pedidos com entrega próxima ganham destaque na tela.'],
      ['Etapas com o seu nome', 'Renomeie as etapas para falar a língua da sua oficina ou cozinha.']
    ],
    blocos: [
      { tipo: 'tela', cor: 'verde', lado: 'cheia', h2: 'Veja o que falta antes de prometer o prazo', texto: 'O mapa liga cada insumo aos produtos que dependem dele. Se o esmalte está acabando, você sabe na hora quais peças serão afetadas.', tela: tela('d-mapa', 'Mapa de receitas ligando os insumos aos produtos que cada um forma.', 1812, 1035) },
      { tipo: 'passos', h2: 'O pedido anda, a tela acompanha', passos: [['Na fila', 'O orçamento aprovado ou a venda entra na produção.'], ['Em produção', 'A equipe vê os itens, as quantidades e o prazo.'], ['Pronto', 'O pedido espera a entrega ou a retirada.'], ['Concluído', 'A venda é finalizada.']] }
    ],
    duvidas: [
      ['Quando os insumos saem do estoque?', 'Você escolhe: ao iniciar a produção, ao marcar como pronto ou só quando registrar manualmente.'],
      ['Serve para cozinha, oficina ou ateliê?', 'Serve para quem transforma insumos em produtos. Conte pelo WhatsApp como é o seu processo, e avaliamos o encaixe.'],
      ['Consigo saber quanto custa produzir uma unidade?', 'Sim. O custo é calculado pelos insumos da receita e pela perda prevista.']
    ],
    veja: ['orcamento', 'estoque', 'produtos']
  },

  contas: {
    arquivo: 'contas-a-pagar-e-receber.html', menu: 'Contas a pagar e receber', cor: 'verde', topo: 'demo', demo: 'baixas',
    titulo: 'Contas a pagar e a receber | Avante ERP',
    descricao: 'Organize vencimentos, parcelas e baixas em um só sistema. Veja o que vence hoje, o que está atrasado e quanto vai entrar.',
    h1: 'Nenhuma conta esquecida. Nenhum recebimento perdido.',
    lead: 'O que vence, o que entra e o que atrasou ficam na mesma tela. Dê baixa e veja o saldo mudar.',
    pontosTitulo: 'O controle que a planilha não dá',
    pontos: [
      ['Parcelas das vendas', 'A venda a prazo já aparece em contas a receber, com a data de cada parcela.'],
      ['Pagamento parcial', 'O cliente pagou só uma parte? Registre, e o restante continua em aberto.'],
      ['Três datas diferentes', 'Consulte pelo vencimento, pelo pagamento ou pelo mês a que a conta pertence.'],
      ['Correção sem apagar', 'Baixou errado? O estorno fica no histórico, com o motivo.']
    ],
    blocos: [
      { tipo: 'tela', cor: 'coral', lado: 'dir', h2: 'A pagar: do mais urgente ao mais distante', texto: 'Filtre por situação, período, centro de custo ou conta bancária. O total de cada filtro aparece no topo.', tela: tela('contas', 'Contas a pagar com filtros, totais e lista de vencimentos.') },
      { tipo: 'frase', h2: 'O gasto pequeno também entra na conta.', texto: 'O café, a gasolina e a compra de última hora vão para despesas avulsas. No fim do mês, eles não viram uma diferença sem explicação.' }
    ],
    duvidas: [
      ['O Avante paga a conta no banco por mim?', 'Não. O pagamento é feito por você, no banco. No Avante, você registra a baixa e acompanha o saldo.'],
      ['Posso guardar o documento da conta?', 'Sim. Anexe o arquivo ao lançamento e encontre os dois juntos depois.'],
      ['Dá para separar as contas por área da empresa?', 'Sim, com os centros de custo. Eles também aparecem nos relatórios e no resultado.']
    ],
    veja: ['fluxo', 'conciliacao', 'resultado']
  },

  fluxo: {
    arquivo: 'fluxo-de-caixa.html', menu: 'Fluxo de caixa', cor: 'azul', topo: 'lado',
    titulo: 'Fluxo de caixa: entradas, saídas e vencimentos | Avante ERP',
    descricao: 'Compare entradas e saídas por período, veja os próximos vencimentos e descubra cedo quando o caixa vai apertar.',
    h1: 'Olhe para o caixa antes que ele aperte.',
    lead: 'Veja o que já entrou e saiu e, ao lado, o que ainda vai vencer. Um aperto no dia 20 aparece no dia 5.',
    tela: tela('fluxo', 'Fluxo de caixa com valores a receber, a pagar e gráficos do período.'),
    pontosTitulo: 'O passado e os próximos dias, lado a lado',
    pontos: [
      ['O que aconteceu', 'Entradas e saídas registradas, dia a dia.'],
      ['O que vem por aí', 'Recebimentos e pagamentos em aberto, na data de cada vencimento.'],
      ['Sem contar duas vezes', 'Transferências entre as suas próprias contas ficam de fora do total.'],
      ['Por área da empresa', 'Veja quais centros de custo movimentaram mais dinheiro.']
    ],
    blocos: [
      { tipo: 'demo', cor: 'forte', demo: 'periodo', h2: 'Uma semana ou três meses', texto: 'Troque o período e compare. A semana mostra o aperto de agora, e o trimestre mostra se ele se repete.' },
      { tipo: 'tela', cor: 'ambar', lado: 'esq', h2: 'Os vencimentos que ainda estão em aberto', texto: 'Quando a linha de pagar sobe antes da linha de receber, é hora de negociar um prazo ou cobrar uma parcela.', tela: tela('d-fluxo-previsto', 'Gráfico dos vencimentos em aberto, com valores a receber e a pagar por dia.', 686, 954) }
    ],
    duvidas: [
      ['Qual é a diferença entre fluxo de caixa e lucro?', 'O fluxo mostra quando o dinheiro entra e sai. O lucro mostra se a venda valeu a pena. Uma empresa pode ter lucro e, mesmo assim, ficar sem dinheiro em um dia.'],
      ['Preciso lançar tudo à mão?', 'As vendas e as contas que já estão no Avante alimentam o fluxo. Você só registra o que aconteceu fora delas.'],
      ['Consigo levar esses números para uma reunião?', 'Sim. Há um relatório do fluxo para o período escolhido.']
    ],
    veja: ['contas', 'resultado', 'conciliacao']
  },

  conciliacao: {
    arquivo: 'conciliacao-bancaria.html', menu: 'Conciliação bancária', cor: 'violeta', topo: 'demo', demo: 'conferir',
    titulo: 'Conciliação bancária com extrato importado | Avante ERP',
    descricao: 'Importe o extrato, ligue cada movimento ao lançamento do sistema e veja o que falta conferir. Conciliação bancária no Avante ERP.',
    h1: 'O banco e o sistema, finalmente de acordo.',
    lead: 'Importe o extrato e encontre o par de cada movimento. O que não tem par fica separado, esperando você.',
    pontosTitulo: 'Cada diferença tem uma saída',
    pontos: [
      ['Já estava lançado', 'Busque o lançamento e ligue os dois.'],
      ['Ninguém lançou', 'Crie o registro ali mesmo, a partir da linha do extrato.'],
      ['Um valor, várias contas', 'Divida o movimento em partes com o rateio.'],
      ['Era só uma transferência', 'Marque a passagem entre as suas contas, sem virar receita ou despesa.']
    ],
    blocos: [
      { tipo: 'tela', cor: 'verde', lado: 'cheia', h2: 'Quanto falta para fechar o mês?', texto: 'O topo da tela conta os movimentos conferidos e os que ainda faltam. Filtre por conta e por período e vá até zerar.', tela: tela('conciliacao', 'Conciliação bancária com movimentos conferidos e a conferir.') },
      { tipo: 'frase', h2: 'Os pares óbvios podem se resolver sozinhos.', texto: 'Com uma automação, o Avante liga os movimentos em que conta, data, valor e descrição são iguais. Você define o limite, e o resto continua esperando a sua conferência.' }
    ],
    duvidas: [
      ['O que é conciliação bancária?', 'É comparar o extrato do banco com os registros da empresa para ter certeza de que os dois mostram a mesma coisa.'],
      ['Posso desfazer uma conciliação?', 'Sim. O movimento volta para a lista do que falta conferir, e o histórico é preservado.'],
      ['O Avante acessa a minha conta no banco?', 'A conciliação usa o extrato que você importa. Integrações são conferidas na proposta.']
    ],
    veja: ['contas', 'automacoes', 'cartoes']
  },

  cartoes: {
    arquivo: 'maquininhas-e-cartoes.html', menu: 'Maquininhas e cartões', cor: 'azul200', topo: 'lado',
    titulo: 'Controle de maquininhas e cartões da empresa | Avante ERP',
    descricao: 'Acompanhe os prazos de repasse das vendas no cartão e as faturas dos cartões da empresa, com fechamento e vencimento.',
    h1: 'Vendeu no cartão. Quando o dinheiro cai?',
    lead: 'Cadastre as maquininhas com o prazo e a taxa de cada uma. E acompanhe as faturas dos cartões que a empresa usa para comprar.',
    tela: tela('maquininhas', 'Três maquininhas cadastradas, com os prazos de crédito e débito de cada uma.'),
    pontosTitulo: 'Os dois lados do cartão',
    pontos: [
      ['Prazo de repasse', 'Informe em quantos dias o crédito e o débito caem na conta.'],
      ['Taxa de cada maquininha', 'O desconto da operadora entra como custo, e não como dinheiro sumido.'],
      ['Uma para cada lugar', 'Separe a do balcão, a das entregas e a da feira.'],
      ['Conta de destino', 'Ligue cada maquininha ao banco que recebe o repasse.']
    ],
    blocos: [
      { tipo: 'tela', cor: 'ambar', lado: 'dir', h2: 'A fatura sem surpresa', texto: 'Cada cartão da empresa mostra o dia em que fecha e o dia em que vence. Abra a fatura para ver as compras e saber quem gastou com o quê.', tela: tela('cartoes', 'Três cartões da empresa com fechamento, vencimento e acesso à fatura.') }
    ],
    duvidas: [
      ['O Avante fornece a maquininha?', 'Não. Você cadastra as que já usa, para acompanhar prazos, taxas e repasses.'],
      ['O que significa D+30?', 'Que o dinheiro cai 30 dias depois da venda. D+1 quer dizer no dia seguinte.'],
      ['A maquininha conversa com o PDV?', 'Isso depende do modelo e da operadora. Conferimos com você na proposta.']
    ],
    veja: ['pdv', 'conciliacao', 'fluxo']
  },

  resultado: {
    arquivo: 'dre-gerencial.html', menu: 'Resultado e DRE', cor: 'ambar', topo: 'demo', demo: 'escada',
    titulo: 'DRE gerencial e centros de custo | Avante ERP',
    descricao: 'Veja quanto sobrou depois dos custos e das despesas. DRE gerencial com margem de contribuição e centros de custo no Avante ERP.',
    h1: 'Vendeu bem. E quanto sobrou?',
    lead: 'O Avante parte do total vendido, desconta os custos e as despesas e chega ao resultado. Você vê em qual degrau o dinheiro ficou.',
    pontosTitulo: 'Um relatório que dá para entender',
    pontos: [
      ['Você classifica uma vez', 'Diga a que grupo cada tipo de gasto pertence. Depois, o relatório se monta com os lançamentos.'],
      ['Margem de contribuição', 'Descubra quanto a venda deixa para pagar o aluguel e o resto da estrutura.'],
      ['Centros de custo', 'Compare loja, entregas e escritório, cada um com o próprio resultado.'],
      ['Aviso do que falta', 'Lançamentos sem classificação aparecem separados, para você corrigir antes de confiar no número.']
    ],
    blocos: [
      { tipo: 'tela', cor: 'azul200', lado: 'dir', h2: 'Da receita ao resultado, linha por linha', texto: 'Verde é o que entra, vermelho é o que sai e azul é o que sobra em cada etapa. Escolha o período e baixe em PDF para mostrar ao sócio ou ao contador.', tela: tela('d-dre-tabela', 'DRE gerencial com receita, custos, despesas e resultado de R$ 17.426,40.', 714, 1190) }
    ],
    duvidas: [
      ['O que é DRE?', 'É a Demonstração do Resultado do Exercício. Ela mostra, em ordem, quanto a empresa vendeu, quanto gastou e quanto sobrou no período.'],
      ['Ela substitui a DRE do contador?', 'Não. A do Avante é gerencial e serve para as decisões do dia a dia. A contábil continua com o seu contador.'],
      ['O que é um centro de custo?', 'É uma área da empresa que tem gastos próprios, como a loja, o depósito ou as entregas.']
    ],
    veja: ['contas', 'relatorios', 'fluxo']
  },

  relatorios: {
    arquivo: 'relatorios-gerenciais.html', menu: 'Relatórios', cor: 'azul200', topo: 'baixo',
    titulo: 'Relatórios gerenciais de vendas, estoque e financeiro | Avante ERP',
    descricao: 'Mais de 80 relatórios prontos de vendas, estoque e financeiro, com gráficos, comparação de períodos e PDF. Conheça o Avante ERP.',
    h1: 'Mais de 80 relatórios. Comece pela sua pergunta.',
    lead: 'Vendas por horário, produtos parados, gastos por fornecedor. Procure pelo assunto, abra e veja o período que quiser.',
    tela: tela('relatorios', 'Biblioteca de relatórios com busca e filtros por área.'),
    pontosTitulo: 'O relatório do seu jeito',
    pontos: [
      ['Favoritos', 'Marque os que você usa sempre e encontre na hora.'],
      ['Só o que interessa', 'Escolha as colunas e decida se quer gráfico, tabela ou os dois.'],
      ['Seu modelo salvo', 'Monte uma vez e use de novo no mês seguinte.'],
      ['Retrato guardado', 'Guarde uma cópia do relatório como ele estava naquele dia.']
    ],
    blocos: [
      { tipo: 'tela', cor: 'verde', lado: 'cheia', h2: 'Melhor ou pior que o mês passado?', texto: 'O gráfico coloca o período anterior atrás do atual. Viu um dia fora do comum? Abra as vendas dele.', tela: tela('d-analise-grafico', 'Gráfico da receita diária comparada com o período anterior.', 1395, 853) },
      { tipo: 'lista', h2: 'Alguns que valem abrir toda semana', itens: ['Curva ABC de produtos', 'Produtos sem giro', 'Vendas por horário', 'Vendas por categoria', 'Produtos vendidos por vendedor', 'Contas a receber por cliente', 'Gastos por fornecedor', 'Valor do estoque por categoria'] }
    ],
    duvidas: [
      ['O que é curva ABC?', 'É uma lista que separa os produtos pela participação nas vendas. Os da classe A são os que mais pesam no faturamento e merecem mais atenção no estoque.'],
      ['Consigo enviar o relatório para outra pessoa?', 'Sim. Prepare o arquivo em PDF e envie como preferir.'],
      ['Todo mundo da equipe vê os relatórios?', 'Não. Cada pessoa vê apenas o que a permissão dela autoriza.']
    ],
    veja: ['resultado', 'vendas', 'estoque']
  },

  automacoes: {
    arquivo: 'automacoes.html', menu: 'Automações e Radar', cor: 'verde', topo: 'lado',
    titulo: 'Automações e alertas para a rotina da empresa | Avante ERP',
    descricao: 'Crie rotinas para lembrar orçamentos, contas e estoque baixo. O Radar do Avante ERP reúne o que precisa da sua atenção.',
    h1: 'Deixe o sistema lembrar por você.',
    lead: 'Escolha o que acontece, a condição e a ação. O Avante cuida da rotina e mostra no Radar o que precisa de você.',
    tela: tela('d-auto', 'Criação de uma automação em três blocos: quando acontecer, se corresponder e então fazer.', 1275, 1254),
    pontosTitulo: 'Comece por um modelo pronto',
    pontos: [
      ['Propostas no prazo', 'Lembre os orçamentos que vencem nos próximos três dias.'],
      ['Entrega acompanhada', 'Não perca de vista a venda que ainda precisa ser entregue.'],
      ['Estoque baixo', 'Saiba quando um produto chega ao mínimo.'],
      ['Conta do mês', 'Registre entradas e saídas fixas, com o valor e o prazo que você autorizou.']
    ],
    blocos: [
      { tipo: 'tela', cor: 'azul200', lado: 'dir', h2: 'O Radar junta tudo o que está pendente', texto: 'Financeiro, conciliação, vendas, estoque e produção em uma tela só. Abra de manhã e saiba por onde começar.', tela: tela('radar', 'Radar da empresa com as pendências de cada área.') },
      { tipo: 'frase', h2: 'Automático, mas com limite.', texto: 'Rotinas que mexem no financeiro pedem a sua autorização, com valor máximo e data para terminar. Se algo mudar, o Avante pede uma nova revisão.' }
    ],
    duvidas: [
      ['Preciso saber programar?', 'Não. Você escolhe as opções na tela, em três blocos: quando, se e então.'],
      ['A automação movimenta dinheiro no banco?', 'Não. Ela registra e organiza as informações dentro do Avante.'],
      ['Posso pausar uma rotina?', 'Sim, quando quiser. Ela fica guardada para você ativar de novo.']
    ],
    veja: ['conciliacao', 'orcamento', 'estoque']
  },

  acesso: {
    arquivo: 'controle-de-acesso.html', menu: 'Equipe e permissões', cor: 'coral', topo: 'baixo',
    titulo: 'Controle de acesso e permissões da equipe | Avante ERP',
    descricao: 'Cada pessoa com o próprio acesso. Use cargos prontos ou escolha o que cada um pode ver e fazer no Avante ERP.',
    h1: 'Cada pessoa vê o que precisa. E só.',
    lead: 'O caixa vende, o estoquista conta e o contador consulta. Você define o acesso de cada um e muda quando quiser.',
    tela: tela('equipe', 'Lista da equipe com o cargo, as permissões e a situação de cada pessoa.'),
    pontosTitulo: 'Cargos prontos para começar',
    pontos: [
      ['Caixa', 'Vende no PDV e cuida do próprio caixa, sem ver os saldos da empresa.'],
      ['Estoquista', 'Consulta produtos e faz contagens, sem mexer no financeiro.'],
      ['Gerente', 'Acompanha a operação da loja quase inteira.'],
      ['Contador', 'Consulta o que precisa, sem alterar os lançamentos.']
    ],
    blocos: [
      { tipo: 'tela', cor: 'violeta', lado: 'esq', h2: 'Precisa de um caso diferente?', texto: 'Escolha "Personalizado" e marque cada permissão. Dar desconto, ver custo, estornar venda e aprovar contagem são decisões separadas.', tela: tela('d-acesso', 'Permissões do cargo de caixa, separadas por área.', 1275, 1254) },
      { tipo: 'frase', h2: 'Alguém saiu da equipe?', texto: 'Desative o acesso dessa pessoa. O que ela registrou continua no sistema, com o nome dela.' }
    ],
    duvidas: [
      ['Posso convidar meu contador?', 'Sim. Há um cargo só de consulta, pensado para isso.'],
      ['Quem pode mudar as permissões?', 'Só o proprietário da empresa no sistema.'],
      ['Quantas pessoas posso cadastrar?', 'Isso é combinado na proposta, conforme o tamanho da sua equipe.']
    ],
    veja: ['pdv', 'contagem', 'relatorios']
  }
};
