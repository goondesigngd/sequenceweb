<?php

/**
 * Data transfers que armazena os dados enviados do Agent (navegadaor)
 * Envia pra a classe PushSubscription
 */

class PushSubscriptionVO extends AVO {

	public $codpushsubscription;

	/* Cada navegaador tem seu proprio endpoint, na sequencia do endpoint vai a application Server Key que o fech do Service Worker envia*/
	public $endpoint;

	/*Key p256dh que vem junto com a subscricao do usuario*/
	public $publickey;

	/* o codigo do usuário servirá para notificaçoes de usuários internos */
	public $codusuario;

	/*Key auth que vem junto com a subscricao do usuario*/
	public $auth;

	public $datacadastro;
	public $horacadastro;

	public $dataatualizacao;
	public $horaatualizacao;

	/* utiliza opcao para selecionar somente os internos
	 * 1= Externo
	 * 2= Interno
	 * */
	public $relacao;

}
