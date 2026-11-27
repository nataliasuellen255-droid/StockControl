
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatório - StockControl</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f5f5;
            padding: 30px;
        }

        .titulo {
            color: #b8860b;
            font-weight: bold;
        }

        .card {
            border: none;
        }

        @media print {
            .nao-imprimir {
                display: none !important;
            }

            body {
                background: white;
                padding: 0;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <h2 class="titulo mb-4">Relatório de Estoque - StockControl</h2>

    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h6>Total de Produtos</h6>
                    <h3><?= $totalProdutos ?></h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h6>Unidades em Estoque</h6>
                    <h3><?= $totalEstoque ?></h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h6>Valor Total do Estoque</h6>
                    <h3>R$ <?= number_format($valorTotal, 2, ',', '.') ?></h3>
                </div>
            </div>
        </div>

    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <h5 class="mb-3">Lista de Produtos</h5>

            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Nome</th>
                            <th>Categoria</th>
                            <th>Preço</th>
                            <th>Quantidade</th>
                            <th>Valor em Estoque</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($produtos as $produto): ?>
                            <tr>
                                <td><?= esc($produto['id']) ?></td>
                                <td><?= esc($produto['nome']) ?></td>
                                <td><?= esc($produto['categoria']) ?></td>
                                <td>
                                    R$ <?= number_format($produto['preco'], 2, ',', '.') ?>
                                </td>
                                <td><?= esc($produto['quantidade']) ?></td>
                                <td>
                                    R$ <?= number_format(
                                        $produto['preco'] * $produto['quantidade'],
                                        2,
                                        ',',
                                        '.'
                                    ) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>

                </table>
            </div>

        </div>
    </div>

    <div class="mt-4 nao-imprimir">
        <button onclick="window.print()" class="btn btn-dark">
            Imprimir Relatório
        </button>

        <a href="<?= base_url('produtos') ?>" class="btn btn-outline-secondary">
            Voltar aos Produtos
        </a>
    </div>

</div>

</body>
</html>
