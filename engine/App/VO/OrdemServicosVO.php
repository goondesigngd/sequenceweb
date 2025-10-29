<?php

class OrdemServicosVO extends AVO {

	public $codordemservico;
	public $codcliente;
	public $codendereco;

	//public $origem;
	public $abertura;
	public $dataagenda;
	public $horaagenda;
	public $observacao;
	public $parecertecnico;

	public $aberturaInicial;
	public $aberturaFinal;

	public $dataagendaInicial;
	public $dataagendaFinal;

	// Téncico reponsavel
	public $codfornecedor;

	public $cliente;

	public $tagsordemservicos;

	public $previsaoentrega;
	public $referencia;
}
