<?php

abstract class AVO
{

    use VOTools;

    public $id;

    // 3243534,9090,99,88767
    public $ids;
    
    public $codusuario;

    /**
     * Filiais
     */
    public $codloja;

    /**
     * @var  propriedade usada para filtrar o retorno
     * dos registros inativos do banco
     */
    public $inativar;

    /**
     * @var Propriedde que trasnporta o hash das tabelas que tem exposiçao externa
     */
    public $hash;

    /**
     * @var boolean para o banco
     */
    public $reciclar;

    /**
     * @var string $seek para promover buscas avançadas
     */
    public $seek;

    public $datacriacao;
    public $horacriacao;

    public $dataalteracao;
    public $horaalteracao;

}
