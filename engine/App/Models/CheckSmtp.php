<?php

class CheckSmtp extends ADAO
{

    public function listarDadosAMF(CheckSmtpVO $dados)
    {
        return $this->check($dados);
    }

    public function check(CheckSmtpVO $dados)
    {

        $mailManagerVO = new MailManagerVO();

        $mailManagerVO->setDefinehtml(false);
        $mailManagerVO->setMechanism($dados->mecanismoemail);
        $mailManagerVO->setMailTo($dados->emaildestinatario);
        $mailManagerVO->setMailFrom($dados->emailremetente);
        $mailManagerVO->setHost($dados->host);
        $mailManagerVO->setAuthentication($dados->authentication);
        $mailManagerVO->setUsername($dados->username);
        $mailManagerVO->setPassword($dados->password);
        $mailManagerVO->setSecure($dados->secure);
        $mailManagerVO->setPort($dados->port);

        // Check .env SMTP Configuration
        if (empty($mailManagerVO->getHost() . $mailManagerVO->getPort())) {

            $mailManagerVO->setMechanism(SMTP_MECHANISM);
            $mailManagerVO->setHost(SMTP_HOST);
            $mailManagerVO->setAuthentication(SMTP_AUTH);
            $mailManagerVO->setUsername(SMTP_USER);
            $mailManagerVO->setPassword(SMTP_PASS);
            $mailManagerVO->setSecure(SMTP_SECURE);
            $mailManagerVO->setPort(SMTP_PORT);
            $mailManagerVO->setMailFrom(SMTP_MAILFROM);
        }

        if (empty($mailManagerVO->getHost() . $mailManagerVO->getPort())) {
            throw new SequenceException("Configurações de SMTP não informada.");
        }

        $mailManagerVO->setSubject("Confirmação de autenticação de STMP Sequence");
        $mailManagerVO->setFrom("Sequence web");
        $mailManagerVO->setNameMailTo("Sequence web");

        $obStd = new stdClass();

        $mailManager = new MailManager();

        if ($mailManager->sendMail($mailManagerVO, "Parabéns, seu email foi autenticado com sucesso no Sequence Web. <br/><br/> Segue abaixo parâmetros utilizados foram:<br/> Mecanismo: {$mailManagerVO->getMechanism()}<br/>Método Seguro: {$mailManagerVO->getSecure()}<br/>Host: {$mailManagerVO->getHost()}<br/>Port: {$mailManagerVO->getPort()} ")) {
            $obStd->status = "ok";
            $obStd->msg = $mailManager->msg;
        } else {
            $obStd->status = "no";
            $obStd->msg = $mailManager->msg;
        }

        $arrTem[] = $obStd;

        return $arrTem;

    }

}
