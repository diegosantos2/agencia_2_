<?php
    class Region
    {
        private $regID;
        private $hour_ini;
        private $hour_end;
        private $days;
        private $id_teacher;
        private $email;
        private $drive;
        private $www;
        private $files;
        private $id_matter;
        private $status;
        private $date_ini;
        private $date_end;
        private $otro1;
        private $otro2;
        private $otro3;
        private $otro4;
        private $calification;

        private $getRedID2;

        public function lstCard()
        {
            $link = coneccion:: conectar();
            $sql = "SELECT teachers.id_teacher, concat( teachers.name, ', ', teachers.lastname) as teacher FROM cards.teachers";
            // Preparacion
            $stmt= $link->prepare($sql);
            // Esto gestiona la capa de datos. (mantiene la seguridad)
            $stmt->execute(); // ejecuta la consulta y lo almacena en el objeto.
            $regiones= $stmt-> fetchAll(); // (fetch = 'traer a' trae los datos en este punto !!!)
            return $regiones;
        }

        public function addCard()
        {
            ini_set("display_errors", E_ALL);
            ini_set("error_reporting", E_ALL);
            ini_set('display_startup_errors',E_ALL);
            error_reporting(E_ALL); // this is the one.

            // Validation on parameters. //
            // Clase que tenga:

            $link =Coneccion::conectar(); // Crea un objeto cada vez.
            $smtp= "";
            try {
                // validating the data before continue.
                $this->id_matter= 2;  //= $_POST['matter'];
                $this->hour_ini= ' ';
                $this->hour_end= ' ';
                $this->days= ' ';
                $this->id_teacher= 1;
                $this->email= ' ';
                $this->drive= ' ';
                $this->www= ' ';
                $this->files= ' ';
                $this->status= ' ';
                $this->date_ini= date('2020/08/08');
                $this->date_end= date('2020/08/09');
                $this->otro1= ' ';
                $this->otro2= ' ';
                $this->otro3= ' ';
                $this->otro4= ' ';
                $this->calification= ' ';

                $sql = "INSERT INTO cards.cards
                (hour_ini, hour_end,  days, id_teacher, email, drive, www, files, id_matter, status, 
                date_ini, date_end, calification, otro1, otro2, otro3, otro4 )
                 VALUES
                ( :hour_ini, :hour_end, :days, :id_teacher, :email, :drive, :www, :files, :id_matter, :status, 
                :date_ini, :date_end, :calification, :otro1, :otro2, :otro3, :otro4) ";

                $link->setAttribute(PDO::ATTR_EMULATE_PREPARES,false  );

                /* Configurar ATTR_EMULATE_PREPARES a false puede ser importante ya que le dice a PDO
                                 que deshabilite los prepared statements emulados y sólo utilice los de verdad
                                 (por ejemplo en caso de que el driver no pueda preparar satisfactoriamente la sentencia). */


// probar con esto !!!!
                $link->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                $link->setAttribute(PDO::ATTR_ERRMODE, true);
                /* El error mode no es estrictamente necesario, pero es aconsejable ponerlo.
                De esta forma el script no parará con un Fatal Error cuando algo sale mal,
                y da la posibilidad al desarrollador de capturar (catch) cualquier error lanzado (throw) como PDOExceptcion.  (do not work)*/

                $link->setAttribute(PDO::ERRMODE_EXCEPTION, true); // estos dos deben de ir con dos valores.
                $link->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

                $smtp = $link->prepare($sql);
                $link->beginTransaction(); // empieza la transaction.
                /* PHP analiza y compila los parametros antes de ser enviados al servidor de bases de datos,
                eliminando cualquier posibilidad de inyectar SQL malicioso */
                $err = $link->errorInfo(); // la funcion se realiza en el objeto coneccion no, execute.

                if ($err[0] === '00000' || $err[0] === '01000') { // success

                    $smtp->bindParam(':hour_ini', $this->hour_ini, PDO::PARAM_STR);
                    $smtp->bindParam(':hour_end', $this->hour_end, PDO::PARAM_STR);
                    $smtp->bindParam(':days', $this->days, PDO::PARAM_STR);
                    $smtp->bindParam(':id_teacher', $this->id_teacher, PDO::PARAM_INT);
                    $smtp->bindParam(':email', $this->email, PDO::PARAM_STR);
                    $smtp->bindParam(':drive', $this->drive, PDO::PARAM_STR);
                    $smtp->bindParam(':www', $this->www, PDO::PARAM_STR);
                    $smtp->bindParam(':files', $this->files, PDO::PARAM_STR);
                    $smtp->bindParam(':id_matter', $this->id_matter, PDO::PARAM_INT);
                    $smtp->bindParam(':status', $this->status, PDO::PARAM_STR);
                    $smtp->bindParam(':date_ini', $this->date_ini, PDO::PARAM_STR);
                    $smtp->bindParam(':date_end', $this->date_end, PDO::PARAM_STR);
                    $smtp->bindParam(':otro1', $this->otro1, PDO::PARAM_STR);
                    $smtp->bindParam(':otro2', $this->otro2, PDO::PARAM_STR);
                    $smtp->bindParam(':otro3', $this->otro3, PDO::PARAM_STR);
                    $smtp->bindParam(':otro4', $this->otro4, PDO::PARAM_STR);
                    $smtp->bindParam(':calification', $this->calification, PDO::PARAM_STR);
                    // especifica el tipo de parametro, el nombre. (podria verificar el largo tambine ? ).

                    $rslt = $smtp->execute();
                    if( $rslt ) // Aqui no pasa nunca.
                    {
                    } else { // only when is warning
                        $err = $smtp->errorInfo();
                        $link->rollback();
                        return 'Problema al agregar un tarjeta (r_102) ' . $err[0] . '-' . $err[1] . '-' . $err[2]. '-' ;
                    }

                    $this->setRegID( $link->lastInsertId());
                    $this->setRowAffected( $smtp->rowCount());
                    $link->commit();
                    return true;
                } else {
                    $link->rollback();
                    return 'Problema al agregar una tarjeta (r_103)' . $err[0] . '-' . $err[1] . '-' . $err[2]. '-' ;
                }
            } catch (Exception $e2) {
                return 'errrrrrrr333333333333333333'; // never catch the excepction here
                return $e->getMessage();
            } catch (PDOException $e3) {
                //$link->rollback();
                return  ('eRRRRRRRRRRRRRRRRRRRRRrro en exception');// never catch the excepction here
                return $e->getMessage();
            } // f. try/catch
        } // f. addCard


        public function getRedID2($val = null){
            if (!is_null($val)){
                $this->getRedID2 = $val;
            }
            return $this->getRedID2;
        }

        // Geters & setters
        public function getRegID()
        {
            return $this->regID;
        }
        public function setRegID($regID)
        {
            $this->regID = $regID;
        }
        public function getRowAffected()
        {
            return $this->rowAffected;
        }
        public function setRowAffected($rowAffected)
        {
            $this->rowAffected = $rowAffected;
        }

        public function getHours()
        {
            return $this->hours;
        }

        public function getDays()
        {
            return $this->days;
        }

        public function getId_teacher()
        {
            return $this->id_teacher;
        }

        public function getEmail()
        {
            return $this->email;
        }

        public function getDrive()
        {
            return $this->drive;
        }

        public function getWww()
        {
            return $this->www;
        }

        public function getFiles()
        {
            return $this->files;
        }

        public function getStatus()
        {
            return $this->status;
        }

        public function getDate_ini()
        {
            return $this->date_ini;
        }

        public function getDate_end()
        {
            return $this->date_end;
        }

        public function getOtro1()
        {
            return $this->otro1;
        }

        public function getOtro2()
        {
            return $this->otro2;
        }

        public function getOtro3()
        {
            return $this->otro3;
        }

        public function getOtro4()
        {
            return $this->otro4;
        }

        public function setHours($hours)
        {
            $this->hours = $hours;
        }

        public function setDays($days)
        {
            $this->days = $days;
        }

        public function setId_teacher($id_teacher)
        {
            $this->id_teacher = $id_teacher;
        }

        public function setEmail($email)
        {
            $this->email = $email;
        }

        public function setDrive($drive)
        {
            $this->drive = $drive;
        }

        public function setWww($www)
        {
            $this->www = $www;
        }

        public function setFiles($files)
        {
            $this->files = $files;
        }


        public function setStatus($status)
        {
            $this->status = $status;
        }

        public function setDate_ini($date_ini)
        {
            $this->date_ini = $date_ini;
        }

        public function setDate_end($date_end)
        {
            $this->date_end = $date_end;
        }

        public function setOtro1($otro1)
        {
            $this->otro1 = $otro1;
        }

        public function setOtro2($otro2)
        {
            $this->otro2 = $otro2;
        }

        public function setOtro3($otro3)
        {
            $this->otro3 = $otro3;
        }

        public function setOtro4($otro4)
        {
            $this->otro4 = $otro4;
        }

        public function getCalification()
        {
            return $this->calification;
        }

        public function setCalification($calification)
        {
            $this->calification = $calification;
        }

        public function getHourIni()
        {
            return $this->hour_ini;
        }

        public function setHourIni($hour_ini)
        {
            $this->hour_ini = $hour_ini;
        }

        public function getHourEnd()
        {
            return $this->hour_end;
        }

        public function setHourEnd($hour_end)
        {
            $this->hour_end = $hour_end;
        }
        public function getIdMatter()
        {
            return $this->id_matter;
        }

        public function setIdMatter($id_matter)
        {
            $this->id_matter = $id_matter;
        }
    } // f. class Card
?>