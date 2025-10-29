<?php
class MovimentosCaixasVO extends AVO {

	public $codmovimentocaixa;
	public $codcaixa;
	public $codpedidovenda;
	public $codfinanceira;
	public $codcondicaofinanceira;
	public $datamovimento;
	public $horamovimento;
	public $tipomovimento;
	public $valormovimento;
	public $valorliquido;
	public $percretencao;
	public $historico;
	public $situacao; // 1= aberto , 2= quitado
	public $datapagamento;
}
