
<div class="container-fluid">
    <h2>Nuevo cliente</h2>

    <form action="<?= base_url('Clientes/insertar') ?>" method="post">
        <?= csrf_field() ?>

        <label class="form-label" for="apellido">Apellido</label>
        <input class="form-control" type="text" id="apellido"
               name="apellido" required>

        <label class="form-label" for="nombre">Nombre</label>
        <input class="form-control" type="text" id="nombre"
               name="nombre" required>

        <label class="form-label" for="telefono">Teléfono</label>
        <input class="form-control" type="tel" id="telefono"
               name="telefono">

        <label class="form-label" for="domicilio">Domicilio</label>
        <input class="form-control" type="text" id="domicilio"
               name="domicilio">

        <label class="form-label" for="email">Email</label>
        <input class="form-control" type="email" id="email"
               name="email">

        <label class="form-label" for="cuenta">Cuenta corriente</label>
        <select class="form-control" name="cuenta" id="cuenta">
            <option value="1">Sí</option>
            <option value="0" selected>No</option>
        </select>

        <br>

        <button class="btn btn-success" type="submit">Guardar</button>
        <a class="btn btn-secondary" href="<?= base_url('Clientes') ?>">
            Cancelar
        </a>
    </form>
</div>
