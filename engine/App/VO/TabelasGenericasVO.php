<?php
class TabelasGenericasVO extends AVO {

	public $codtabelagenerica;

	/**
	 * Nome da tabela
	 */
	public $nome;

	public $descricao;

	/**
	 * Título da tabelas para ser usando em alguma interface
	 */
	public $titulo;

	/**
	 * Texto da tabelas para ser usando em alguma interface
	 */
	public $texto;


	/**
	 * 1 - Sequence, 2 - loja
	 */
	public $pertence;

}
