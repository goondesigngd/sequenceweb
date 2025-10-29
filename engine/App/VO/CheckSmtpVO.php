<?php

class CheckSmtpVO extends AVO {

	public $host;
	public $authentication;
	public $username;
	public $password;
	public $secure;
	public $port;
	public $emailremetente;
	public $emaildestinatario;

	/**
	 * mail, smtp, sendmail, qmail
	 */
	public $mecanismoemail;

}
