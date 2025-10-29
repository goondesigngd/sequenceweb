<?php

//header("Content-type: text/xml");

require '../../../vendor/autoload.php';

use Nfse\models\ItemNfse;

$nfse = new \Nfse\models\Nfse();

$util = new Utils();
//$util->getDate("d/m/Y");

$numero = 8080;

$nfse->setIdentificador($numero);
$nfse->setNro_recibo_provisorio($numero);
$nfse->setSerie_recibo_provisorio(1);
$nfse->setData_emissao_recibo_provisorio($util->getDate("d/m/Y"));
$nfse->setHora_emissao_recibo_provisorio($util->getCurrentTime());
//$nfse->setCod_equipamento_automatico(0);
//$nfse->setNumero(123456);
//$nfse->setSituacao("C");
//$nfse->setData_fato_gerador($util->getDate("d/m/Y"));
$nfse->setValor_total($util->getCurrencyFormat(66.88));
$nfse->setValor_desconto($util->getCurrencyFormat(0));
$nfse->setValor_ir($util->getCurrencyFormat(0));
$nfse->setValor_inss($util->getCurrencyFormat(0));
$nfse->setValor_contribuicao_social($util->getCurrencyFormat(0));
$nfse->setValor_rps($util->getCurrencyFormat(0));
$nfse->setValor_pis($util->getCurrencyFormat(0));
$nfse->setValor_cofins($util->getCurrencyFormat(0));
$nfse->setObservacao("construcao parede de gesso");
$nfse->setCpfcnpj_prestador("11252365444435");
$nfse->setCidade_prestador("8291");
//$nfse->setEndereco_informado_tomador("");
$nfse->setTipo_tomador("F");
//$nfse->setIdentificador_tomador("1234");
//$nfse->setEstado_tomador("1");
//$nfse->setPais_tomador("55");
$nfse->setCpfcnpj_tomador("08627155046");
$nfse->setIe_tomador("");
$nfse->setNome_razao_social_tomador("Cosme e daminhao dos santos ltda");
$nfse->setSobrenome_nome_fantasia_tomador("Cosme e daminha");
$nfse->setLogradouro_tomador("Rua das 3 marias, 345");
$nfse->setEmail_tomador("contato@goondt.com");
//$nfse->setNumero_residencia_tomador("316");
$nfse->setComplemento_tomador("apto 1");
$nfse->setPonto_referencia_tomador("fundos posto gasolina");
$nfse->setBairro_tomador("santa marta");
$nfse->setCidade_tomador("8291");
$nfse->setCep_tomador("95702218");
$nfse->setDdd_fone_comercial_tomador("54");
$nfse->setFone_comercial_tomador("996875541");
$nfse->setDdd_fone_residencial_tomador();
$nfse->setFone_residencial_tomador();
$nfse->setDdd_fax_tomador();
$nfse->setFone_fax_tomador();

$itensCollection = new Nfse\collections\ItensCollection();
$itensCollection->adicionar(new ItemNfse("S", 8003, null, null, null, 102, "Servicos de encanamento de parede", $util->getCurrencyFormat(2), "00", $util->getCurrencyFormat(66.88), $util->getCurrencyFormat(0), $util->getCurrencyFormat(0)));
//$itensCollection->adicionar(new ItemNfse(8003, 2, null, null, $util->getCurrencyFormat(33.54), 706, "Construcao de posso artesiano de 2 metros", 2, 1));

$nfse->setItens_Servico($itensCollection);

$nfseAdapterIpm = new Nfse\adapters\NfseAdapterIpm();
//$str_xml = $nfseAdapterIpm->to($nfse);

echo $str_xml = file_get_contents("nfse.xml");

$adap = new \Nfse\adapters\NfseServiceIpm();
echo $adap->transmitir(array("login" => $nfse->getCpfcnpj_prestador(), "senha" => "123456", "cidade" => $nfse->getCidade_prestador(), "xml" => $str_xml))['body'];
