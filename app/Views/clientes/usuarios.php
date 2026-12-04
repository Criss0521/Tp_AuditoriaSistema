<div class="container-fluid">
    <div class="row">
        <div class="col">
            <h2>
                <?php echo $titulo; ?>
            </h2>
        </div>
        <div class="col-12 d-flex justify-content-end">
            <a class="btn btn-success" href="<?php echo base_url();?>Clientes/nuevo">
                <i class="bi bi-plus-circle"></i>
                Agregar
            </a>
        </div>
    </div>
    <table id="tabladatos">
        <thead>
            <tr>
                <th>Apellido</th>
                <th>Nombre</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody> <!-- no cambiar el $clientes de aca -->
            <?php foreach ($clientes as $Clientes) { ?>
                <tr> 
                    <td> 
                        <?php echo $Clientes["apellido"]; ?>
                    </td>
                    <td> 
                        <?php echo $Clientes["nombre"]; ?>
                    </td>
                    <td> 
                        <a class="btn btn-info" href="<?php echo base_url();?>clientes/editar/<?php echo $Clientes["id"];?>">
                            <i class="bi bi-pencil-square"></i>
                        </a>
                        <a class="btn btn-danger" href="<?php echo base_url();?>clientes/borrar/<?php echo $Clientes["id"];?>">
                            <i class="bi bi-trash3-fill"></i>
                        </a>
                    </td>
                </tr>
                


            <?php } ?>
        
        </tbody>
    </table>
</div>