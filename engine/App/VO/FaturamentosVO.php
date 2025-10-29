<?php
class FaturamentosVO extends AVO {

    public $codfaturamento;
    public $numeronf;
    public $codcontrato;
    public $codprojeto;
    public $codpedido;
    // 1 = Entrada | 2 = Saída
    public $tiponota;
    public $codcfop;
    public $naturezaoperacao;
    public $dataemissao;
    public $datasaida;
    public $horasaida;
    public $codloja;
    public $codcliente;
    public $codendereco;
    public $valorbasecalculoicms;
    public $valorbasecalculoipi;
    public $valoricms;
    public $valorbasecalculoicmssub;
    public $valoricmssub;
    public $valortotalipi;
    public $valordesconto;
    public $valortotalproduto;
    public $valorfrete;
    public $valorseguro;
    public $valordespesa;
    public $valortotalnota;
    public $codtransportadora;
    public $codestadotransportadora;
    public $enderecotransportadora;
    public $codcidadetransportadora;
    public $cnpjtransportadora;
    public $ietransportadora;
    public $placatransporte;
    public $codestadotransporte;
    public $tipofrete;
    public $volumemercadoria;
    public $pesobrutomercadoria;
    public $pesoliquidomercadoria;
    public $numeromercadoria;
    public $especiemercadoria;
    public $marcamercadoria;
    public $dadosadicionais;
    public $informfisco;
    public $cancelado;
    public $chaveacessonfe;
    public $protocolonfe;

    /**
     *
     */
    public $ambientenfe;
    public $codigoretornonfe;
    public $digitoverificadornfe;
    public $dataenvionfe;
    public $serie;
    public $modelo;
    public $linkxml;
    public $emailenvio;

    public $codfinanceira;
    public $codcondicaofinanceira;
    public $codportador;
    public $parcela;
    public $valorentrada;
    public $codcolaborador;
    public $fixaparcela;
    public $primeirovencimento;
    public $avista;

    public $codserienota;

    //         propriedades para filtros
    public $emissaoinicial;
    public $emissaofinal;
    public $datasaidainicial;
    public $datasaidafinal;

    /**
     * Finalidade de emissao
     * 1=NF-e normal; 2=NF-e complementar; 3=NF-e de ajuste; 4=Devolução/Retorno.
     */
    public $finalidadeemissao;

    public $idexterno;
    public $referencia;
    public $xmlnota; // XML da nota mediante integração
    public $situacao;

}
