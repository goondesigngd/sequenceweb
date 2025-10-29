<?php

class Corpo
{

    private $formatacaoColunas;

    public function __construct($formatacaoColunas = array())
    {
        $this->formatacaoColunas = $formatacaoColunas;
    }

    public function getColunas($colunas)
    {
        $html = "<tr>";

        foreach ($colunas as $coluna) {
            $html .= "<th>" . $coluna->getTitulo() . "</th>";
        }

        $html .= "</tr>";

        return $html;
    }

    public function getDados($dados)
    {
        $html = "";

        foreach ($dados as $dado) {
            $html .= "<tr>";

            foreach ($dado as $celula) {
                $html .= $this->montarCelula($celula->getValor(), $this->formatacaoColunas[$celula->getId()]);
            }

            $html .= "</tr>";
        }

        return $html;
    }

    public function getTotais($totais)
    {
        $html = "<tr><th colspan='" . $this->calculaColspanTotais($totais) . "' style='text-align: right;'>Total:</th>";

        foreach ($totais as $total) {
            $html .= $this->montarCelula($total->getValor(), $this->formatacaoColunas[$total->getId()], true);
        }

        $html .= "</tr>";

        return $html;
    }

    private function montarCelula($valor, $formatacao = "T", $isTotal = false)
    {
        if ($isTotal) {
            $elemento = "th";
        } else {
            $elemento = "td";
        }

        switch ($formatacao) {
            case Coluna::$MONETARIO:
                return "<" . $elemento . " class='money'>" . number_format($valor, 2, ",", ".") . "</" . $elemento . ">";
            case Coluna::$NUMERICO:
                return "<" . $elemento . " class='number'>" . $valor . "</" . $elemento . ">";
            case Coluna::$DATA:
                if (is_null($valor)) {
                    return "<" . $elemento . " class='date'></" . $elemento . ">";
                } else {
                    $date = new DateTime($valor);
                    return "<" . $elemento . " class='date'>" . $date->format("d/m/Y") . "</" . $elemento . ">";
                }
            case Coluna::$DATAHORA:
                if (is_null($valor)) {
                    return "<" . $elemento . " class='date'></" . $elemento . ">";
                } else {
                    $date = new DateTime($valor);
                    return "<" . $elemento . " class='date'>" . $date->format("d/m/Y H:i:s") . "</" . $elemento . ">";
                }
            case Coluna::$IMAGEM:
                return "<" . $elemento . " class='image'><img src='" . $valor . "' class='img'></" . $elemento . ">";
            default:
                return "<" . $elemento . ">" . $valor . "</" . $elemento . ">";
        }
    }

    private function calculaColspanTotais($totais)
    {
        return (getCounter($this->formatacaoColunas) - getCounter($totais));
    }

}
