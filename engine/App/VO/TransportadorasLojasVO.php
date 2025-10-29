<?php

class TransportadorasLojasVO extends AVO
{

    public $codtransportadoraloja;

    /**
     *
     */
    public $codgateway;

    /**
     * identificador
     */
    public $identifier;

    /**
     * Senha, palavra passe
     */
    public $secret;

    /**
     * Produção / Teste
     */
    public $ambiente;

    /**
     * % adicional ao preço do frete
     */
    public $percadicional;

    /**
     * valor fixo adicional ao preço do frete
     */
    public $valoradicional;

    /**
     * Nome API
     */
    public $api;
}
