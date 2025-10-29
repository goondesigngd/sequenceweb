<?php

class EnderecosVO extends AVO
{

    public $codendereco;
    public $codcadastro;
    public $tipoimovel;
    public $codedificio;
    public $descricaoimovel;
    public $endereco;
    public $numero;
    public $complemento;
    public $cep;
    public $codpais;
    public $codestado;
    public $codcidade;
    public $codbairro;
    public $codregiao;
    public $horarioentregainicio;
    public $horarioentregatermino;
    public $horariomontageminicio;
    public $horariomontagemtermino;
    public $elevadoraltura;
    public $elevadorlargura;
    public $elevadorprofundidade;
    public $escadaaltura;
    public $escadalargura;
    public $latitude;
    public $longitude;

    /**
     * Cidade para lojas virtuais
     */
    public $adicional1;

    /**
     * Bairros para lojas virtuais
     */
    public $adicional2;

    /**
     * Endereço Principal do Cadastro
     */
    public $principal;

    public $tipoendereco;

}
