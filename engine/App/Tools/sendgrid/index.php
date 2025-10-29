<?php
require 'vendor/autoload.php';

use App\Tools\sendgrid\models\Autenticacao;
use App\Tools\sendgrid\models\Contato;
use App\Tools\sendgrid\models\Remetente;
use App\Tools\sendgrid\models\Destinatario;
use App\Tools\sendgrid\models\ListaDestinatarios;
use App\Tools\sendgrid\models\Anexo;
use App\Tools\sendgrid\models\ListaAnexos;
use App\Tools\sendgrid\models\Email;
use App\Tools\sendgrid\models\Resposta;
use App\Tools\sendgrid\services\Disparador;

// Instância das Classes
$autenticacao = new Autenticacao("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");
$remetente = new Remetente("contato@goondesign.com.br", "Goon Design");
$destinatario = new Destinatario("desenvolvimento@goondesign.com.br", "Eduardo");
$destinatario2 = new Destinatario("rodrigo@goondesign.com.br", "Rodrigo");
$destinatario3 = new Destinatario("eduardo.schenato59@gmail.com", "Eduardo Schenato");

// Lista de Destinatários
$lista = new ListaDestinatarios();
$lista->adicionar($destinatario);
$lista->adicionar($destinatario2);
$lista->adicionar($destinatario3);

// Anexos
$anexo = new Anexo("https://www.goondesign.com.br/img/goon-social.jpg", "image/jpeg");
$anexo2 = new Anexo("http://www.lac.inpe.br/~rafael.santos/Docs/WorCAP/IntroDataScience.pdf", "application/pdf");
$anexos = new ListaAnexos();
$anexos->adicionar($anexo);
$anexos->adicionar($anexo2);

// E-Mail
$email = new Email($remetente, $destinatario, "<h1>Teste de Envio</h1><p>Teste de Envio com HTML</p>", "Teste de Envio - SendGrid", "Teste de Envio text/plain", $anexo);

// Envio
$disparador = new Disparador($autenticacao);
$retorno = $disparador->enviar($email);

if($retorno->isOk()) {
    echo "<h1>Enviado com Sucesso!</h1>";
} else {
    echo "<h1>Erro!</h1><p>" . $retorno->getMensagem() . "</p>";
}