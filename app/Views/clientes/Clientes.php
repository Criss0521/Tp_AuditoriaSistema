
<div class="container-fluid">
    <div class="row mb-3">
        <div class="col">
            <h2><?= esc($titulo) ?></h2>
        </div>

        <div class="col d-flex justify-content-end">
            <a class="btn btn-success" href="<?= base_url('Clientes/nuevo') ?>">
                <i class="bi bi-plus-circle"></i> Agregar
            </a>
        </div>
    </div>

    <?php if (session()->getFlashdata('mensaje')): ?>
        <div class="alert alert-success">
            <?= esc(session()->getFlashdata('mensaje')) ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger">
            <?= esc(session()->getFlashdata('error')) ?>
        </div>
    <?php endif; ?>

    <div class="table-responsive">
        <table id="tabladatos" class="table table-bordered">
            <thead>
                <tr>
                    <th>Apellido</th>
                    <th>Nombre</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($clientes as $cliente): ?>
                    <tr>
                        <td><?= esc($cliente['apellido']) ?></td>
                        <td><?= esc($cliente['nombre']) ?></td>
                        <td>
                            <a class="btn btn-info"
                               href="<?= base_url('clientes/editar/' . $cliente['id']) ?>">
                                <i class="bi bi-pencil-square"></i>
                            </a>

                            <form action="<?= base_url('clientes/borrar/' . $cliente['id']) ?>"
                                  method="post"
                                  style="display:inline"
                                  onsubmit="return confirm('¿Seguro que querés eliminar este cliente?');">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-danger">
                                    <i class="bi bi-trash3-fill"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
