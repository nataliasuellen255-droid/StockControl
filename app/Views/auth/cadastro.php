
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro - StockControl</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f5f5;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card {
            width: 100%;
            max-width: 450px;
            border: none;
            border-top: 5px solid #D4AF37;
        }

        .titulo {
            color: #B8860B;
            font-weight: bold;
        }
    </style>
</head>

<body>

<div class="card shadow p-4">

    <h3 class="titulo text-center mb-4">StockControl</h3>
    <h5 class="text-center mb-4">Criar Conta</h5>

    <?php if (session()->getFlashdata('erros')): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach (session()->getFlashdata('erros') as $erro): ?>
                    <li><?= esc($erro) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="<?= base_url('cadastro/salvar') ?>" method="post">

        <?= csrf_field() ?>

        <div class="mb-3">
            <label class="form-label">Nome</label>
            <input
                type="text"
                name="nome"
                class="form-control"
                value="<?= old('nome') ?>"
                required
            >
        </div>

        <div class="mb-3">
            <label class="form-label">E-mail</label>
            <input
                type="email"
                name="email"
                class="form-control"
                value="<?= old('email') ?>"
                required
            >
        </div>

        <div class="mb-3">
            <label class="form-label">Senha</label>
            <input
                type="password"
                name="senha"
                class="form-control"
                minlength="6"
                required
            >
        </div>

        <button type="submit" class="btn btn-dark w-100">
            Cadastrar
        </button>

    </form>

    <p class="text-center mt-3 mb-0">
        Já tem uma conta?
        <a href="<?= base_url('login') ?>">Entrar</a>
    </p>

</div>

</body>
</html>
