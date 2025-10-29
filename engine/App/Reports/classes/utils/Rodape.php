<?php

class Rodape {

    public function __construct() {

    }

    public function get() {
        return "<div class='container-rodape'>
        <div class='data-rodape'>
            <p>{DATE d/m/Y H:i:s}</p>
        </div>
        <div class='pagina-rodape'>
            <p>Página {PAGENO} de {nbpg}</p>
        </div>
        <div class='sistema-rodape'>
            <p>" . Helpers::getSystemName() . "</p>
        </div>
    </div>";
    }

}