<?php

namespace Marketplaces\models;

use Marketplaces\collections\AtributoCollection;
use Marketplaces\collections\ImagemCollection;
use Marketplaces\models\Categoria;

class Produto
{

    private $id;
    private $sku;
    private $nome;
    private $descricao;
    private $ean;
    private $altura;
    private $largura;
    private $comprimento;
    private $estoque;
    private $preco;
    private $categoria;
    private $categoriaproduto;
    private $marca;
    private $grupos;
    private $atributos;
    private $videoid;
    private $imagens;
    private $modelo;
    private $url;
    private $peso;
    private $informacao;
    private $fornecedor;
    private $status;
    private $codfabricante;

    public function __construct($id, $sku, $nome, $descricao = null, $ean = null, $altura = null, $largura = null, $comprimento = null, $estoque = null, $preco = null, Categoria $categoria = null, $marca = null, AtributoCollection $atributos = null, ImagemCollection $imagens = null, $videoid = null, $modelo = null, $peso = null, $url = null)
    {
        $this->id = $id;
        $this->sku = $sku;
        $this->nome = $nome;
        $this->descricao = $descricao;
        $this->ean = $ean;
        $this->altura = $altura;
        $this->largura = $largura;
        $this->comprimento = $comprimento;
        $this->estoque = $estoque;
        $this->preco = $preco;
        $this->categoria = $categoria;
        $this->marca = $marca;
        $this->atributos = $atributos;
        $this->imagens = $imagens;
        $this->videoid = $videoid;
        $this->modelo = $modelo;
        $this->peso = $peso;
        $this->url = $url;
    }

    public function getId()
    {
        return $this->id;
    }

    public function getNome()
    {
        return $this->nome;
    }

    public function getDescricao()
    {
        return $this->descricao;
    }

    public function getEan()
    {
        return $this->ean;
    }

    public function getAltura()
    {
        return $this->altura;
    }

    public function getLargura()
    {
        return $this->largura;
    }

    public function getComprimento()
    {
        return $this->comprimento;
    }

    public function getEstoque()
    {
        return $this->estoque;
    }

    public function getPreco()
    {
        return $this->preco;
    }

    public function getCategoria()
    {
        return $this->categoria;
    }

    public function getMarca()
    {
        return $this->marca;
    }

    public function getAtributos()
    {
        return $this->atributos;
    }

    public function getImagens()
    {
        return $this->imagens;
    }

    public function getVideoId()
    {
        return $this->videoid;
    }

    public function getModelo()
    {
        return $this->modelo;
    }

    public function getPeso()
    {
        return $this->peso;
    }

    public function getSku()
    {
        return $this->sku;
    }

    public function getUrl()
    {
        return $this->url;
    }

    public function getInformacao()
    {
        return $this->informacao;
    }

    public function setInformacao($informacao)
    {
        $this->informacao = $informacao;
    }

    public function setUrl($url)
    {
        $this->url = $url;
    }

    public function setSku($sku)
    {
        $this->sku = $sku;
    }

    public function setPeso($peso)
    {
        $this->peso = $peso;
    }

    public function setModelo($modelo)
    {
        $this->modelo = $modelo;
    }

    public function setVideoId($videoid)
    {
        $this->videoid = $videoid;
    }

    public function setId($id)
    {
        $this->id = $id;
    }

    public function setNome($nome)
    {
        $this->nome = $nome;
    }

    public function setDescricao($descricao)
    {
        $this->descricao = $descricao;
    }

    public function setEan($ean)
    {
        $this->ean = $ean;
    }

    public function setAltura($altura)
    {
        $this->altura = $altura;
    }

    public function setLargura($largura)
    {
        $this->largura = $largura;
    }

    public function setComprimento($comprimento)
    {
        $this->comprimento = $comprimento;
    }

    public function setEstoque($estoque)
    {
        $this->estoque = $estoque;
    }

    public function setPreco($preco)
    {
        $this->preco = $preco;
    }

    public function setCategoria(Categoria $categoria)
    {
        $this->categoria = $categoria;
    }

    public function setMarca($marca)
    {
        $this->marca = $marca;
    }

    public function setAtributos(AtributoCollection $atributos)
    {
        $this->atributos = $atributos;
    }

    public function setImagens(ImagemCollection $imagens)
    {
        $this->imagens = $imagens;
    }

    public function getFornecedor()
    {
        return $this->fornecedor;
    }

    public function setFornecedor($fornecedor)
    {
        $this->fornecedor = $fornecedor;
    }

    public function getGrupos()
    {
        return $this->grupos;
    }

    public function setGrupos($grupos)
    {
        $this->grupos = $grupos;
    }

    public function getCategoriaProduto()
    {
        return $this->categoriaproduto;
    }

    public function setCategoriaProduto($categoriaproduto)
    {
        $this->categoriaproduto = $categoriaproduto;
    }

    public function getStatus()
    {
        return $this->status;
    }

    public function setStatus($status)
    {
        $this->status = $status;
    }

    public function getCodFabricante()
    {
        return $this->codfabricante;
    }

    public function setCodFabricante($codfabricante)
    {
        $this->codfabricante = $codfabricante;
    }

}
