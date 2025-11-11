<?php
    require 'config/config.php';
    require 'clases/Coneccion.php';
    require 'clases/Region.php';

    $region = new Region();
    $regiones = $region->listarRegiones(); // para llamar al metodo y traer las regiones.

    // echo('1111111: ' . $regiones);
    include 'includes/over-all-header.html';
    include 'includes/nav.php';
    ?>
        <main role="main" class="inner cover">
            <h1 class="cover-heading">Panel de 111666g12 ddadministracion de Regiones</h1>
            <table class="table table-bordered table-stripped table-hover">
                <thead class="thead-light">
                    <tr>
                        <th> #</th>
                        <th> Region</th>
                        <th colspan="2">
                            <a href="formModficarRegion.php?regID= <?    ?> " class="btn btn-success">Agregar</a>
                            <!-- // poner algo aaqui  modoficar -->
                        </th>
                        <th colspan="2">
                            <a href="formEliminarRegion.php?regID= <?    ?> " class="btn btn-success">Agregar</a>
                            <!-- // poner algo aaqui  modoficar -->
                        </th>
                    </tr>
                </thead>
                <tbody>
                <?php
                    // echo('222');
                    foreach( $regiones as $region){
                ?>
                    <tr>
                        <td> <?= $region['regID'] ?> </td>
                        <td> <?= $region['regNombre'] ?> </td>
                        <td>
                            <a href="" class="btn btn-warning">Modificar</a>
                        </td>
                        <td>
                            <a href="" class="btn btn-danger">Eliminar</a>
                        </td>
                    </tr>
                <?php
                    }
                ?>

                </tbody>
            </table>
        </main>
<?php
    include 'includes/footer.php';
?>
