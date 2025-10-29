<?php

class MailManagerVO
{

    private $subject;
    private $from;
    private $mailFrom;
    private $content;
    private $replayTo;
    private $replayToName;
    private $mailTo;
    private $nameTo;
    private $header = array();
    private $attachment = array();

    /**
     * Email priority.
     * Options: null (default), 1 = High, 3 = Normal, 5 = low.
     * When null, the header is not set at all.
     * @var integer
     */
    private $priority = null;

    private $definehtml = true;

    private $host;
    private $authentication;
    private $username;
    private $password;

    private $mechanism;

    private $msgtext;

    /**
     * What kind of encryption to use on the SMTP connection.
     * Options: '', 'ssl' or 'tls'
     * @var string
     */
    private $secure = '';
    private $port;
    private $emailremetente;

    public function setHost($host)
    {
        $this->host = $host;
    }

    public function getHost()
    {
        return $this->host;
    }

    public function setDefinehtml($definehtml)
    {
        $this->definehtml = $definehtml;
    }

    public function getDefinehtml()
    {
        return $this->definehtml;
    }

    public function setAuthentication($authentication)
    {
        $this->authentication = $authentication;
    }

    public function getAuthentication()
    {
        return $this->authentication;
    }

    public function setUsername($username)
    {
        $this->username = $username;
    }

    public function getUsername()
    {
        return $this->username;
    }

    public function setPassword($password)
    {
        $this->password = $password;
    }

    public function getPassword()
    {
        return $this->password;
    }

    public function setSecure($secure)
    {
        $this->secure = $secure;
    }

    public function getSecure()
    {
        return $this->secure;
    }

    public function setPort($port)
    {
        $this->port = $port;
    }

    public function getPort()
    {
        return $this->port;
    }

    public function setEmailremetente($emailremetente)
    {
        $this->emailremetente = $emailremetente;
    }

    public function getEmailremetente()
    {
        return $this->emailremetente;
    }

    ///Prioridade
    public function setPriority($value)
    {
        $this->priority = $value;
    }

    public function getPriority()
    {
        return $this->priority;
    }

    public function setHeader($value)
    {
        $this->header = $value;
    }

    public function getHeader()
    {
        return $this->header;
    }

    public function AddAttachment($path, $name = "")
    {

        $this->attachment[] = array('path' => $path, 'name' => $name);

    }

    public function getAttachments()
    {
        return $this->attachment;
    }

    public function addHeader($name, $value = null)
    {
        // if ($this -> header == null) {
        // $this -> header = array();
        // }

        if ($value === null) {
            // Value passed in as name:value
            $this->header[] = explode(':', $name, 2);
        } else {
            $this->header[] = array($name, $value);

        }

    }

    public function setSubject($value)
    {
        $this->subject = $value;
    }

    public function getSubject()
    {
        return $this->subject;
    }

    public function setFrom($value)
    {
        $this->from = $value;
    }

    public function getFrom()
    {
        return $this->from;
    }

    public function setMailFrom($value)
    {
        $this->mailFrom = $value;
    }

    public function getMailFrom()
    {
        return $this->mailFrom;
    }

    public function setReplayTo($value)
    {
        $this->replayTo = $value;
    }

    public function getReplayTo()
    {
        return $this->replayTo;
    }

    public function setReplayToName($value)
    {
        $this->replayToName = $value;
    }

    public function getReplayToName()
    {
        return $this->replayToName;
    }

    public function setContent($value)
    {
        $this->content = $value;
    }

    public function getContent()
    {
        return $this->content;
    }

    /**
     * Configura o texto que será vizualizado se o
     * destinatário nao puder ver o conteudo do html
     * */
    public function setMsgtext($msgtext)
    {
        $this->msgtext = $msgtext;
    }

    public function getMsgtext()
    {
        return $this->msgtext;
    }

    public function setMailTo($value)
    {
        $this->mailTo = $value;
    }

    public function getMailTo()
    {
        return $this->mailTo;
    }

    public function setNameMailTo($value)
    {
        $this->nameTo = $value;
    }

    public function getNameMailTo()
    {
        return $this->nameTo;
    }

    /**
     * options mechanism
     * mail, smtp, qmail
     */
    public function setMechanism($value)
    {
        $this->mechanism = $value;
    }

    public function getMechanism()
    {
        return $this->mechanism;
    }

}
