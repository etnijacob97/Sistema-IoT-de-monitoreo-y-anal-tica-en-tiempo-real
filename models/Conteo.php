<?php

namespace Model;

class Conteo extends ActiveRecord {
    protected static $tabla = 'conteos';
    protected static $columnasDB = ['id','entradas','salidas','creado_en'];

    public $id;
    public $entradas;
    public $salidas;
    public $creado_en;

       public function __construct($args = [])
    {
        $this->id = $args['id'] ?? null;
        $this->entradas = $args['entradas'] ?? null;
        $this->salidas = $args['salidas'] ?? null;
        $this->creado_en = $args['creado_en'] ?? null;
    }
}