<?php
    require 'config/config.php';
    require 'clases/Coneccion.php';
    require 'clases/Region.php';

    include 'includes/over-all-header.html';
    include 'includes/nav.php';
?>
_get [ get_id]

// ´pasar un paraemtro para pasar el id para poder modificarla.
        <main role="main" class="inner cover">
            <h1 class="py-3">Modificar de una nueva Region</h1>

            <div class="bg-light border p-4 m-4" >
                <div class="alert alert- <?= $clase ?>  ">
                    <?= $mensaje ?>
                    <br/>

                </div>
            </div>
        </main>

<?php
    include 'includes/footer.php';
?>