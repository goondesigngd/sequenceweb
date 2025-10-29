<?php

use App\Tools\sendgrid\models\Anexo;
use App\Tools\sendgrid\models\Autenticacao;
use App\Tools\sendgrid\models\Destinatario;
use App\Tools\sendgrid\models\Email;
use App\Tools\sendgrid\models\ListaAnexos;
use App\Tools\sendgrid\models\Remetente;
use App\Tools\sendgrid\services\Disparador;

class MailManager
{

    public $msg;

    // Options: null (default), 1 = High, 3 = Normal, 5 = low.
    public function priorityMailLabel($value)
    {

        switch ($value) {
            case '1':
                $value = "High";
                break;
            case '3':
                $value = "Normal";
                break;
            case '5':
                $value = "Low";
                break;
            default:
                $value = "Normal";
                break;
        }

        return $value;

    }

    /**
     *  Just send mail to anyone
     * @return boolean true if success, else false
     */
    public function sendMail(MailManagerVO $mailManagerVO, $conteudo)
    {
        if ($mailManagerVO->getMechanism() == "sendgrid") {
            return $this->sendMailSendGrid($mailManagerVO, $conteudo);
        } else {
            return $this->sendMailPhpMailer($mailManagerVO, $conteudo);
        }
    }

    public function sendMailSendGrid(MailManagerVO $mailManagerVO, $conteudo)
    {
        if (empty($conteudo)) {
            throw new SequenceException('Conteúdo nao pode estar vazio');
        }

        $utils = new Utils();

        // Instância das Classes
        $autenticacao = new Autenticacao($mailManagerVO->getUsername());
        $remetente = new Remetente($mailManagerVO->getMailFrom(), $mailManagerVO->getFrom());
        $destinatario = new Destinatario($mailManagerVO->getMailTo(), $mailManagerVO->getNameMailTo());

        // Anexos
        $anexos = new ListaAnexos();
        $arr_attachments = $mailManagerVO->getAttachments();

        foreach ($arr_attachments as $key_file => $file) {
            $anexo = new Anexo($file['path'], $utils->_mime_types(pathinfo($file['path'], PATHINFO_EXTENSION)), $file['name']);
            $anexos->adicionar($anexo);
        }

        // E-Mail
        $email = new Email($remetente, $destinatario, $conteudo, $mailManagerVO->getSubject(), ($mailManagerVO->getMsgtext() != "" ? $mailManagerVO->getMsgtext() : strip_tags($conteudo)), $anexos);

        // Envio
        $disparador = new Disparador($autenticacao);
        $retorno = $disparador->enviar($email);

        if ($retorno->isOk()) {
            $this->msg = "Enviado com Sucesso!";
            return true;
        } else {
            $this->msg = "Mail Manager: " . $retorno->getMensagem();
            return false;
        }
    }

    public function sendMailPhpMailer(MailManagerVO $mailManagerVO, $conteudo)
    {
        require_once DIRVENDOR . 'phpmailer/phpmailer/class.phpmailer.php';

        if (empty($mailManagerVO->getSubject())) {
            throw new SequenceException('Assunto nao pode estar vazio');
        }

        if (empty($conteudo)) {
            throw new SequenceException('Conteúdo nao pode estar vazio');
        }

        //Inicia a classe PHPMailer
        $mailer = new PHPMailer();
        //$mailer->SMTPDebug = 4;

        //Define os dados técnicos da Mensagem
        //(Assim fica certo ao enviar caracteres especiais)
        $mailer->CharSet = 'UTF-8';

        //$mailer -> CharSet = "text/html; charset=UTF-8;";

        $mailer->setLanguage("br", DIRVENDOR . 'phpmailer/phpmailer/language/');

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
            $mailManagerVO->setReplayTo(SMTP_MAILREPLAYTO);

        }

        if (empty($mailManagerVO->getHost() . $mailManagerVO->getPort())) {
            throw new SequenceException("Configurações de SMTP não informada.");
        }

        //Define os dados do servidor e tipo de conexão
        if ($mailManagerVO->getMechanism() == "smtp") {
            $mailer->IsSMTP();
        }

        $mailer->IsHTML($mailManagerVO->getDefinehtml());
        $mailer->Port = (int) $mailManagerVO->getPort();
        $mailer->SMTPSecure = $mailManagerVO->getSecure();

        if (strtolower($mailer->SMTPSecure) == "sem") {
            $mailer->SMTPAutoTLS = false;
        }

        //$mail->set('SMTPSecure', 'tls');

        $mailer->WordWrap = 70;
        $mailer->Host = $mailManagerVO->getHost();
        $mailer->SMTPAuth = (strtolower($mailManagerVO->getAuthentication()) == 't' || strtolower($mailManagerVO->getAuthentication()) == 'true' || $mailManagerVO->getAuthentication() === true);
        $mailer->Username = $mailManagerVO->getUsername();
        $mailer->Password = $mailManagerVO->getPassword();
        $mailer->Sender = $mailManagerVO->getMailFrom();
        $mailer->Priority = $mailManagerVO->getPriority();

        // Info Headers
        $mailer->HeaderLine("Organization", $mailManagerVO->getFrom());
        $mailer->HeaderLine("Content-Transfer-encoding", "8bit");
        $mailer->HeaderLine("Message-ID", "<" . md5(uniqid(time())) . "@{$_SERVER['SERVER_NAME']}>");
        //$mailer->HeaderLine("X-MSmail-Priority", $this->priorityMailLabel($mailManagerVO->getPriority()));
        $mailer->HeaderLine("X-Mailer", "Microsoft Office Outlook, Build 11.0.5510");
        //$mailer->HeaderLine("X-MimeOLE", "Produced By Microsoft MimeOLE V6.00.2800.1441");
        $mailer->HeaderLine("X-Sender", $mailManagerVO->getFrom());
        $mailer->HeaderLine("X-AntiAbuse", "This is a solicited email for - " . $mailManagerVO->getFrom() . " mailing list.");
        $mailer->HeaderLine("X-AntiAbuse", "Servername - {$_SERVER['SERVER_NAME']}");
        $mailer->HeaderLine("X-AntiAbuse", $mailer->Sender);

        //Define o Remetente
        if (!empty($mailManagerVO->getReplayTo())) {
            $mailer->addReplyTo($mailManagerVO->getReplayTo(), $mailManagerVO->getReplayToName());
        }

        $mailer->setFrom($mailManagerVO->getMailFrom(), $mailManagerVO->getFrom());

        //Define os destinatário(s)
        $mailer->addAddress($mailManagerVO->getMailTo(), $mailManagerVO->getNameMailTo());

        /* Definicao dos custom header*/
        if (getCounter($mailManagerVO->getHeader()) > 0) {

            foreach ($mailManagerVO->getHeader() as $header) {

                $mailer->addCustomHeader($header[0], $header[1]);
            }
        }

        if ($mailer->Priority == 1) {
            // MS Outlook custom header
            // May set to "Urgent" or "Highest" rather than "High"
            //$mailer->addCustomHeader("X-MSMail-Priority: High");
            // Not sure if Priority will also set the Importance header:
            $mailer->addCustomHeader("Importance: High");
            $mailer->addCustomHeader("Priority: Urgent");
        }

        if ($mailer->Priority == 3) {
            // MS Outlook custom header
            // May set to "Urgent" or "Highest" rather than "High"
            //$mailer->addCustomHeader("X-MSMail-Priority: Normal");
            // Not sure if Priority will also set the Importance header:
            $mailer->addCustomHeader("Importance: Normal");
            $mailer->addCustomHeader("Priority: Normal");
        }

        if ($mailer->Priority == 5) {
            // MS Outlook custom header
            // May set to "Urgent" or "Highest" rather than "High"
            //$mailer->addCustomHeader("X-MSMail-Priority: Low");
            // Not sure if Priority will also set the Importance header:
            $mailer->addCustomHeader("Importance: Low");
            $mailer->addCustomHeader("Priority: Non-Urgent");
        }

        // tratamento de anexos
        $arr_attachments = $mailManagerVO->getAttachments();

        foreach ($arr_attachments as $key_file => $file) {
            $mailer->AddAttachment($file['path'], $file['name']);
        }

        $mailer->Subject = $mailManagerVO->getSubject();
        $mailer->Body = $conteudo;
        $mailer->AltBody = ($mailManagerVO->getMsgtext() != "" ? $mailManagerVO->getMsgtext() : strip_tags($conteudo));

        $send = $mailer->Send();

        if ($send) {
            $this->msg = "Autenticado como: " . $mailManagerVO->getUsername() . " return-path: " . $mailManagerVO->getMailFrom();
            $mailer->ClearAllRecipients();
            $mailer->ClearAttachments();
            return true;
        } else {
            $this->msg = "Mail Manager: " . $mailer->ErrorInfo;
            $mailer->ClearAllRecipients();
            $mailer->ClearAttachments();
            return false;
        }
    }

    public function sendFastMail($email, $assunto, $conteudo, $codloja = null, $attachments = array())
    {

        $utils = new Utils();
        $arr_emails = $utils->explodeMail($email);

        $queryManager = new QueryManager();

        if ($codloja == null) {
            $loja = $queryManager->getRowByKey("lojas", "codlojafoca", $queryManager->codLojaMain);
            //throw new SequenceException($loja -> get("emailremetente"));
        } else {
            $loja = $queryManager->getRowByKey("lojas", "codloja", $codloja);
        }

        foreach ($arr_emails as $key_mail => $mail) {

            if (!$utils->validaMailPadrao($mail->email)) {
                throw new SequenceException("E-mail {$mail->email} não é válido para envio");
            }

            $mailManagerVO = new MailManagerVO();

            $mailManagerVO->setSubject($assunto);
            $mailManagerVO->setMailTo($mail->email);
            $mailManagerVO->setNameMailTo($mail->name);

            $mailManagerVO->setMechanism($loja->get("mecanismoemail"));
            $mailManagerVO->setHost($loja->get("host"));
            $mailManagerVO->setAuthentication($loja->get("authentication"));
            $mailManagerVO->setUsername($loja->get("username"));
            $mailManagerVO->setPassword($loja->get("password"));
            $mailManagerVO->setSecure($loja->get("secure"));
            $mailManagerVO->setPort($loja->get("port"));
            $mailManagerVO->setMailFrom($loja->get("emailremetente"));
            $mailManagerVO->setFrom($loja->get("razao"));

            // tratamento de anexos
            foreach ($attachments as $key_file => $file) {
                $mailManagerVO->AddAttachment($file['path'], isset($file['name']) ?? "");
            }

            $mailManagerVO->setDefinehtml(true);

            if ($this->sendMail($mailManagerVO, $conteudo)) {
                $this->msg;
                //throw new SequenceException($key_mail . $mail -> email);

            } else {
                throw new SequenceException($this->msg);
            }

        }

        return true;

    }

    /**
     * Se não houver email explicito, pega o email da loja padrão
     */
    public function newSendMail($conteudo, $assunto = null, $email = null, $codloja = null, $attachments = array(), $priority = 3, $replayto = "")
    {

        $queryManager = new QueryManager();

        if (!is_null($codloja)) {
            $loja = $queryManager->getRowByKey("lojas", "codloja", $codloja);
        } else {
            // pega loja padrão.
            $loja = $queryManager->getRowByKey("lojas", "codlojafoca", $queryManager->codLojaMain);
        }

        if (is_null($email)) {
            $email = $loja->get("email");
        }

        if (is_null($assunto)) {
            $assunto = "Novo E-mail Sequence Web";
        }

        $mailManagerVO = new MailManagerVO();
        $mailManagerVO->setSubject($assunto);
        $mailManagerVO->setMechanism($loja->get("mecanismoemail"));
        $mailManagerVO->setHost($loja->get("host"));
        $mailManagerVO->setAuthentication($loja->get("authentication"));
        $mailManagerVO->setUsername($loja->get("username"));
        $mailManagerVO->setPassword($loja->get("password"));
        $mailManagerVO->setSecure($loja->get("secure"));
        $mailManagerVO->setPort($loja->get("port"));
        $mailManagerVO->setReplayTo(empty($replayto) ? $loja->get("email") : $replayto);
        $mailManagerVO->setReplayToName($loja->get("fantasia"));
        $mailManagerVO->setPriority($priority);
        $mailManagerVO->setMailFrom($loja->get("emailremetente"));
        $mailManagerVO->setFrom($loja->get("razao"));

        $mailManagerVO->addHeader("List-Unsubscribe", "<mailto:{$mailManagerVO->getMailFrom()}?subject=Unsubscribe>");

        // tratamento de anexos
        foreach ($attachments as $key_file => $file) {
            $mailManagerVO->AddAttachment($file['path'], $file['name']);
        }

        $mailManagerVO->setDefinehtml(true);

        $utils = new Utils();
        $arr_emails = $utils->explodeMail($email);

        foreach ($arr_emails as $key_mail => $mail) {

            $mailManagerVO->setMailTo($mail->email);
            $mailManagerVO->setNameMailTo($mail->name);

            if ($this->sendMail($mailManagerVO, $conteudo)) {
                $this->msg;
            } else {
                throw new SequenceException($this->msg);
            }

        }

        return true;

    }

}
