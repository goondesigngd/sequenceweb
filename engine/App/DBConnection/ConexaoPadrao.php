<?php

//date_default_timezone_set("America/Sao_Paulo");

class ConexaoPadrao
{

    private static $bancoUso;
    private static $loginRoleUso;
    private static $servidorUso;
    private static $codigoLojaUso;
    private static $rsConect;
    private static $errosMess = array();
    public static $instance;
    private static $dtClienteFoca;

    private static $schema;
    // tratamento de banco com schemas

    public static $servidor;

    //funcao estatica se que encarrega da conexÃ£o do banco do foca
    // precisa do codigo da loja principal para filtra o cliente no banco do foca.
    public static function getConexaoFoca($lg)
    {

        $conexaoFocaVO = new ConexaoFocaVO();
        $conexaoFocaVO->clientes_id = (int) $lg;
        // chama foca aqui

        $obDadosFoca = ConexaoFoca::getConnection()->getCustomer($conexaoFocaVO);

        if (!$obDadosFoca) {
            throw new SequenceException("Código não localizado.");
        }

        if ($obDadosFoca->ativo != true) {
            throw new SequenceException("Conta Inativa.");
        }

        if (empty($obDadosFoca->servidor)) {
            throw new SequenceException("Base de dados não localizada.");
        }

        if (empty($obDadosFoca->usuariobancodados)) {
            throw new SequenceException("Usuário da base não localizado.");
        }

        if (empty($obDadosFoca->nomebancodados)) {
            throw new SequenceException("Nome da base não localizado.");
        }

        if (empty($obDadosFoca->portaservidor)) {
            throw new SequenceException("Porta da base não localizada.");
        }

        if (strtolower(trim(DOMAIN)) != strtolower(trim($obDadosFoca->dominio))) {
            throw new SequenceException("Acesso incompatível com o domínio.");
        }

        // carrega objeto com informacoes do foca.
        // para ser usado no carregamento das tabelas
        $dtClienteFoca = new stdClass();
        $dtClienteFoca->razao = $obDadosFoca->razao_social;
        $dtClienteFoca->fantasia = $obDadosFoca->nome_fantasia;
        $dtClienteFoca->endereco = $obDadosFoca->endereco;
        $dtClienteFoca->complemento = $obDadosFoca->complemento;
        $dtClienteFoca->cnpj = $obDadosFoca->cpf_cnpj;
        $dtClienteFoca->ie = $obDadosFoca->rg_ie;
        $dtClienteFoca->cep = $obDadosFoca->cep;
        $dtClienteFoca->fone = $obDadosFoca->telefone;
        $dtClienteFoca->codlojafoca = $obDadosFoca->clientes_id;
        //ConexaoPadrao::$dtClienteFoca = $dtClienteFoca;
        $dtClienteFoca->codlojamain = $obDadosFoca->clientes_id;
        $dtClienteFoca->servidor = $obDadosFoca->servidor;
        $dtClienteFoca->usuario = $obDadosFoca->usuariobancodados;
        $dtClienteFoca->senha = $obDadosFoca->senhabancodados;
        $dtClienteFoca->banco = $obDadosFoca->nomebancodados;
        $dtClienteFoca->porta = $obDadosFoca->portaservidor;
        $dtClienteFoca->schema = $obDadosFoca->schema;
        @$dtClienteFoca->modalidadeconfiguracao = $obDadosFoca->modalidadeconfiguracao;

        // dados levantados para ser usados no carregador de tabelas.
        ConexaoPadrao::$dtClienteFoca = $dtClienteFoca;
        ConexaoPadrao::$loginRoleUso = $dtClienteFoca->usuario;
        ConexaoPadrao::$servidorUso = $dtClienteFoca->servidor;
        ConexaoPadrao::$bancoUso = $dtClienteFoca->banco;
        ConexaoPadrao::$codigoLojaUso = $dtClienteFoca->codlojamain;
        ConexaoPadrao::$schema = $dtClienteFoca->schema;

        return $dtClienteFoca;

    }

    // entrada para a classe de conexao
    public static function getConexao($servidorVO = null)
    {

        // singletong
        if (ConexaoPadrao::$instance != null) {
            return ConexaoPadrao::$instance;
        }
        //echo "as";

        if ($servidorVO == null) {
            $obGeraSession = new GeraTxtSession();
            $servidorVO = $obGeraSession->getSessionServidor();
        }

        $servidorBanco = utf8_decode($servidorVO->servidor);
        $usuarioBanco = $servidorVO->usuario;
        $senhaBanco = $servidorVO->senha;
        $nomebanco = $servidorVO->banco;
        $portaBanco = $servidorVO->porta;
        $codigoLojaBanco = $servidorVO->codlojamain;

        ConexaoPadrao::$loginRoleUso = $usuarioBanco;
        ConexaoPadrao::$servidorUso = $servidorBanco;
        ConexaoPadrao::$bancoUso = $nomebanco;
        ConexaoPadrao::$codigoLojaUso = $codigoLojaBanco;
        ConexaoPadrao::$schema = $servidorVO->schema;
        ConexaoPadrao::$servidor = $servidorVO;

        if (!ConexaoPadrao::$instance = @pg_connect("host	='$servidorBanco'
							dbname	='$nomebanco'
							port	='$portaBanco'
							user	='$usuarioBanco'
							password='$senhaBanco'")) {

            $sequenceException = new SequenceException('Nao foi possivel se conectar ao banco do servidor: ' . $servidorBanco . ', verifique o cadastro do cliente no Foca.');
            $sequenceException->setErros(__CLASS__, __FUNCTION__);
            throw $sequenceException;

        }

        return ConexaoPadrao::$instance;
    }

    public static function dropInstance()
    {

        if (ConexaoPadrao::$instance != null) {
            @pg_close(ConexaoPadrao::$instance);
        }

        ConexaoPadrao::$instance = null;
    }

    public static function getLoginRoleUso()
    {
        return ConexaoPadrao::$loginRoleUso;
    }

    public static function getBancoUso()
    {
        return ConexaoPadrao::$bancoUso;
    }

    public static function getServidorUso()
    {
        return ConexaoPadrao::$servidorUso;
    }

    public static function getCodigoLojaUso()
    {
        return ConexaoPadrao::$codigoLojaUso;
    }

    public static function getSchema()
    {
        return ConexaoPadrao::$schema;
    }

    public static function getClienteFoca()
    {
        return ConexaoPadrao::$dtClienteFoca;
    }

}
