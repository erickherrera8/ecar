<?php foreach($autos as $auto): ?>
    <div>
        <p><b>Placa:</b> <?= $auto['placa'] ?></p>
        <p><b>Marca:</b> <?= $auto['marca'] ?></p>
        <p><b>Modelo:</b> <?= $auto['modelo'] ?></p>

        <?php if ($_SESSION['cedula'] !== $auto['cedula_usuario']): ?>
        <form method="POST" action="solicitar_compra.php">
            <input type="hidden" name="placa_auto" value="<?= $auto['placa'] ?>">
            <button type="submit">Solicitar compra</button>
        </form>
        <?php else: ?>
        <p><em>Es tu auto</em></p>
        <?php endif; ?>
    </div>
<?php endforeach; ?>
