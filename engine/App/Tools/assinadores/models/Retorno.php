<?php

namespace AssinadoresApi\models;

class Retorno
{

    private $code;
    private $msgs;
    private $success;

    public function __construct()
    {
        $this->msgs = array();
    }
    public function getCode()
    {
        return $this->code;
    }

    public function getMsgs()
    {
        return $this->msgs;
    }

    public function getMsgsTxt()
    {
        $msg = "";

        foreach ($this->msgs as $key => $value) {
            # code...
            $msg .= $value . " - \n\r\n\r";
        }

        return $msg;

    }

    public function getSuccess()
    {
        return $this->success;
    }

    public function setSuccess($success)
    {
        $this->success = $success;
    }

    public function setCode($code)
    {
        $this->code = $code;
    }

    public function setMsg($msg)
    {
        $this->msgs[] = $msg;
    }

}
