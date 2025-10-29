<?php

class Login/* NAO PODE EXTENDER DAO AQUI*/

{

    use Tools;

    public function listarDadosAMF(LoginVO $dados)
    {
        /**
         * Nao e permitido inicio de nenum model aqui,
         * pois ainda nao se tem o codigo do cookie
         */
        return $this->validateAccess($dados);

    }

    public function validateAccess(LoginVO $dados)
    {

        // Check different settings of memory between application PHP and server.
        if (CHECK_MEMORY) {

            /** DEFINICAO DOS REQUISITOS NECESSARIOS DO SISTEMA **/

            if (ini_get("memory_limit") != MEMORY_LIMIT) {
                throw new SequenceException("Memory memory_limit nao recebeu alteracoes, INI:" . ini_get("memory_limit") . " to " . MEMORY_LIMIT);
            }

            if (ini_get("post_max_size") != POST_MAX_SIZE) {
                throw new SequenceException("Memory post_max_size nao recebeu alteracoes, INI:" . ini_get("post_max_size") . " to " . POST_MAX_SIZE);
            }

            if (ini_get("upload_max_filesize") != UPLOAD_MAX_FILESIZE) {
                throw new SequenceException("Memory upload_max_filesize nao recebeu alteracoes, INI:" . ini_get("upload_max_filesize") . " to " . UPLOAD_MAX_FILESIZE);
            }

        }

        $dados->codlojamain = strip_tags($dados->codlojamain);
        $dados->usuario = strip_tags(trim($dados->usuario));
        $dados->senha = strip_tags(trim($dados->senha));

        if (empty($dados->codlojamain)) {
            throw new SequenceException("Informe o código de acesso do login.");
        }

        if (empty($dados->usuario) || empty($dados->senha)) {
            throw new SequenceException("Favor, preencha os campos usuário e senha");
        }

        // Busca do banco no foca.
        $dtFoca = ConexaoPdo::getConexaoFoca($dados->codlojamain);
        
        $arr_user = $this->accessPreparate($dados, $dtFoca);

        // Incluir dados no session do apache
        $this->setSessionLogin($arr_user);

        $GLOBALS['global_sequence_session_date'] = (object) ["sequence_user_id"=>$arr_user[0]->codusuario, 
                                                                "sequence_lg_main"=>$arr_user[0]->codlojamain,
                                                                    "sequence_lg_unit"=>$arr_user[0]->codlojausuario];

        (new Usuarios())->auditLogin("Acesso ao sistema por {$arr_user[0]->nome}, ({$arr_user[0]->usuario}) ");
        

        return $arr_user;

    }

    public function accessPreparate(LoginVO $dados, $dtFoca)
    {

        // Grava os dados vindos do foca m um arquivo TEXTO;
        $obGeraSession = new GeraTxtSession();
        $obGeraSession->setSessionServidor($dtFoca);

        $conn;
        $stmt;

        try {

            /**
             * Estabelece um request do banco da loja com os dados do foca
             */

            $conn = new PDO("pgsql:dbname={$dtFoca->banco};host={$dtFoca->servidor};port={$dtFoca->porta}", $dtFoca->usuario, $dtFoca->senha);

            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $stmt = $conn->prepare(" SELECT
										u.*,
										(select nome FROM  {$dtFoca->schema}.cadastros WHERE codcadastro=u.codcadastro ) AS cliente,
										(select razao FROM  {$dtFoca->schema}.fornecedores WHERE codfornecedor=u.codcolaboradorpadrao ) AS fornecedor,
										(SELECT count(permissao) FROM {$dtFoca->schema}.permissoes WHERE codusuario = u.codusuario) AS totalpermissoes,
										l.razao,
										l.publickey,
										f.comissao,
										l.iploja
										FROM {$dtFoca->schema}.usuarios u
										LEFT JOIN {$dtFoca->schema}.lojas l ON l.codloja = u.codlojausuario
										LEFT JOIN {$dtFoca->schema}.fornecedores f ON f.codfornecedor = u.codcolaboradorpadrao
										WHERE u.usuario ilike :usuario
										and u.senha = :senha ");

            $stmt->execute(array(':usuario' => $dados->usuario, ':senha' => $dados->senha));

            $obDadosLoja = $stmt->fetch(PDO::FETCH_OBJ);

            if ($obDadosLoja) {

                // verifica se o usuario ainda esta ativo;
                if ($obDadosLoja->inativar == 't') {
                    $sequenceException = new SequenceException("Usuário inativado.");
                    $sequenceException->setErros(__CLASS__, __FUNCTION__);
                    throw $sequenceException;
                }

                // verifica se o usuario ainda esta ativo;
                if (!empty($obDadosLoja->expiraacesso) && $this->getDate($obDadosLoja->expiraacesso) < $this->getDate()) {
                    $sequenceException = new SequenceException("Acesso expirado.");
                    $sequenceException->setErros(__CLASS__, __FUNCTION__);
                    throw $sequenceException;
                }

                // prepara dados de retorno para build
                $obj = new stdClass();
                $obj->razao = $obDadosLoja->razao;
                $obj->pknotifications = $obDadosLoja->publickey;
                $obj->usuario = $obDadosLoja->usuario;
                $obj->nome = $obDadosLoja->nome;
                $obj->email = $obDadosLoja->email;
                $obj->ultimoacesso = $obDadosLoja->ultimoacesso;
                $obj->codlojausuario = $obDadosLoja->codlojausuario;
                $obj->codusuario = $obDadosLoja->codusuario;
                $obj->comissao = $obDadosLoja->comissao;
                $obj->codcadastro = $obDadosLoja->codcadastro;
                $obj->cliente = $obDadosLoja->cliente;
                $obj->fornecedor = $obDadosLoja->fornecedor;
                $obj->codcolaboradorpadrao = $obDadosLoja->codcolaboradorpadrao;
                $obj->codfornecedor = $obDadosLoja->codfornecedor;
                $obj->codfuncionario = $obDadosLoja->codfuncionario;
                $obj->codtransportadora = $obDadosLoja->codtransportadora;
                $obj->totalpermissoes = $obDadosLoja->totalpermissoes;
                $obj->darkmode = $obDadosLoja->darkmode;
                $obj->hashacesso = "";
                $obj->codlojamain = $dtFoca->codlojafoca;

                /* Dados do banco de dados */
                $obj->servidorbd = $dtFoca->servidor;
                $obj->nomebanco = $dtFoca->banco;
                $obj->usuariobd = $dtFoca->usuario;
                $obj->senhabd = $dtFoca->senha;
                $obj->currentip = $this->getIpAddress();
                $obj->schemabd = $dtFoca->schema;
                $obj->portabd = $dtFoca->porta;

                $obGeraSession->setCookiesSite($obj->codlojamain);

                $stmt = $conn->prepare(" UPDATE {$dtFoca->schema}.usuarios SET
											ultimoacesso = CURRENT_DATE,
											hora		 = '{$this->getCurrentTime()}',
											ipacesso     = '{$obj->currentip}'
											WHERE codusuario = :codusuario
										");

                $stmt->execute(array(":codusuario" => $obDadosLoja->codusuario));

                $conn = null;
                $stmt = null;

                // criação do diretorio de usuário/contas
                $obGeraSession->createUsersEnvironment($dtFoca);


                $obQuery = new QueryManager(ConexaoPdo::getConexaoFoca($obj->codlojamain));


                if ($dados->remember === true) {

                    $centroAcessosUsuariosVO = new CentroAcessosUsuariosVO();
                    $centroAcessosUsuariosVO->codusuario = $obj->codusuario;
                    $centroAcessosUsuariosVO->ipacesso = $obj->currentip;
                    $centroAcessosUsuariosVO->dispositivo = $this->getBrowserName();

                    $centroAcessosUsuarios = new CentroAcessosUsuarios();
                    $centroAcessosUsuariosVO = $centroAcessosUsuarios->newRegister($centroAcessosUsuariosVO);
                    $obGeraSession->setCookiesHashUser($centroAcessosUsuariosVO->hash);
                    $obj->hashacesso = $centroAcessosUsuariosVO->hash;

                }

                if (NOTIFY_USER_LOGIN) {

                    $conteudo = "O usuário {$obDadosLoja->usuario} acessou no ambiente " . DIRHOME . ",<br>";
                    $conteudo .= "no dia {$this->convertDataToBrasilian($this->getCurrentDate())} às {$this->getCurrentTime()},";
                    $conteudo .= "através do IP: {$obj->currentip}.<br>";
                    $conteudo .= "<br> Att, <br>Sequence Web.";

                    (new MailManager())->newSendMail($conteudo, "Notificação de Acesso de Usuário Sequence Web ", $obDadosLoja->email, $obj->codlojausuario, null, null);
                }

                
                $arr_dt[] = $obj;

                return $arr_dt;

            } else {

                $sequenceException = new SequenceException("Usuário não localizado.");
                $sequenceException->setErros(__CLASS__, __FUNCTION__);
                throw $sequenceException;
            }

        } catch (PDOException $e) {
            throw new SequenceException($e->getMessage());
        } catch (SequenceException $e) {
            throw new SequenceException($e->getMessage());
        }

        $conn = null;
        $stmt = null;

        return null;

    }

}
