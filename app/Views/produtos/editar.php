<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Produto - StockControl</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h1 class="text-center mb-4">StockControl</h1>

    <div class="card shadow">
        <div class="card-body">
            <h4 class="mb-4">Editar Produto</h4>

            <?php if (session()->getFlashdata('erros')): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach (session()->getFlashdata('erros') as $erro): ?>
                            <li><?= esc($erro) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('produtos/atualizar/' . $produto['id']) ?>" method="post">

                <?= csrf_field() ?>

                <div class="mb-3">
                    <label class="form-label">Nome</label>
                    <input type="text" name="nome" class="form-control"
                        value="<?= esc(old('nome', $produto['nome'])) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Descrição</label>
                    <textarea name="descricao" class="form-control" required><?= esc(old('descricao', $produto['descricao'])) ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Preço</label>
                    <input type="number" name="preco" class="form-control"
                        step="0.01" min="0.01"
                        value="<?= esc(old('preco', $produto['preco'])) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Quantidade</label>
                    <input type="number" name="quantidade" class="form-control"
                        min="0" value="<?= esc(old('quantidade', $produto['quantidade'])) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Categoria</label>
                    <input type="text" name="categoria" class="form-control"
                        value="<?= esc(old('categoria', $produto['categoria'])) ?>" required>
                </div>

                <button type="submit" class="btn btn-primary">
                    Atualizar Produto
                </button>

                <a href="<?= base_url('produtos') ?>" class="btn btn-secondary">
                    Voltar
                </a>

            </form>
        </div>
    </div>
</div>

</body>
</html>