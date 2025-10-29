<?php
class EventosVO extends AVO {

	public $codevento;
	public $codtabelagenerica;
	public $campochave;
	public $titulo;
	public $texto;
	public $datainicio;
	public $horainicio;
	public $datatermino;
	public $horatermino;
	public $datainiciocredenciamento;
	public $dataterminocredenciamento;
	public $emailnotificacao;
	public $enviaemail;
	public $redirect;
	public $aceitartermo;
	public $textotermo;
	public $youtube;

	//dados complementares
	public $marcarecaptcha;
	public $coderecaptcha;
	public $codpagina;
	public $camposemails;

	public $camposgenericosvalores;
	public $camposgenericosemailsnews;
	public $campogenericonome;

	//API pagamentos
	public $gateway;
	public $redirecionapospagamento;
	public $mailvendedor;

	public $tokenvendedor;
	public $campogenericoemailcomp;
	public $campogenericonomecomp;
	public $campogenericodoccomp;
	public $campogenericofonecomp;
	public $campogenericoendcomp;
	public $campogenericonumendcomp;
	public $campogenericocomplemcomp;
	public $campogenericocepcomp;
	public $campogenericobairrocomp;
	public $camposgenericoscidadecomp;

	public $campogenericoestadocomp;
	public $campogenericopaiscomp;

}
