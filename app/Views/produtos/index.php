<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StockControl - Painel</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f5f5f5;
            font-family: Arial, sans-serif;
        }

        .topo {
            background-color: #111111;
            color: white;
            padding: 25px;
            border-bottom: 4px solid #c9a227;
        }

        .marca {
            color: #d4af37;
            font-weight: bold;
        }

        .titulo {
            color: #222222;
            font-weight: bold;
        }

        .btn-novo {
            background-color: #c9a227;
            color: #111111;
            border: none;
            font-weight: bold;
        }

        .btn-novo:hover {
            background-color: #b08d20;
            color: white;
        }

        .card {
            border: none;
            border-top: 3px solid #c9a227;
            border-radius: 10px;
        }

        .table thead {
            background-color: #111111;
            color: white;
        }

        .table thead th {
            background-color: #111111;
            color: white;
        }

        .btn-editar {
            background-color: #c9a227;
            color: #111111;
            border: none;
        }

        .btn-excluir {
            background-color: #222222;
            color: white;
            border: none;
        }

        .rodape {
            color: #777777;
            text-align: center;
            margin-top: 30px;
        }
    </style>
</head>

<body>

<header class="topo">
    <div class="container">
        <h1><span class="marca">Stock</span>Control</h1>
        <p class="mb-0">Sistema de Controle de Estoque</p>
    </div>
</header>

<main class="container mt-5">

    <h3 class="titulo mb-4">Controle de Produtos</h3>

    <!-- BOTÕES DO PAINEL -->
    <div class="mb-3">

        <a href="<?= base_url('produtos/criar') ?>"
           class="btn btn-novo">
            + Novo Produto
        </a>

        <a href="<?= base_url('relatorios') ?>"
           class="btn btn-dark">
            Relatórios
        </a>

        <a href="<?= base_url('sair') ?>"
           class="btn btn-outline-danger">
            Sair
        </a>

    </div>

    <!-- CARTÕES DO PAINEL -->
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card shadow h-100">
                <div class="card-body">
                    <h6 class="text-muted">Total de Produtos</h6>
                    <h2 class="fw-bold">
                        <?= $totalProdutos ?>
                    </h2>
                    <small>Produtos cadastrados</small>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow h-100">
                <div class="card-body">
                    <h6 class="text-muted">Itens em Estoque</h6>
                    <h2 class="fw-bold">
                        <?= $totalEstoque ?>
                    </h2>
                    <small>Unidades disponíveis</small>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow h-100">
                <div class="card-body">
                    <h6 class="text-muted">Estoque Baixo</h6>
                    <h2 class="fw-bold text-danger">
                        <?= $estoqueBaixo ?>
                    </h2>
                    <small>Produtos com 5 unidades ou menos</small>
                </div>
            </div>
        </div>

    </div>

    <!-- GRÁFICOS -->
    <div class="row g-4 mb-4">

        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-body">
                    <h5 class="card-title">Produtos por Categoria</h5>
                    <canvas id="graficoCategorias"></canvas>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-body">
                    <h5 class="card-title">Situação do Estoque</h5>
                    <canvas id="graficoEstoque"></canvas>
                </div>
            </div>
        </div>

    </div>

    <!-- MENSAGENS -->
    <?php if (session()->getFlashdata('sucesso')): ?>
        <div class="alert alert-success">
            <?= session()->getFlashdata('sucesso') ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('erros')): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach (session()->getFlashdata('erros') as $erro): ?>
                    <li><?= esc($erro) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <!-- LISTA DE PRODUTOS -->
    <div class="card shadow">
        <div class="card-body">

            <h5 class="mb-3">Lista de Produtos</h5>

            <!-- PESQUISA E FILTROS -->
            <form action="<?= base_url('produtos') ?>" method="get" class="mb-3">

                <div class="input-group">

                    <input
                        type="text"
                        name="busca"
                        class="form-control"
                        placeholder="Pesquisar produto pelo nome..."
                        value="<?= esc($busca ?? '') ?>"
                    >

                    <select name="categoria" class="form-select">
                        <option value="">Todas as categorias</option>

                        <?php foreach ($categorias as $cat): ?>
                            <option value="<?= esc($cat) ?>"
                                <?= ($categoriaSelecionada ?? '') == $cat ? 'selected' : '' ?>>
                                <?= esc($cat) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <select name="situacao" class="form-select">
                        <option value="">Todas as situações</option>

                        <option value="disponivel"
                            <?= ($situacaoSelecionada ?? '') == 'disponivel' ? 'selected' : '' ?>>
                            Disponíveis
                        </option>

                        <option value="estoque_baixo"
                            <?= ($situacaoSelecionada ?? '') == 'estoque_baixo' ? 'selected' : '' ?>>
                            Estoque baixo
                        </option>

                        <option value="sem_estoque"
                            <?= ($situacaoSelecionada ?? '') == 'sem_estoque' ? 'selected' : '' ?>>
                            Sem estoque
                        </option>
                    </select>

                    <button class="btn btn-dark" type="submit">
                        Pesquisar
                    </button>

                    <a href="<?= base_url('produtos') ?>" class="btn btn-outline-secondary">
                        Limpar
                    </a>

                </div>
            </form>

            <!-- TABELA -->
            <div class="table-responsive">

                <table class="table table-striped table-bordered align-middle">

                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Nome</th>
                            <th>Descrição</th>
                            <th>Preço</th>
                            <th>Quantidade</th>
                            <th>Categoria</th>
                            <th>Ações</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (!empty($produtos)): ?>

                            <?php foreach ($produtos as $produto): ?>

                                <tr>
                                    <td><?= esc($produto['id']) ?></td>
                                    <td><?= esc($produto['nome']) ?></td>
                                    <td><?= esc($produto['descricao']) ?></td>

                                    <td>
                                        R$ <?= number_format($produto['preco'], 2, ',', '.') ?>
                                    </td>

                                    <td>
                                        <?php if ($produto['quantidade'] == 0): ?>
                                            <span class="badge bg-danger">Sem estoque</span>

                                        <?php elseif ($produto['quantidade'] <= 5): ?>
                                            <span class="badge bg-warning text-dark">Estoque baixo</span>

                                        <?php else: ?>
                                            <span class="badge bg-success">Disponível</span>
                                        <?php endif; ?>

                                        <div>
                                            <?= esc($produto['quantidade']) ?> unidades
                                        </div>
                                    </td>

                                    <td><?= esc($produto['categoria']) ?></td>

                                    <td>
                                        <a href="<?= base_url('produtos/editar/' . $produto['id']) ?>"
                                           class="btn btn-editar btn-sm">
                                            Editar
                                        </a>

                                        <a href="<?= base_url('produtos/excluir/' . $produto['id']) ?>"
                                           class="btn btn-excluir btn-sm"
                                           onclick="return confirm('Tem certeza que deseja excluir este produto?')">
                                            Excluir
                                        </a>
                                    </td>
                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="7" class="text-center">
                                    Nenhum produto cadastrado.
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

            <!-- PAGINAÇÃO -->
            <div class="mt-3">
                <?= $pager->links() ?>
            </div>

        </div>
    </div>

    <footer class="rodape">
        <p>StockControl - Sistema de Controle de Estoque</p>
    </footer>

</main>

<!-- BIBLIOTECA DOS GRÁFICOS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    // Gráfico de produtos por categoria
    const graficoCategorias = document.getElementById('graficoCategorias');

    new Chart(graficoCategorias, {
        type: 'bar',
        data: {
            labels: <?= json_encode($categoriasGrafico) ?>,
            datasets: [{
                label: 'Quantidade de produtos',
                data: <?= json_encode($quantidadesGrafico) ?>,
                backgroundColor: '#D4AF37',
                borderColor: '#B8860B',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true
        }
    });

    // Gráfico da situação do estoque
    const graficoEstoque = document.getElementById('graficoEstoque');

    new Chart(graficoEstoque, {
        type: 'doughnut',
        data: {
            labels: <?= json_encode(array_keys($situacoesGrafico)) ?>,
            datasets: [{
                data: <?= json_encode(array_values($situacoesGrafico)) ?>,
                backgroundColor: ['#D4AF37', '#E67E22', '#DC3545']
            }]
        },
        options: {
            responsive: true
        }
    });
</script>

</body>
</html>
