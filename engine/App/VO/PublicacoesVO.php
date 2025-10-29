<?php
class PublicacoesVO extends AVO
{

    public $codpublicacao;
    public $codpagina;
    public $codcategoriapublicacao;
    public $datapublicacao;
    public $dataretirada;
    public $horaretirada;
    public $titulo;
    public $subtitulo;
    public $texto;
    public $link;
    public $titulolink;
    public $palavraschave;

    // propriedades para filtros
    public $publicacaoinicial;
    public $publicacaofinal;

    // propriedades para filtros
    public $retiradainicial;
    public $retiradafinal;

    // usado para o conversor de publicaccoes para newsletters
    public $publications;

    public $embedyoutube;
    public $defineyoutubecapa;

    // somente para uso da API em filtros
    public $periodo;

    public $finalidade;

    // somente publicacoes que contem imagens
    public $justimg;

    // somente publicacoes que contem files
    public $justfile;

    public $codevento;

    // busca em varios campos da publicacao - busca avancada
    //public $seek;

    // ex, latitude
    public $complemento1;

    // ex, longitude
    public $complemento2;

    // Variável para buscar latitude e longtude dos cadastros
    public $latlong;

    /**
     * Textos, iframes, embeds, etc..
     */
    public $complemento3;

    /**
     * pt, en, es
     */
    public $siglaidioma;
    public $codigoidioma;

    public $slug;
    public $codcadastro;

    //public $finpublicacao;

    // busca várias publicacoes de um ou mais módulo
    public $modulos = array();

    public function addModulo($field)
    {
        $this->modulos[] = $field;
    }

    // busca várias publicacoes de uma ou mais tags
    public $tags = array();

    public function addTags($field)
    {
        $this->tags[] = $field;
    }

}
