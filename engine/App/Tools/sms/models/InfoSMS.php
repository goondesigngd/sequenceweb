<?php 
namespace App\Tools\sms\models;

final class InfoSMS {

    private $id;
    private $sms;
    private $preco;
    private $status; // aguardando, enviado e entregue
    private $dataStatus;
    // resposta_usuario e respostas

    public function __construct($id, $sms, $preco = 0, $status = "criado", $dataStatus = null) {
        $this->id = $id;
        $this->sms = $sms;
        $this->preco = $preco;
        $this->status = $status;
        $this->dataStatus = $dataStatus;
    }

    public function getId() {
        return $this->id;
    }

    public function setId($id) {
        $this->id = $id;
    }

    public function getSms() {
        return $this->sms;
    }

    public function setSms($sms) {
        $this->sms = $sms;
    }

    public function getPreco() {
        return $this->preco;
    }

    public function setPreco($preco) {
        $this->preco = $preco;
    }

    public function getStatus() {
        return $this->status;
    }

    public function setStatus($status) {
        $this->status = $status;
    }

    public function getDataStatus() {
        return $this->dataStatus;
    }

    public function setDataStatus($dataStatus) {
        $this->dataStatus = $dataStatus;
    }

}