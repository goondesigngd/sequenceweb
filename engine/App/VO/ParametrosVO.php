<?php
class ParametrosVO extends AVO
{

    public $codparametro;
    public $parametro;

    /**
     *  tipo 1 = parametro, 2 = filtro, 3 = selecao
     */
    public $tipo;
    public $valor;
    public $descricao;
    
    // Campo de texto livre utilizado para agrupar os parâmetros
    public $chave;
}
