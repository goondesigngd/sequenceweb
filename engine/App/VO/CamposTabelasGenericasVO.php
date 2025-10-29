<?php
class CamposTabelasGenericasVO extends AVO
{

    public $codcampotabelagenerica;
    public $codtabelagenerica;

    /**
     * 1=texto default
     * 2=CPF
     * 3=CNPJ
     * 4=Email
     * 5=Data
     * 6=Estados brasileiros
     * 7=Arquivos (UPLOAD)
     * 8=Telefone
     * 9=Valor (Real)
     * 10=Valor (Dollar)
     * 11=Hora (99:99:99)
     */
    public $formatacao;

    /**
     * Os tipos do banco;
     * 1 = Inteiros
     * 2 = Numéricos
     * 3 = Textos
     * 4 = Caracters
     * 5 = Data
     * 6 = Booleans
     * 7 = Hora
     */
    public $tipo;

    /**
     * Nome do campos no banco de dados
     */
    public $nome;
    /**
     * Titulo do campo para apresentacao na interface do sistema
     */
    public $titulo;
    public $descricao;

    /**
     * valores separados por virgula para ser utilizado nos selectes do sistema
     */
    public $opcoes;

    /**
     * 1 - Sequence, 2 - loja
     */
    public $pertence;
    public $ocultar;
    public $obrigatorio;

    /**
     * Possibilita a edição do campo
     */
    public $editavel;
    public $ordem;

    public $referenciaapi;

    /**
     * Valor padrão para um registro na tabela
     */
    public $valorpadrao;

    public $codtabelarelacional;

    public $codcamporelacional;

    public $codgrupocampotabelagenerica;

}
