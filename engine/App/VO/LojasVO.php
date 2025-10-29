<?php

class LojasVO extends AVO
{

    // codlojafoca se refere ao codigo da empresa
    // pois cada eempresa tem suas lojas
    public $codlojafoca;
    public $razao;
    public $fantasia;
    public $endereco;
    public $numero;
    public $complemento;
    public $cep;
    public $email;
    public $fone;
    public $celular;
    public $fax;
    public $codpais;
    public $codestado;
    public $codcidade;
    public $codbairro;
    public $codregiao;
    public $fundacao;
    public $cnpj;
    public $ie;
    public $inscmunicipal;
    public $prazoentrega;
    public $prazomontagem;
    public $iploja;
    public $codfornecedorpadrao;
    public $diretorionfe;

    public $title;
    public $keywordtitle;
    public $description;
    public $logomarca;
    public $facebook;
    public $canalyoutube;
    public $linkedin;
    public $instagram;
    public $googlemais;

    /**
     * Link do grupo ou um número específico de whatsapp.
     */
    public $whatsapp;

    public $numerowhatsapp;
    public $textowhatsapp;

    public $emailremetente;
    public $emailresposta;
    public $site;
    public $colortheme;

    /**
     * Codigo css para loja virtual
     */
    public $codetheme;
    public $codpagina;

    public $coderecaptcha;

    public $subject;
    public $publickey;
    public $privatekey;

    /**
     * Code used form send forms to actions into API's
     */
    public $recaptcha;

    public $host;
    public $username;
    public $password;
    public $port;
    public $authentication;
    public $secure;

    public $cnae;

    // codigo de regime tributario
    public $crt;

    // codigo de situacao tributaria
    public $cst;

    // codigo de situacao tributaria do IPI
    public $cstipi;

    // codigo enquadramento legal IPI
    public $celipi;

    // codigo de situacao tributaria do PIS
    public $cstpis;

    // codigo de situacao tributaria confins
    public $cstcofins;

    public $ambientenfe;
    public $nfeparameters;

    /**
     * Modalidade para lojas vituais
     * 1 = Vitrine C/S preço, sem checkout, apenas solicitação de cotação
     * 2 = Exibe produtos C/S preço, com integração com Gateway de pagmento
     * @var $modalidadelojavirtual
     */
    public $modalidadelojavirtual;

    // cada fornecedor de char disponibiliza um token para conexao com a api
    public $chatoption;

    // token do chat
    public $tokenchat;

    // token do chat
    public $facebookpixel;

    // Chave chave gerada pelo google analytics
    public $googletrackingid;

    // Chave gerda pela API do google
    public $googleapikey;

    // latitude do endereço da loja
    public $latitudeaddress;

    // longitude do endereço da loja
    public $longitudeaddress;

    // Texto que vai ser exibido nos anexos da cotação
    public $textoanexocotacao;

    // Extensões que serão exigidas nos anexos da cotação
    public $extensoesanexocotacao;

    /**
     * 1 = Ambos
     * 2 = Pessoa Física
     * 3 = Pessoa Jurídica
     */
    public $tipoclienteecommerce;

    /**
     * mail, smtp, sendmail, qmail
     */
    public $mecanismoemail;

    /**
     * Horários de atendimento
     */
    public $horarios;

    /**
     * Horários de atendimento
     */
    public $iframemap;

    public $valminpedvend;

    public $qtdminitenspedvend;

    public $coddashboard;

    public $rotanewsletters;

    public $rotaimagens;

    public $rotafiles;

    public $facebookdomainverification;
    public $periodoarmazenagem;
    public $pesobaseembalagem;

    public $pessoacontato;
    public $twitter;
    public $linkmaps;
    public $markup;
    
    public $facebookverification;

}
