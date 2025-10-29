<?php

class FornecedoresVO extends AVO
{

    public $codfornecedor;
    public $razao;
    public $fantasia;
    public $endereco;
    public $numero;
    public $complemento;
    public $cnpj;
    public $ie;
    public $cep;
    public $estadocivil;
    public $sexo;
    public $codgrupocolaborador;
    public $colaborador;
    public $funcionario;
    public $transportadora;
    public $fornecedor;
    public $email;
    public $fone;
    public $celular;
    public $fax;
    public $codpais;
    public $codestado;
    public $codcidade;
    public $codbairro;
    public $codregiao;
    public $comissao;
    public $datanascimento;
    public $naturalidade;
    public $nascionalidade;
    public $observacoes;

    public $codmarca;

    public $codtransportadora;

    /**
     * 1 = Direto
     * 2 = Indireto
     */

    public $tipo;

    /**
     * tipo, fisica ou juridica
     * 1 = Juridica
     * 2 = Fisica
     */
    public $tipopessoa;

    public $codgatewaymarketplace;

    public $idexterno;

    /**
     * Para uso da API
     */
    public $identificador;

    public $datacadastro;
    public $coragenda;

    public $codpagina;

    public $participarsplit;
    public $sincronizaprodmktplace;

}
