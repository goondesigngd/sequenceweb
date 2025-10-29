<?php

class CidadesVO extends AVO
{
    public $codcidade;
    public $descricao;

    /**
     * Código do IBGE para notas fiscal eletronicas e outros recursos.
     */
    public $ibge;

    /**
     * Ex: Rio Grande do Sul - RS
     */
    public $siglaestado;

    /**
     * Codigo do município para emissão de notas de serviços
     * https://www.tomweb.receita.fazenda.gov.br/TomWeb/SubMenuMunicipios.jsf
     */
    public $codigomunicipio;

    public $valoradicional;
    public $valorinstalacao;

}
