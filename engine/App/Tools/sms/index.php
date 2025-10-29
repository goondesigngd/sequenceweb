<?php

// Requires
require_once "./vendor/autoload.php";
require_once "./models/Autenticacao.php";
require_once "./models/Destinatario.php";
require_once "./models/Plataforma.php";
require_once "./models/InfoConta.php";
require_once "./models/SMS.php";
require_once "./models/ListaSMS.php";
require_once "./models/InfoSMS.php";
require_once "./models/ListaInfoSMS.php";
require_once "./services/Enviador.php";
require_once "./services/EnviadorFactory.php";
require_once "./services/EnviadorTotalVoice.php";

// Autenticação
$autenticacao = new Autenticacao("desenvolvimento@goondesign.com.br", "q1w2e3r4", "eac6241a7555636f0143be742b547b27");

// Destinatário
$destinatario = new Destinatario("54999012851", "Teste Goon Design");
$destinatario2 = new Destinatario("54996875541", "Teste Goon Design");

// SMS
$sms = new SMS($destinatario, "Teste de Mensagem");

// SMS Longo
$smsLongo = new SMS($destinatario, "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed eu hendrerit diam. Curabitur vestibulum pulvinar suscipit. Nullam posuere elementum sapien fermentum vehicula. Sed at felis sit amet augue dignissim efficitur eget sed nibh.", false, true);

// Agendamento
$smsAgendado = new SMS($destinatario, "Teste Agendamento", false, false, new \DateTime("2018-11-13 09:30:00"));

// Lista de SMS
$sms1 = new SMS($destinatario, "Teste Envio Direto");
$sms2 = new SMS($destinatario2, "Teste Envio Direto");
$lista = new ListaSMS();
$lista->add($sms1);
$lista->add($sms2);

// Lista de SMS Agendado
$smsAgendado1 = new SMS($destinatario, "Teste Agendamento Múltiplos", false, false, new \DateTime("2018-11-13 09:22:00"));
$smsAgendado2 = new SMS($destinatario2, "Teste Agendamento Múltiplos", false, false, new \DateTime("2018-11-13 09:22:00"));
$listaAgendado = new ListaSMS();
$listaAgendado->add($smsAgendado1);
$listaAgendado->add($smsAgendado2);

// Factory Enviador
$enviador = EnviadorFactory::create($autenticacao);

// Envio de SMS
// $retorno = $enviador->enviar($sms);

// Envio de SMS Longo
// $retorno = $enviador->enviar($smsLongo);

// Agendamento de SMS
// $retorno = $enviador->agendar($smsAgendado);

// Envio de Múltiplos SMS
// $retorno = $enviador->enviarMultiplos($lista);

// Agendamento de Múltiplos SMS
// $retorno = $enviador->agendarMultiplos($listaAgendado);

// Consulta SMS
$retorno = $enviador->consultar(13702678);

// Consulta SMS
// $retorno = $enviador->buscarDadosConta(76168);

// Teste Resposta
// $sms = new SMS($destinatario, "Teste de Mensagem", true);
// $retorno = $enviador->enviar($sms);
// $retorno = $enviador->consultar(13132070);

echo "<pre>";
var_dump($retorno);
die;