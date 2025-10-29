<?php

class ItensFavoritosVO extends AVO {

	public $coditenfavorito;
	/**
	 * Pode ser um session ou um cookie
	 * um código que seja recuperável pelo
	 * usuario ao acessar o site (e-commerce)
	 */
	public $identifiernumber;
	public $codproduto;
	public $quantidade;
	public $descricao;
	public $referencia;
	public $datainclusao;
	public $horainclusao;
	public $ip;

}
