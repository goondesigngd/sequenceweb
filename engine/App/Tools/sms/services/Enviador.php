<?php 
namespace App\Tools\sms\services;

abstract class Enviador {

    private $autenticacao;
    private $mensagensErro;

    public function __construct($autenticacao) {
        $this->autenticacao = $autenticacao;
    }
    
    abstract public function enviar($sms);

    abstract public function enviarMultiplos($listaSms);

    abstract public function agendar($sms);

    abstract public function agendarMultiplos($listaSms);

    abstract public function consultar($id);

    abstract public function cancelar($id);

    abstract public function buscarDadosConta($id);

    public function getMensagensErro() {
        return $this->mensagensErro;
    }

    public function setMensagensErro($mensagensErro) {
        $this->mensagensErro = $mensagensErro;
    }

}
