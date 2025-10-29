<?php

class CadastrosVO extends AVO
{

    public $codcadastro;
    public $codrelacaocadastro;
    public $tipopessoa;
    public $tipocadastro;
    public $nome;
    public $fantasia;
    public $estadocivil;
    public $sexo;
    public $codindicacao;
    public $codprofissao;
    public $codcargo;
    public $codgrupo;
    public $codlojacadastro;
    public $codrelacao;
    public $perfil;
    public $datanascimento;
    public $periodotrabalho;
    public $nascionalidade;
    public $naturalidade;
    public $rendaextra;
    public $rendafixa;
    public $refcomercial;
    public $refpessoal;
    public $observacoes;
    public $datacadastro;
    public $usuario; // para acessos externos - integracoes
    public $senha; // // para acessos externos - integracoes

    public $codtransportadora;

    public $confirmacao;
    public $visivelsite;

    /**
     * Verificar a origem do cadastro de um novo usuário
     * 1 verifica se a informação vem do SEQUENCE
     * 2 Verifica se a informação vem da API
     * @var $origem numeric
     **/
    public $origem;

    //Inicial
    public $datanascimentoinicial;

    //Final
    public $datanascimentofinal;

    public $codplano;

    public $codfornecedor;
    public $codvendedor;

    // Cadastros simplificados
    public $endereco;
    public $formacontato;
    public $documentos;
    public $relacionados;

    // Dados do Atleta
    public $dadoatleta;
    public $acceptnews;

    public $estrangeiro;
    public $creditofinanceiro;

    public $shortid;

    // Motivo da Inativaçao
    public $motivoinativacao;

    public $margemdesconto;

    public $tagscadastros;
}
