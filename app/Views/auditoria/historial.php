
<div class="container-fluid">
    <h2>Historial de auditoría</h2>

    <p>En esta sección se registran las operaciones realizadas sobre los clientes.</p>

    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Fecha y hora</th>
                    <th>Usuario</th>
                    <th>Cliente</th>
                    <th>Acción</th>
                    <th>Detalles</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($registros)): ?>
                    <tr>
                        <td colspan="5">Todavía no hay operaciones registradas.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($registros as $registro): ?>
                        <tr>
                            <td><?= esc($registro['fecha_hora']) ?></td>
                            <td><?= esc($registro['usuario'] ?? 'Usuario no disponible') ?></td>
                            <td>
                                <?= esc(($registro['cliente_apellido'] ?? '') . ', ' . ($registro['cliente_nombre'] ?? '')) ?>
                            </td>
                            <td><?= esc($registro['accion']) ?></td>
                            <td>
                                <small><?= esc($registro['detalles'] ?? '') ?></small>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <a href="<?= base_url('Clientes') ?>" class="btn btn-primary">Volver a clientes</a>
</div>
