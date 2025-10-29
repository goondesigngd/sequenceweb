<?php
class CaixasVO extends AVO{
	
	public $codcaixa;
	public $dataabertura;
	public $horaabertura;
	public $datafechamento;
	public $horafechamento;
	public $situacao; //1 aberto - 2 fechado
	/* Campos para Relatório de Fluxo de Caixa Horizontal */
	public $mesinicial;
	public $anoinicial;

	public $emissaoinicial;
	public $emissaofinal;


}