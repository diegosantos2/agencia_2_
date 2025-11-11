<?php



class Destino
{
    private $destID;
    private $destNombre;
    private $regID;
    private $destPrecio;
    private $destAsientos;
    private $destDisponibles;
    private $destActivo;

    /**
     * metodo para listar destinos
     * @return array $destinos
     */
    public function listarDestinos()
    {
        $link = coneccion:: conectar();
        // $sql = "SELECT destID, destNombre, regID, destPrecio, destAsientos, destDisponibles, destActivo
        // FROM agencia.destinos";
        $sql = "SELECT d.destID, d.destNombre, r.regNombre as regNombre, d.regID, d.destPrecio, 
            d.destAsientos, d.destDisponibles, d.destActivo 
            FROM agencia.destinos as d
            inner join regiones as r on r.regID = d.regID";

        // Preparacion
        $stmt= $link->prepare($sql);

        // Esto gestiona la capa de datos. (mantiene la seguridad)
        $stmt->execute(); // ejecuta la consulta y lo almacena en el objeto.

        $destinos= $stmt-> fetchAll(); // (fetch = 'traer a')
        return $destinos;
    }

    public function getDestID()
    {
        return $this->destID;
    }

    /**
     * @param mixed $destID
     */
    public function setDestID($destID)
    {
        $this->destID = $destID;
    }

    /**
     * @return mixed
     */
    public function getDestNombre()
    {
        return $this->destNombre;
    }

    /**
     * @param mixed $destNombre
     */
    public function setDestNombre($destNombre)
    {
        $this->destNombre = $destNombre;
    }

    /**
     * @return mixed
     */
    public function getRegID()
    {
        return $this->regID;
    }

    /**
     * @param mixed $regID
     */
    public function setRegID($regID)
    {
        $this->regID = $regID;
    }

    /**
     * @return mixed
     */
    public function getDestPrecio()
    {
        return $this->destPrecio;
    }

    /**
     * @param mixed $destPrecio
     */
    public function setDestPrecio($destPrecio)
    {
        $this->destPrecio = $destPrecio;
    }

    /**
     * @return mixed
     */
    public function getDestAsientos()
    {
        return $this->destAsientos;
    }

    /**
     * @param mixed $destAsientos
     */
    public function setDestAsientos($destAsientos)
    {
        $this->destAsientos = $destAsientos;
    }

    /**
     * @return mixed
     */
    public function getDestDisponibles()
    {
        return $this->destDisponibles;
    }

    /**
     * @param mixed $destDisponibles
     */
    public function setDestDisponibles($destDisponibles)
    {
        $this->destDisponibles = $destDisponibles;
    }

    /**
     * @return mixed
     */
    public function getDestActivo()
    {
        return $this->destActivo;
    }

    /**
     * @param mixed $destActivo
     */
    public function setDestActivo($destActivo)
    {
        $this->destActivo = $destActivo;
    }




}