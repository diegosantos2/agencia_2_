<?php
    require 'config/config.php';
    require 'clases/Coneccion.php';
    require 'clases/Region.php';
$region = new Region();
$regiones = $region->listarRegiones(); // para llamar al metodo y traer las regiones.

    include 'includes/over-all-header.html';
    include 'includes/nav.php';
?>
        <main class="container bg-light rounded text-secondary">
            <h1 class="py-3">Alta de una nuevo Destino</h1>
                <div class="bg-light border p-4 m-4" >
                    <form action="agregarDestino.php" method="post" >
                        Destino:
                        <br>
                        <input type="text" name="regNombre" class="form-control" required>
                        <br>
                        Regiones:
                        <br>

                        <select name="regID" class="form-control" required>
                            <option value="1"> Seleccione una Region </option>
                            <?php

                                foreach ( $regiones as $region){
                                    echo( "kkk=" );
                            ?>
                            <option value="
                                <?=$region['regID'] ?> " > <!-- que es esto ?= o ?php? -->
                                <?= $region['regNombre'] ?>
                            </option>
                            <?php
                                }
                            ?>





                        </select>
                        <br>
                        Precio:
                        <input type="number" name="destAsientos" class="form-control"
                               step="1" min"0" required>
                        <br>
                        Asientos disponibles:
                        <br>
                        <input type="number" name="destDisponibles" class="form-control"
                               step="1" min"0" required>
                        <br>

                        <button class="btn btn-dark">Agregar Destino</button>
                        <a href="adminDestinos.php" class="btn btn-outline-secondary">
                            Volver al panel de Destinos
                        </a>


                    </form>
                </div>
        </main>

<?php
include 'includes/footer.php';
?>