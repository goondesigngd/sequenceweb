<?php
class EmailsNewslettersVO extends AVO {

	public $codemailnewsletter;
	public $codemail;
	public $codnewsletter;
	/**
	 * Enviado ou apresentado erro
	 * 1 - nao enviado
	 * 3 - enviado
	 * 4 - erro
	 */
	public $status;
	public $descadastro;
	public $confirmacao;
	public $dataconfirmacao;
	public $horaconfirmacao;

	public $dataacessolink;
	public $horaacessolink;

	public $dataenvio;
	public $horaenvio;

	public $emails;
	public $mensagem;

}
