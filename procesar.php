<?php

require_once __DIR__ . '/src/Conexion.php';
require_once __DIR__ . '/src/PagoTarjeta.php';
require_once __DIR__ . '/src/PagoTransferencia.php';
require_once __DIR__ . '/src/PagoEfectivo.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$metodoSeleccionado = $_POST['metodo'] ?? '';
$montoBaseRaw = $_POST['monto_base'] ?? '';

if (!is_numeric($montoBaseRaw) || (float)$montoBaseRaw <= 0) {
    header('Location: index.php?estado=error&msg=' . urlencode('Ingresa un monto base válido mayor a 0.'));
    exit;
}

$montoBase = round((float)$montoBaseRaw, 2);

switch ($metodoSeleccionado) {
    case 'tarjeta':
        $metodoPago = new PagoTarjeta();
        break;
    case 'transferencia':
        $metodoPago = new PagoTransferencia();
        break;
    case 'efectivo':
        $metodoPago = new PagoEfectivo();
        break;
    default:
        header('Location: index.php?estado=error&msg=' . urlencode('Selecciona una modalidad de pago válida.'));
        exit;
}

$nombreMetodo = $metodoPago->getNombre();
$ajuste = $metodoPago->calcularAjuste($montoBase);
$montoFinal = $metodoPago->calcularTotal($montoBase);

try {
    $pdo = Conexion::obtenerConexion();
    $sql = "INSERT INTO pagos (metodo, monto_base, ajuste, monto_final) VALUES (:metodo, :monto_base, :ajuste, :monto_final)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':metodo' => $nombreMetodo,
        ':monto_base' => $montoBase,
        ':ajuste' => $ajuste,
        ':monto_final' => $montoFinal,
    ]);

    header('Location: index.php?estado=ok');
    exit;
} catch (PDOException $e) {
    header('Location: index.php?estado=error&msg=' . urlencode('Error al guardar en MySQL: ' . $e->getMessage()));
    exit;
}
