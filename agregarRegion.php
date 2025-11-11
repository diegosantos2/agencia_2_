<?php
    // esta ventana se usa para llamar a la funcion agregarRegion y para mostrar el resultado.

require 'config/config.php';
    require 'clases/Coneccion.php';
    // echo("Antes del obj -- post por regNombre= " . $_POST['regNombre'] . "<br/>");
    require 'clases/Region.php';

    $region = new Region();
    // Aqui no hace falta pasar el parametro $_POST['regNombre'] porque como
    // incluimos la clase Region en este contexto ahora esta en el ambito privado.
    // Es decir, no hace falta decir $regNombre = $_POST['regNombre'];
    // porque cuando se llama a esta metodo de agregarRegion puede tomar el valor de este $_POST
    // porque esta en el mismo ambito.
    //$chequeo = $region->agregarRegion(); // Aqui debe de regresar true o false si pudo o no insertar.
    // echo('$chequeo= ' . $chequeo . '<br/>');

    $chequeo= '';
    $clase = 'danger';
    $mensaje= 'No se pudo agregar la region';

    $chequeo= $region->addCard();
    //echo("chequeo= " . $chequeo);

    if (is_bool($chequeo) === true) {
        $clase = 'success';
        $mensaje = "Region: " . $region->getIdMatter() . 'agregada correctamente con el id=' . $region->getRegID() . " <br/> rowsAffeted=" . $region->getRowAffected();
        // echo('rslt= ' . $mensaje . ' <br/>');
    } else {
        $mensaje = $chequeo . "<br/>";
        $clase = 'danger';
    }
    include 'includes/over-all-header.html';
    include 'includes/nav.php';
?>

        <main role="main" class="inner cover">
            <h1 class="py-3">Alta de una nueva Region</h1>

            <div class="bg-light border p-4 m-4" >
                <div class="alert alert-<?=$clase?>  ">
                    <?= $mensaje ?>
                    <br/>

                </div>
            </div>
        </main>

<?php
    include 'includes/footer.php';
?>