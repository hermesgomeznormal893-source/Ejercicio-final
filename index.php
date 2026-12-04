<?php

require_once __DIR__ . '/src/Conexion.php';

$pagos = [];
$errorConsulta = null;

try {
    $pdo = Conexion::obtenerConexion();
    $stmt = $pdo->query(
        'SELECT id, metodo, monto_base, ajuste, monto_final, creado_en
         FROM pagos
         ORDER BY id DESC'
    );
    $pagos = $stmt->fetchAll();
} catch (PDOException $e) {
    $errorConsulta =
        'No se pudo cargar el historial desde MySQL. Verifica que la base de datos poo_pagos exista.';
}

$estado = $_GET['estado'] ?? null;
$msg = $_GET['msg'] ?? null;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Pagos - POO PHP + MySQL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">

    <h1 class="h3 mb-4">
        Sistema de Registro de Pagos
        <span class="badge text-bg-secondary fs-6">POO + MySQL</span>
    </h1>

    <?php if ($msg): ?>
        <div class="alert alert-<?= $estado === 'ok' ? 'success' : 'danger' ?>
                    alert-dismissible fade show"
             role="alert">
            <?= htmlspecialchars($msg, ENT_QUOTES, 'UTF-8') ?>
            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Cerrar"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm mb-5">
        <div class="card-header bg-primary text-white">
            <strong>Nueva operación</strong>
        </div>

        <div class="card-body">
            <form action="procesar.php" method="POST" class="row g-3">

                <div class="col-md-6">
                    <label for="monto_base" class="form-label">
                        Monto base
                    </label>
                    <input type="number"
                           step="0.01"
                           min="0.01"
                           class="form-control"
                           id="monto_base"
                           name="monto_base"
                           required
                           placeholder="Ej. 100.00">
                </div>

                <div class="col-md-6">
                    <label for="metodo" class="form-label">
                        Modalidad de pago
                    </label>
                    <select class="form-select"
                            id="metodo"
                            name="metodo"
                            required>
                        <option value="" selected disabled>
                            Selecciona una modalidad...
                        </option>
                        <option value="tarjeta">
                            Tarjeta (+5% recargo)
                        </option>
                        <option value="transferencia">
                            Transferencia (0% ajuste)
                        </option>
                        <option value="efectivo">
                            Efectivo (-3% descuento)
                        </option>
                    </select>
                </div>

                <div class="col-12">
                    <button type="submit" class="btn btn-primary">
                        Registrar pago
                    </button>
                    <button type="reset" class="btn btn-outline-secondary">
                        Limpiar
                    </button>
                </div>

            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
            <strong>Historial de pagos registrados</strong>
        </div>

        <div class="card-body">

            <?php if ($errorConsulta): ?>
                <div class="alert alert-warning mb-0">
                    <?= htmlspecialchars(
                        $errorConsulta,
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>
                </div>
            <?php elseif (empty($pagos)): ?>
                <p class="text-muted mb-0">
                    Aún no hay operaciones registradas.
                </p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Modalidad</th>
                                <th class="text-end">Monto base</th>
                                <th class="text-end">Ajuste</th>
                                <th class="text-end">Monto final</th>
                                <th>Fecha</th>
                            </tr>
                        </thead>
                        <tbody>

                        <?php foreach ($pagos as $pago): ?>
                            <?php $ajuste = (float) $pago['ajuste']; ?>

                            <tr>
                                <td><?= (int) $pago['id'] ?></td>

                                <td>
                                    <?= htmlspecialchars(
                                        $pago['metodo'],
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>
                                </td>

                                <td class="text-end">
                                    <?= number_format(
                                        (float) $pago['monto_base'],
                                        2
                                    ) ?>
                                </td>

                                <td class="text-end
                                    <?= $ajuste > 0
                                        ? 'text-danger'
                                        : ($ajuste < 0
                                            ? 'text-success'
                                            : '') ?>">

                                    <?= ($ajuste > 0 ? '+' : '')
                                        . number_format($ajuste, 2) ?>
                                </td>

                                <td class="text-end fw-bold">
                                    <?= number_format(
                                        (float) $pago['monto_final'],
                                        2
                                    ) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars(
                                        $pago['creado_en'],
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                        </tbody>
                    </table>
                </div>
            <?php endif; ?>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>
</body>
</html>