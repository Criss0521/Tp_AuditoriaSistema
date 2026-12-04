
<div class="container-fluid">
    <h2>Verificación de integridad</h2>

    <p>
        Esta sección comprueba si los datos de los clientes coinciden
        con los hashes HMAC-SHA256 almacenados.
    </p>

    <form action="<?= base_url('integridad/inicializar') ?>" method="post">
        <?= csrf_field() ?>
        <button type="submit" class="btn btn-primary mb-3">
            Generar hashes pendientes
        </button>
    </form>

    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Cliente</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($clientes)): ?>
                    <tr>
                        <td colspan="3">No hay clientes para verificar.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($clientes as $cliente): ?>
                        <tr>
                            <td><?= esc($cliente['id']) ?></td>
                            <td>
                                <?= esc($cliente['apellido'] . ', ' . $cliente['nombre']) ?>
                            </td>
                            <td>
                                <?php if ($cliente['estado_integridad']): ?>
                                    <span class="badge badge-success">Íntegro</span>
                                <?php else: ?>
                                    <span class="badge badge-danger">No verificado</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <a href="<?= base_url('Clientes') ?>" class="btn btn-secondary">
        Volver a clientes
    </a>
</div>
