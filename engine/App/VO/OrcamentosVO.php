<?php
class OrcamentosVO {
	
	public $codorcamento;
	public $codportador;
	public $codprojeto;
	public $desconto1;
	public $desconto2;
	public $desconto3;
	public $percdesconto2;
	public $percdesconto1;
	public $percdesconto3;
	public $tipodesc1;
	public $tipodesc2;
	public $tipodesc3;
	public $descricao;
	public $parcela;
	public $totalbrutoambprod;
	public $totalcomdesconto;
	public $descontototal;
	public $valordescontototal;
	public $data;
	public $codfinanceira;
	public $codcondicaofinanceira;
	public $coeficiente;
	public $valornegcomcoeficiente;
	public $valorentrada;
	public $codcolaborador;
	public $percentualcondicao;
	public $fixaparcela;
	public $primeirovencimento;
	
	public $percentrepresentneg;
	public $tipotabela;
	public $percentretencaocondicao;
	public $valorretencaonegociacao;
	public $validadeorcamento;
	
	// campos pertinentes aos produtos;
	public $descontoprodutos1;
	public $descontoprodutos2;
	public $descontoprodutos3;
	public $percdescontoprodutos1;
	public $percdescontoprodutos2;
	public $percdescontoprodutos3;
	public $tipodescprodutos1;
	public $tipodescprodutos2;
	public $tipodescprodutos3;
	
	// campos de valores do or�amento
	public $totalbrutoambientes; // valor vindo da soma de todos os ambientes dos projetos;
	public $totalbrutoprodutos; // valor vindo da soma de todos os produtos dos projetos;
	public $valornegociadoambientes; // valor bruto dos ambientes menos o valor dos descontos;
	public $valornegociadoprodutos; // valor bruto dos produtos menos o valor dos descontos;
	public $valordescontototalambientes; // todo o desconto em valor ($) do que foi aplicado em cascata;
	public $valordescontototalprodutos; // todo o desconto em valor ($) do que foi aplicado em cascata;
	

	public $percdescontototalambientes; // Guardar� o % bruto menos os descontos dos ambientes;
	public $percdescontototalprodutos; // Guardar� o % bruto menos os descontos dos produtos;
	

	public $inativar;
}
