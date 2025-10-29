<?php

class CategoriasMarketPlacesVO extends AVO
{

    public $codcategoriamarketplace;
    public $codgatewaymarketplace;

    /**
     * ID da categoria vinda da API
     */
    public $id;
    public $descricao;

    /**
     * ID superior para auto relacionamento entre as categorias de algumas API
     * Mercado livre, por exemplo, utiliza vários níveis de categorias
     */
    public $idsuperior;

}
