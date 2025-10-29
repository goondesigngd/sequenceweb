<?php

class GeradorDeRelatorio
{

    private $dados;
    private $colunas;
    private $totais;
    private $titulo;
    private $periodo;
    private $filtros;
    private $descricao;
    private $palavrasChave;
    private $gerador;
    private $corpoUtils;
    private $cabecalhoUtils;
    private $rodapeUtils;
    private $orientacao;

    public function __construct($titulo, $dados, $colunas, $totais = [], $periodo = "Todo o período", $filtros = "Todos", $descricao = null, $palavrasChave = "", $orientacao = "P", $codloja = null)
    {

        if (is_null($descricao)) {
            $descricao = $titulo;
        }

        $this->titulo = $titulo;
        $this->dados = $dados;
        $this->colunas = $colunas;
        $this->totais = $totais;
        $this->periodo = $periodo;
        $this->filtros = $filtros;
        $this->descricao = $descricao;
        $this->palavrasChave = $palavrasChave;
        $this->orientacao = $orientacao;

        $this->gerador = new GeradorDePdf($this->titulo, $this->descricao, $this->palavrasChave, true);
        $this->corpoUtils = new Corpo($this->colunas->getArrayColunasComFormatacao());
        $this->cabecalhoUtils = new Cabecalho($codloja);
        $this->rodapeUtils = new Rodape();
    }

    public function gerar()
    {
        $this->gerador->escreverPagina($this->montarCorpo(), "", $this->montarRodape(), $this->getConfiguracaoPagina());
        $this->gerador->renderizar();
    }

    public function salvar($name = null)
    {
        $this->gerador->escreverPagina($this->montarCorpo(), "", $this->montarRodape(), $this->getConfiguracaoPagina());
        return $this->gerador->salvar($name);
    }

    private function montarCabecalho()
    {
        return $this->cabecalhoUtils->get();
    }

    private function montarRodape()
    {
        return $this->rodapeUtils->get();
    }

    private function montarCorpo()
    {
        return "
        <html>
            <head>
                <title>" . $this->titulo . "</title>
                <link rel='stylesheet' href='" . __DIR__ . "/../../includes/estilos.css'>
            </head>
            <body>
                " . $this->montarCabecalho() . "
                <h1>" . $this->titulo . "</h1>
                <p>" . $this->descricao . "</p>
                <table style='width:100%'>" . $this->montarColunas() . $this->montarDados() . $this->montarTotais() . "</table>
            </body>
        </html>
        ";
    }

    private function montarColunas()
    {
        return $this->corpoUtils->getColunas($this->colunas->getLista());
    }

    private function montarDados()
    {
        return $this->corpoUtils->getDados($this->dados);
    }

    private function montarTotais()
    {
        if (is_null($this->totais) || empty($this->totais)) {
            return "";
        } else {
            return $this->corpoUtils->getTotais($this->totais);
        }
    }

    private function getConfiguracaoPagina()
    {
        $configuracao = new ConfiguracaoPagina();
        $configuracao->setOrientacao($this->orientacao);
        $configuracao->setMargemSuperior(10);
        $configuracao->setMargemEsquerda(10);
        $configuracao->setMargemDireita(10);
        $configuracao->setMargemInferior(0);
        return $configuracao;
    }

}
