<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lançamentos financeiros</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body class="container">

<nav class="navbar bg-body-tertiary py-5">
    <div class="container-fluid">
        <a href="?acao=lancamentos" class="navbar-brand">Lançamentos financeiros</a>
        <div>
            <a href="?acao=criar" class="btn btn-outline-primary">+ Novo lançamento</a>
            <a href="?" class="btn btn-outline-success">Dashboard</a>
        </div>
    </div>
</nav>

<div class="card mb-5">
    <div class="card-body">
        <div class="saldo-total">
            <strong>Saldo total:</strong> R$ <?= number_format($saldoTotal, 2, ',', '.') ?>
        </div>
        <div class="saldo-periodo">
            <?php if($saldoPeriodo !== null): ?>
                <strong>Saldo no período:</strong> R$ <?= number_format($saldoPeriodo, 2, ',', '.') ?>
            <?php endif; ?>
        </div>
    </div>
</div>

    <form method="get">
        <input type="hidden" name="acao" value="listar">

        <div class="mb-3">
            <label for="tipo" class="form-label">Tipo</label>
            <select name="tipo" class="form-control">
                <option value="">Todos</option>
                <option value="receita">Receita</option>
                <option value="despesa">Despesa</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="categoria" class="form-label">Categoria</label>
            <input type="text" name="categoria" class="form-control">
        </div>

        <div class="mb-3">
            <label for="data-inicio" class="form-label">Data início</label>
            <input type="date" name="data-inicio" class="form-control">
        </div>

        <div class="mb-3">
            <label for="data-fim" class="form-label">Data início</label>
            <input type="date" name="data-fim" class="form-control">
        </div>

        <button type="submit" class="btn btn-secondary">Filtrar</button>
    </form>

    <table class="table">
        <thead>
            <tr>
                <th>Data</th>
                <th>Descrição</th>
                <th>Categoria</th>
                <th>Tipo</th>
                <th>Valor</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach($lancamentos as $l): ?>
            <td><?= date('d/m/Y', strtotime($l['data'])) ?></td>
            <td><?= htmlspecialchars($l['descricao']) ?></td>
            <td><?= htmlspecialchars($l['categoria']) ?></td>
            <td><?= ucfirst($l['tipo']) ?></td>
            <td class="<?= $l['tipo'] === 'despesa' ? 'text-danger' : 'text-success' ?>">
                <?= $l['tipo'] === 'despesa' ? '-' : '+' ?>
                R$ <?= number_format($l['valor'], 2, ',', '.') ?>
            </td>
        </tbody>
        <?php endforeach; ?>
    </table>
</body>
</html>