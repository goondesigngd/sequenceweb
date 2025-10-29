<?php

class ProdutosVO extends AVO
{

    public $codproduto;
    public $codfornecedor;
    public $referencia;
    public $descricao;
    public $custo;
    public $margem;
    public $venda;
    public $regime;
    public $ipi;
    public $icms;
    public $codncm;
    public $ean;
    public $origem;
    public $cst;

    /**
     *    {codigo:1, descricao:"1 - UN"},
     *    {codigo:2, descricao:"2 - MTS"},
     *    {codigo:3, descricao:"3 - Kg"},
     *    {codigo:4, descricao:"4 - Lt"}
     */
    public $un;

    /**
     * 1 = SERIADO (Produto Padrão)
     * 2 = ITEN (produtos orindos de software de layout)
     * 3 = Agregados (Que podem ser filhos de outro produtos)
     * 4 = Composto que permite cadastro de especificações como Cores e Tamanhos,  Tecidos
     * 5 = EPI
     */

    public $tipo;
    public $estqminimo;
    public $codgrupo1;
    public $codgrupo2;
    public $codgrupo3;
    public $codgrupo4;
    public $reffabricante;
    public $observacao;
    public $permitestqneg;
    public $controlaestq;
    public $fichatecnica;
    public $codpagina;
    public $link;
    public $importado;
    public $produtoimg;
    public $codigobarra;
    public $visivelsite;
    public $kit;
    public $destaqueinicial;
    public $destaquefinal;

    public $acessos;

    public $altura;
    public $largura;
    public $comprimento;
    public $diametro;
    public $peso;

    public $perccomissao;
    public $valorcomissao;

    public $modbc;

    // keep the last inactive status of produtc when it comes from json services
    public $keep_last_inative;
    // busca em varios campos do produto - busca avancada
    //public $seek;

    /**
     * Informa o preco anterior do produto
     */
    public $precoanterior;

    /**
     * Lista somente produtos com preço > zero
     */
    public $compreco;

    /**
     * Lista somente produtos com preço == zero
     */
    public $sempreco;

    /**
     * Valor declarado para seguro de frete
     * acima de 50 reais declarados os correios
     * restitui o valor em caso de estravio
     */
    public $valordeclarado;

    /**
     * código do youtube, ou vímeo ou maps se necessário
     */
    public $embeddedcode;

    public $variacaoprecode;
    public $variacaoprecoate;

    public $textocomplementar;

    // filtro para eliminar do select os produtos destaques
    public $ocultadestaques;

    /**
     * Formato da encomenda da transportadora
     * 1 = Caixa / Pacote
     * 2 = Rolo / Prisma
     * 3 = Envelope
     */
    public $formatoencomenda;

    /**
     * Categoria de produtos
     */
    public $codcategoriaproduto;

    /**
     * Marca do produto/serviço, etc..
     */
    public $codmarca;

    /**
     * Marca se frete é grátis
     */
    public $fretegratis;

    /**
     * Info produtos (true/false)
     */
    public $infoproduto;

    /**
     * Quantidade Minima do produto no pedido
     */
    public $qtdminped;

    /**
     * Quantidade Minima do produto no pedido
     */
    public $qtdmaxped;

    /**
     * Quantidade máxima de parcelas
     */
    public $maxparcelas;

    /**
     * Stock Keeping Unit
     */
    public $sku;

    /**
     * Promove auto-relacionamento entre os produtos filhos
     */
    public $codsuperior;

    /**
     * Estrelas que compoe a avaliação do produto, com base nas avaliações
     */
    public $pontuacao;

    public $slug;

    public $aliqissqn;

    public $ca;
    public $periodicidadetroca;
    public $validadeca;

    public $codservicomunicipio;

    public $validadecainicial;
    public $validadecafinal;

    public $idexterno;
    
    public $saldoestoque;
    public $saldoestoquevirtual;

	// Dados do Painel de Energia
	public $dadopainelenergia;

    public $headerinfprodproj;

    public $tagsprodutos;
}
