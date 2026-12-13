<?php include("../../private/data/DOA_FunctionsBasic.php"); 


$functions = new DOA_FunctionsBasic($conn);

$ResultPagos = $functions->verPagos($_SESSION['gym_id']);



?>

<div class="card" style="flex-direction:column;">
    <h3 style="color: var(--text-main);" >Tabla de pagos</h3>
<table >
    <thead>
        <tr>
            <th>ID</th>
            <th>Cliente</th>
            <th>Ticket</th>
            <th>Monto</th>
            <th>Concepto</th>
            <th>Fecha de Pago</th>
        </tr>
    </thead>
    <tbody>
            <?php foreach($ResultPagos as $p): ?>
            <tr>
                <td>#<?php echo $p['id']; ?></td>
                <td style="font-weight: 600;"><?php echo $p['nombre_completo'] ?: 'Consumidor Final'; ?></td>
                <td class="ticket-id"><?php echo $p['ticket']; ?></td>
                <td class="monto-pago">$<?php echo number_format($p['monto'], 2); ?></td>
                <td><?php echo $p['concepto']; ?></td>
                <td style="color: var(--text-muted);"><?php echo $p['created_at']; ?></td>
            </tr>
            <?php endforeach; ?>

    </tbody>
</table>
</div>