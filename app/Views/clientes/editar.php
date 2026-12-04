
<div class="container-fluid">
    <h2>Editar cliente</h2>

    <form action="<?= base_url('clientes/actualizar/' . $cliente['id']) ?>"
          method="post">
        <?= csrf_field() ?>

        <label class="form-label" for="apellido">Apellido</label>
        <input class="form-control" type="text" id="apellido"
               name="apellido" required
               value="<?= esc($cliente['apellido']) ?>">

        <label class="form-label" for="nombre">Nombre</label>
        <input class="form-control" type="text" id="nombre"
               name="nombre" required
               value="<?= esc($cliente['nombre']) ?>">

        <label class="form-label" for="telefono">Teléfono</label>
        <input class="form-control" type="tel" id="telefono"
               name="telefono"
               value="<?= esc($cliente['telefono'] ?? '') ?>">

        <label class="form-label" for="domicilio">Domicilio</label>
        <input class="form-control" type="text" id="domicilio"
               name="domicilio"
               value="<?= esc($cliente['domicilio'] ?? '') ?>">

        <label class="form-label" for="email">Email</label>
        <input class="form-control" type="email" id="email"
               name="email"
               value="<?= esc($cliente['email'] ?? '') ?>">

        <label class="form-label" for="cuenta">Cuenta corriente</label>
        <select class="form-control" name="cuenta" id="cuenta">
            <option value="1" <?= $cliente['cuenta'] == 1 ? 'selected' : '' ?>>
                Sí
            </option>
            <option value="0" <?= $cliente['cuenta'] == 0 ? 'selected' : '' ?>>
                No
            </option>
        </select>

        <br>

        <button class="btn btn-success" type="submit">Guardar cambios</button>
        <a class="btn btn-secondary" href="<?= base_url('Clientes') ?>">
            Cancelar
        </a>
    </form>
</div>
