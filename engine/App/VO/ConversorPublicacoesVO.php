<?php
class ConversorPublicacoesVO extends AVO {

	public $codpagina;

	// usado para o conversor de publicaccoes para newsletters
	public $publications;

	/**
	 * 1 = Newsletter
	 * 2 = Notificacoes
	 * 3 = Aglutina publicações e produtos para newsletters
	 */
	public $tipoconversao;

}
