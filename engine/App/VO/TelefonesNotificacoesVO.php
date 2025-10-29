<?php


/**
 * Telefones Notificações
 */

class TelefonesNotificacoesVO extends AVO {

	public $codtelefonenotificacao;
	public $codtelefone;
	public $codnotificacao;
	
	/**
	 * ID do fornecedor, podendo ser um protocolo de posterior consulta
	 */
	public $providerid;
	/**
	 * Enviado ou apresentado erro
	 * 
	 */
	public $status;
	//public $confirmacao;
	public $dataconfirmacao;
	public $horaconfirmacao;

	public $dataenvio;

	public $horaenvio;

	/**
	 * Array de telefones
	 */
	public $telefones;
	public $mensagem;

}
