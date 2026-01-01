<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard financeiro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body class="container card my-5">

    <h2 class="card-header">Dashboard financeiro</h2>

    <div class="card-body d-flex gap-5 justify-content-around">

        <div class="card" style="width: 18rem">
            <div class="card-body">
                <h5 class="card-title text-success">Receitas</h5>
                <p class="card-text">R$ <?= number_format($totalReceitas, 2, ',', '.') ?></p>
            </div>
        </div>

        <div class="card" style="width: 18rem">
            <div class="card-body">
                <h5 class="card-title text-danger">Despesas</h5>
                <p class="card-text">R$ <?= number_format($totalDespesas, 2, ',', '.') ?></p>
            </div>
        </div>

        <div class="card" style="width: 18rem">
            <div class="card-body">
                <h5 class="card-title text-primary">Saldo</h5>
                <p class="card-text">R$ <?= number_format($saldo, 2, ',', '.') ?></p>
            </div>
        </div>
    </div>

    <div class="botoes d-flex mb-3 gap-3">
        <div>
        <a href="index.php?acao=lancamentos" class="btn btn-outline-primary">Ver lançamentos</a>
    </div>
    <div>
        <a href="index.php?acao=criar" class="btn btn-outline-success">Novo lançamento</a>
    </div>
    </div>
</body>
</html>