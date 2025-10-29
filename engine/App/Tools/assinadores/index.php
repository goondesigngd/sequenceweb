<?php

// Rodrigo 15/05/2020
// necessário deixar este erros ativos
error_reporting(E_ALL);

require '../../../vendor/autoload.php';

try {

    //code...
    $autenticacao = new \AssinadoresApi\models\Autenticacao("live_4ec0e28d8f13f10c5163f9a0d29f8865930dd7ab3df830f0c2e2ec8fad3f75c8", "live_crypt_QMUppN4BstUo6cs8Wrt6vQhgwmmzwjEH");

    $modelDocumento = new \AssinadoresApi\models\Documento();
    $modelDocumento->base64_binary_file = base64_encode(file_get_contents("procuracao.pdf"));
    $modelDocumento->mime_type = "application/pdf";
    $modelDocumento->name = "procuracao-1234";
    $modelDocumento->uuid_folder = "df768cd6-0808-44ee-b677-06fbc0d8d68b";

    $documentoReq = new \AssinadoresApi\libs\d4sign\Documento($autenticacao);
    $resultDoc = $documentoReq->uploadbinary($modelDocumento, "1dddcee7-d13d-4fdc-9afe-03a49fcd8001");

    if ($resultDoc->message != "success") {
        throw new Exception($result->message);
    }

    $signatariosCollection = new \AssinadoresApi\collections\SignatariosCollection();

    $signatario = new \AssinadoresApi\models\Signatario();
    $signatario->email = "rodrigowerlin@gmail.com";
    $signatario->act = 1;
    $signatario->foreign = 0;
    $signatario->certificadoicpbr = 0;
    $signatario->assinatura_presencial = 0;
    $signatario->docauth = 0;
    $signatario->docauthandselfie = 0;
    $signatario->embed_methodauth = "email";
    $signatario->embed_smsnumber = "";
    $signatario->upload_allow = 0;
    $signatario->upload_obs = "Contrato Social e Conta de Luz";
    //$signatario->whatsapp_number = "+5554993260043";
    $signatario->auth_pix_nome = "Rodrigo";

    $signatariosCollection->adicionar($signatario);

    $signatario = new \AssinadoresApi\models\Signatario();
    $signatario->email = "contato@goondt.com";
    $signatario->act = 1;
    $signatario->foreign = 0;
    $signatario->certificadoicpbr = 0;
    $signatario->assinatura_presencial = 0;
    $signatario->docauth = 0;
    $signatario->docauthandselfie = 0;
    $signatario->embed_methodauth = "email";
    $signatario->embed_smsnumber = "";
    $signatario->upload_allow = 0;
    $signatario->upload_obs = "Contrato Social e Conta de Luz";
    //$signatario->whatsapp_number = "+5554993260043";
    $signatario->auth_pix_nome = "Suporte GOON";

    $signatariosCollection->adicionar($signatario);

    $signatarioReq = new \AssinadoresApi\libs\d4sign\Signatarios($autenticacao);
    $signatarioReq->createlist($signatariosCollection, $resultDoc->uuid);

    $modelDocumento = new \AssinadoresApi\models\Documento();
    $modelDocumento->message = "Olá, assine o documento enviado pelo Sequence";
    $modelDocumento->skip_email = 0;
    $modelDocumento->workflow = 0;

    $documentoReq = new \AssinadoresApi\libs\d4sign\Documento($autenticacao);
    $resultDoc = $documentoReq->sendtosigner($modelDocumento, $resultDoc->uuid);

} catch (\Exception $e) {
    echo $e->getMessage();
}
