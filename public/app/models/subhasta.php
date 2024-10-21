<?php

class Subhasta
{
    private $dataHora;
    private $descripcio;
    private $ubicacio = 'Ubicació predeterminada'; // Suposem totes les subhastes es realitzen en el mateix lloc

    public function __construct($dataHora, $descripcio)
    {
        $this->dataHora = $dataHora;
        $this->descripcio = $descripcio;
    }

    // Getters
    public function getDataHora()
    {
        return $this->dataHora;
    }

    public function getDescripcio()
    {
        return $this->descripcio;
    }

    public function getUbicacio()
    {
        return $this->ubicacio;
    }
}
?>