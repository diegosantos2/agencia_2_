<?php
ini_set('display_errors','1');
ini_set('display_startup_errors','1');
ini_set('error_reporting','1');


    require 'config/config.php';
    require 'clases/Coneccion.php';
    require 'clases/Destino.php';

    $destino = new Destino();
    $destinos = $destino->listarDestinos(); // para llamar al metodo y traer las regiones.

    // echo('1111111: ' . $destinos);
    include 'includes/over-all-header.html';
    include 'includes/nav.php';
?>

        <main role="main" class="inner cover">
            <h1 class="cover-heading">Panel de administracion de Destinos</h1>

            <table class="table table-bordered table-stripped table-hover">
                <thead class="thead-light">
                    <tr>
                        <th> #</th>
                        <th>Nombre Destino</th>
                        <th>Region</th>
                        <th>Precio</th>
                        <th>Totales</th>
                        <th>Disponibles</th>
                        <th> Nombre Destino</th>
                        <th colspan="2">
                            <a href="" class="btn btn-success">Agregar</a>
                        </th>
                    </tr>
                </thead>
                <tbody>
                <?php
                    // echo('222');
                    foreach( $destinos as $destino){
                ?>
                    <tr
                        <!-- destID, destNombre, regID, destPrecio, destAsientos, destDisponibles, destActivo; -->
                        <td> <?= $destino['destID'] ?> </td>
                        <td> <?= $destino['destNombre'] ?> </td>
                        <td> <?= $destino['regNombre'] ?> </td>
                        <td> <?= $destino['destPrecio'] ?> </td>
                        <td> <?= $destino['destAsientos'] ?> </td>
                        <td> <?= $destino['destDisponibles'] ?> </td>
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