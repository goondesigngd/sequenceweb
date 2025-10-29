<?php
class ProdutosFaturamentosVO extends AVO {

	public $codprodutofaturamento;
	public $codfaturamento;
	public $codproduto;
	public $codpedidovenda;
	public $referencia;
	public $codfornecedor;
	public $quantidade;
	public $valorunitario;
	public $valortotal;
	public $percdesconto;
	public $valordesconto;
	public $valortotalcomdesconto;
	public $valoroutro;
	public $codcfop;
	public $item;
	public $codncm;

	// codigo Procedimentos de entrada e saida de documentos fiscais
	public $codpes;
	public $coddeposito;
	public $valorfrete;
	public $valordespesa;
	public $valorseguro;

	public $valortotalfinal;
	public $descricaoauxiliar;
	public $descricaocomplementar;

	/* INFORMACOES PARA A NFE*/

	//Origem da mercadoria
	public $orig;

	//Tributação do ICMS
	public $cst;

	// Modalidade de determinação da BC do ICMS
	public $modbc;

	//Percentual da Redução de BC
	public $predbc;

	//Valor da BC do ICMS
	public $baseicms;

	//Alíquota do imposto
	public $percicms;

	//Valor do ICMS
	public $valoricms;

	//Modalidade de determinação da BC do ICMS ST
	public $modbcst;

	//Percentual da margem de valor Adicionado do ICMS ST
	public $pmvast;

	//Percentual da Redução de BC do ICMS ST
	public $predbcst;

	//Valor da BC do ICMS ST
	public $vbcst;

	//Alíquota do imposto do ICMS ST
	public $picmsst;

	//Valor do ICMS ST
	public $vicmsst;

	//	UF para qual é devido o ICMS ST
	public $ufst;

	//Percentual da BC operação própria
	public $pbcop;

	//Codigo de situacao tribultaria do IPI
	public $cstipi;

	//Codigo de enquadramento legal IPI
	public $cenq;

	// percentual IPI
	public $percipi;

	// valor ipi
	public $valoripi;

	// base de calculo ipi
	public $vbcipi;

	//Codigo de situacao tribultaria do PIS
	public $cstpis;

	//Codigo de situacao tribultaria do COFINS
	public $cstcofins;
}
