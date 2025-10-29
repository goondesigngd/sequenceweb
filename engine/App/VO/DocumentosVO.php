<?php

class DocumentosVO extends AVO {

	public $coddocumento;
	public $codcadastro;

	/** Type of documents accepteds
	 *
	 * 1 = CPF (Cadastro de Pessoa Física) (Physical Person's Registers)
	 * 2 = CNPJ (Cadastro Nascional de Pessoa Jurídica) ()
	 * 3 = RG (Registro Geral)
	 * 4 = IE (Inscrição Estadual)
	 * 5 = CNH (Carteira Nascional de Habilitação)
	 * 6 = Titulo Eleitor
	 * 7 = Passport
	 * 8 = IM (Inscrição Municipal)
	 */
	public $tipodocumento;
	public $numerodocumento;
	public $orgaoemissor;
	public $dataemissao;
	public $datavalidade;

}
