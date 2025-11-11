<?php
require 'config/config.php';
require 'clases/Coneccion.php';
require 'clases/Region.php';
$region = new Region();
$regiones = $region->lstCard(); // para llamar al metodo y traer las regiones.
include 'includes/over-all-header.html';
include 'includes/nav.php';
?>
    <style>
        .centro_V{
            padding-top: 5px;
            padding-right: 5px;
            margin-right: 5px;
            margin-right: 15px;
        }
    </style>
    <main class="container bg-light rounded text-secondary  col-xs-6 col-md-8">
        <h1 class="py-3 " style="text-align: center;">Alta de una nueva Tarjeta</h1>
        <div class="bg-light border p-4 m-2 " >
            <form action="agregarRegion.php" method="post">
                <div class="input-group ">
                    <span class="centro_V"> Materia: </span> &nbsp;
                    <select name="materia" id="materia" class="form-control centro_V"
                            style="width: 100px" value="" required/>
                        <option value=""  >Seleccione Materia</option>
                        <?php
                        echo("uuuu");
                        foreach ( $regiones as $region){
                            echo( "kkk=" );
                            ?>
                            <option value="
                                <?=$region['id_teacher'] ?> " > <!-- que es esto ?= o ?php? -->
                                <?= $region['teacher'] ?>
                            </option>
                            <?php
                        }
                        ?>
                    </select>

                    <span class="centro_V"> Status: </span>
                    <select name="status" id="status" class="form-control centro_V"
                            style="width: 100px" value="" >
                        <option value=""  >Seleccione</option>
                        <option value="no_empezo" selected>No empezo</option>
                        <option value="iniciado">Iniciado</option>
                        <option value="termino">Termino</option>
                        <option value="abandonado">Abandonado</option>
                  </select>
                </div>
                <br/>

                <div class="input-group">
                    <span class="centro_V"> Profesor: </span>
                    <select name="profesor" id="profesor" class="form-control centro_V"
                            style="width: 100px" value="" required>
                        <option value=""  >Seleccione</option>
                        <option value="pepe">pepe</option>
                        <option value="marta">marta</option>
                    </select>

                    <span class="centro_V">Califc: </span>
                    <select name="califc" id="profesor" class="form-control centro_V"
                            style="width: 100px" value="" >
                        <option value=""  >Seleccione</option>
                        <option value="indf" style="background-color: gray">:¬|</option>
                        <option value="bien" style="background-color: lightblue">:¬)</option>
                        <option value="muy_Bien" style="background-color: green">:¬) :¬) </option>
                        <option value="mal" style="background-color: darkred">:¬( </option>
                        <option value="muy_Mal" style="background-color: red">:¬( :¬( </option>
                    </select>
                </div> <br/>

                <div class="input-group">
                    <span class="centro_V"> Dias: </span>&nbsp;&nbsp;&nbsp;&nbsp;
                    &nbsp;&nbsp;
                    <select name="dias_S" id="dias_S" class="form-control centro_V"
                    style="width: 100px">
                        <option value="Lunes">Lunes</option>
                        <option value="Martes">Martes</option>
                        <option value="Miercoles">Miercoles</option>
                        <option value="Jueves">Jueves</option>
                        <option value="Viernes">Viernes</option>
                        <option value="Sabado">Sabado</option>
                    </select>
                    <input type="text" name="dias" class="form-control  centro_V "
                           pattern="[A-Za-z,]{5,44}" style=" width: 100px"   >
                </div>
                <hr/>
                <div class="input-group">
                    <span class="centro_V "> Hora Inicio: </span>   &nbsp; &nbsp;
                    <input type="time" name="hora_I" class="form-control centro_V " style="width: 20%" >
                    &nbsp;
                    <span class="centro_V "> Hora Fin: </span>
                    &nbsp;&nbsp;&nbsp;&nbsp;
                    <input type="time" name="hora_F" class="form-control centro_V  " style="width: 20%"  > <br>
                </div> <br/>

                <div class="input-group">
                    <span class="centro_V "> Fecha Inicial: </span>
                    <input type="date" name="fecha_I"  class="form-control centro_V" style="width: 30%"  >

                    &nbsp; <span class="centro_V "> Fecha Final: </span>  &nbsp;
                    <input type="date" name="fecha_F" class="form-control centro_V " style="width: 30%"  > <br>
                </div>
                <hr/>
                <div class="input-group ">
                    <span class="centro_V"> Email: </span> &nbsp;
                    <input type="email" name="email" class="form-control centro_V " max="45"    >

                    <span class="centro_V"> www: </span> &nbsp;
                    <input type="text" name="www" class="form-control centro_V " max="45"    >
                </div> <br/>

                <div class="input-group ">
                    <span class="centro_V"> Drive: </span> &nbsp;
                    <input type="email" name="drive" class="form-control centro_V "
                            max="45"    >

                    <span class="centro_V"> Files: </span> &nbsp;
                    <input type="text" name="files" class="form-control centro_V " max="45"    >
                </div> <br/>

                <button class="btn btn-dark">Agregar Tarjeta</button>
                <a href="adminRegiones.php" class="btn btn-outline-secondary">
                    Volver al panel de Tarjetas
                </a>
            </form>
        </div>
    </main>

<?php
include 'includes/footer.php';
?>