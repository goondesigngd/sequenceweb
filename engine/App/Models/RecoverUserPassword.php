<?php

/**
 * Model padrão para as rotas de recuperção de senha
 */

class RecoverUserPassword extends ADAO
{
    /**
     * Verifica o retorno da consulta por usuário na tabela
     */

    public function listarDadosAMF(RecoverUserPasswordVO $dados)
    {

        $dados->mandatoryProp(array('usuario', 'codlojamain'));

        /*
         * Verifica se o usuário existe
         */
        $this->sql = " SELECT
                        l.razao as loja,
                        l.email as email,
                        us.usuario,
                        us.codusuario,
                        us.codlojausuario

                        FROM {$this->getSchema('usuarios')} us
                        LEFT JOIN {$this->getSchema("lojas")} l ON l.codloja = us.codlojausuario
                        WHERE us.usuario = trim('{$dados->usuario}')
                        AND  l.codlojafoca = {$dados->codlojamain}
                        ORDER BY 1";

        /*
         * verifica o retorno da consulta
         */
        if (!parent::select($this->sql)) {
            throw new SequenceException("Usuário ou Loja não cadastrado");
        }

        /*
         * Prepara as informações
         */
        parent::select($this->sql);

        $recoverUserPasswordVO = new RecoverUserPasswordVO();
        $recoverUserPasswordVO->codlojamain = $dados->codlojamain;
        $recoverUserPasswordVO->razao = $this->getItemNew('loja');
        $recoverUserPasswordVO->codusuario = $this->getItemNew('codusuario');
        $recoverUserPasswordVO->usuario = $this->getItemNew('usuario');
        $recoverUserPasswordVO->email = $this->getItemNew('email');

        if ($this->sendPasswordRecover($recoverUserPasswordVO)) {
            return true;
            //return parent::getObjetoDados();
        }

    }

    public function sendPasswordRecover(RecoverUserPasswordVO $dados)
    {

        $dados->mandatoryProp(array('usuario', 'email', 'razao', 'codlojamain'));

        $loja = $this->queryManager->getRowByKey("lojas", "codlojafoca", $dados->codlojamain);

        /*
         * Cria o título do email
         */
        $titulo = "Recuperação de Senha - Loja " . $loja->get('razao');

        /*
         * Cria o corpo do email
         */
        //$mensagem = "Houve uma solicitação de recuperação de Senha:<br><br>

        // <b>Loja Principal</b>: " . $dados->codlojamain . "<br>
        // <b>Usuário:</b> " . $dados->usuario . "<br><br>";
        $mensagem = "";
        $mensagem .= "O Usuário <strong>" . $dados->usuario . "</strong>, da loja <strong>" . $dados->codlojamain . "</strong> solicitou acesso ao sistema.";
        $mensagem .= "<br>Entre em seu painel administrativo e crie uma nova senha para este usuário.";
        $mensagem .= "<br><br>";

        /*
         * Prepara a view para envio de emails.
         */
        $content = view("workflows.workFlowRecoverUserPassword", array('result_lojas' => $loja->getArray(), "title" => $titulo, "body" => $mensagem));

        //$content = $titulo . "<br>" . $mensagem;

        // send mail to event admin
        $mailManager = new MailManager();

        if (!$mailManager->newSendMail($content, $titulo, $dados->email, $dados->codloja)) {
            throw new SequenceException("Não foi possível enviar o e-mail de Recuperação.");
        }

        return true;
    }

}
