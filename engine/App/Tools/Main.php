<?php

namespace App\Tools;

/* initialize parameters data for all system*/
class Main
{

    public static $_instance = null;

    public static function initialize($dir = "")
    {

        if ($dir == "") {
            /*remete o diretorio para a raiz*/
            $dir = dirname(dirname(dirname(__FILE__))) . DIRECTORY_SEPARATOR;

        }

        /*Implementando singletong para evitar redeclaracao de constantes*/
        if (self::$_instance == null) {

            self::$_instance = new Main();

            /** -------------------------------------------------------
             *  GOON DESIGN E TECNOLOGIA LTDA
             * --------------------------------------------------------
             *
             * Fonte:
             * Variaveis de constantes do back-end do sequence
             * --------------------------------------------------------
             * @author Rodrigo Werlin
             * @version 1
             * @copyright Goon Design e Tecnologia Ltda
             * --------------------------------------------------------
             */

            /* carregamento do .env deparametrizaçao*/
            $dotenv = new \Dotenv\Dotenv($dir);
            $dotenv->load();

            /**
             * DEFINIÇAO DO TIME ZONE DO DOMINIO
             * ONDE RODA O SISTEMA
             * DATE_DEFAULT_TIMEZONE_SET
             */
            date_default_timezone_set(getenv("DATE_DEFAULT_TIMEZONE_SET"));

            define("MEMORY_LIMIT", getenv('MEMORY_LIMIT'));
            define("POST_MAX_SIZE", getenv('POST_MAX_SIZE'));
            define("UPLOAD_MAX_FILESIZE", getenv('UPLOAD_MAX_FILESIZE'));

            // set new memorie values
            ini_set("memory_limit", MEMORY_LIMIT);
            ini_set('post_max_size', POST_MAX_SIZE);
            ini_set("upload_max_filesize", UPLOAD_MAX_FILESIZE);

            // Check different settings of memory between application PHP and server.
            define('CHECK_MEMORY', (getenv('CHECK_MEMORY') === false ? true : (getenv('CHECK_MEMORY') === 'true')));

            /**<<
             * CONSTANTES DOS SISTEMAS, QUE ESTARAO DISPONI
             * DURANTE TODOS OS PROCESSOS
             */
            define('CODEMPRESA', getenv('CODEMPRESA'));
            // força empresa
            define('DOMAINPROTOCOL', getenv('DOMAINPROTOCOL') . "://");
            define('DOMAIN', getenv('DOMAIN'));

            // check port 80
            if (getenv('DOMAINPORT') === false || empty(getenv('DOMAINPORT'))) {
                define('DOMAINPORT', "");
            } else {
                define('DOMAINPORT', ":" . getenv('DOMAINPORT'));
            }

            define('CORS_ORIGIN', getenv('CORS_ORIGIN') ? getenv('CORS_ORIGIN') : '*');

            define('DIRBASE', getenv('DIRBASE'));
            // sequence.dominio.com:80/
            // removido DIRECTORY_SEPARATOR pois estava duplicando
            //define('DIRHOME', DOMAINPROTOCOL . DOMAIN . DOMAINPORT . DIRECTORY_SEPARATOR);
            define('DIRHOME', DOMAINPROTOCOL . DOMAIN . DOMAINPORT);

            /**
             * Conexoes foca "APP server"
             */
            define('FOCA_LOCALBANCO', getenv('FOCA_LOCALBANCO'));
            define('FOCA_USUARIOBANCO', getenv('FOCA_USUARIOBANCO'));
            define('FOCA_SENHABANCO', getenv('FOCA_SENHABANCO'));
            define('FOCA_NOMEBANCO', getenv('FOCA_NOMEBANCO'));
            define('FOCA_PORTA', getenv('FOCA_PORTA'));
            define('FOCA_SCHEMA', getenv('FOCA_SCHEMA'));

            /**
             * Outras configuracoes do sistema
             */
            define("CACHECONTROL", getenv('CACHECONTROL') === 'true');
            define("CACHECONTROL_TYPE", getenv('CACHECONTROL_TYPE'));

            /* local onde fica o backend*/
            define("DIRENDPOINT", $dir);

            define("DIRLOG", $dir . "Logs" . DIRECTORY_SEPARATOR);
            define("DIRFOTOS", $dir . "fotos" . DIRECTORY_SEPARATOR);
            define("DIRFILES", $dir . "files" . DIRECTORY_SEPARATOR);
            define("DIRTABELAS", $dir . "tabelas" . DIRECTORY_SEPARATOR);
            define("DIRVENDOR", $dir . "vendor" . DIRECTORY_SEPARATOR);
            define("RESOURCES_FOLDER", "resources" . DIRECTORY_SEPARATOR);
            define("CACHE_FOLDER", $dir . "cache" . DIRECTORY_SEPARATOR);
            define("DIRRESOURCES", $dir . RESOURCES_FOLDER);
            define("DIRUSERS", $dir . "users" . DIRECTORY_SEPARATOR);

            define('DIRSERVICES', DOMAINPROTOCOL . DOMAIN . DOMAINPORT . DIRECTORY_SEPARATOR . DIRBASE . "services/");

            define('DIR_ROOT', $_SERVER['DOCUMENT_ROOT']);
            define("IS_RELATIVE", ".." . DIRECTORY_SEPARATOR);

            /*
             * Força a criação de um cookie para um domínio especifico
             * diferente do dominio que e sistema esta rodando
             * para ser utilizado em um website
             */
            define('DOMAINCOOKIE', (getenv('DOMAINCOOKIE') === false ? DOMAIN : getenv('DOMAINCOOKIE')));

            /**
             * String de complemento da tabela generica
             */
            define('COMP_TAB_GEN', 'tbg_');
            define('ID_NAME_TAB_GEN', 'id');
            define('TYPE_ID_TAB_GEN', 1);

            /**
             * pastas de serviços Cron
             */
            define("FOLDER_CRON", $dir . "crons" . DIRECTORY_SEPARATOR);

            /**
             * SMTP .env Configuration
             */
            define('SMTP_MECHANISM', getenv('SMTP_MECHANISM'));
            define('SMTP_HOST', getenv('SMTP_HOST'));
            define('SMTP_PORT', getenv('SMTP_PORT'));
            define('SMTP_USER', getenv('SMTP_USER'));
            define('SMTP_PASS', getenv('SMTP_PASS'));
            define('SMTP_AUTH', getenv('SMTP_AUTH'));
            define('SMTP_SECURE', getenv('SMTP_SECURE'));
            define('SMTP_MAILFROM', getenv('SMTP_MAILFROM'));
            define('SMTP_MAILREPLAYTO', getenv('SMTP_MAILREPLAYTO'));

            define('NOTIFY_USER_LOGIN', getenv('NOTIFY_USER_LOGIN'));

            // Domínio base onde se encontra o painel do cliente
            define('DOMAIN_PAINEL_CLIENTE', getenv('DOMAIN_PAINEL_CLIENTE'));

            // Paginação API
            define('API_DEFAULT_VERSION', (getenv('API_DEFAULT_VERSION') === false ? "v1.0" : getenv('API_DEFAULT_VERSION')));
            define('API_BASE_URL', DOMAINPROTOCOL . DOMAIN . DIRECTORY_SEPARATOR . DIRBASE . "api" . DIRECTORY_SEPARATOR . API_DEFAULT_VERSION . DIRECTORY_SEPARATOR);
            define('API_MAX_RESULTS', (getenv('API_MAX_RESULTS') === false ? 500 : getenv('API_MAX_RESULTS')));
            define('API_DEFAULT_COUNT', (getenv('API_DEFAULT_COUNT') === false ? 100 : getenv('API_DEFAULT_COUNT')));
            define('API_DEFAULT_USER', (getenv('API_DEFAULT_USER') === false ? 0 : getenv('API_DEFAULT_USER')));
            define('SEQUENCE_VERSION', (getenv('SEQUENCE_VERSION') === false ? '1' : getenv('SEQUENCE_VERSION')));

            // PREFIXOS DE MOEDA DA REGIÃO DE ATUAÇÃO DA LOJA
            define('CURRENCY_PREFIX', (getenv('CURRENCY_PREFIX') === false ? 'R$' : getenv('CURRENCY_PREFIX')));

            // retenção de backup
            define('BACKUP_RETENTION', (int) getenv('BACKUP_RETENTION'));

            define('VIEW_SALES_ORDER', getenv('VIEW_SALES_ORDER') === false ? "view-salesorder" : getenv('VIEW_SALES_ORDER'));
            define('VIEW_SALES_ORDER_PRODUCTS_IMAGES', getenv('VIEW_SALES_ORDER_PRODUCTS_IMAGES') === false ? "view-salesorder-products-images" : getenv('VIEW_SALES_ORDER_PRODUCTS_IMAGES'));
            define('VIEW_PREORDER', getenv('VIEW_PREORDER') === false ? "view-preorder" : getenv('VIEW_PREORDER'));
            define('VIEW_BUY_ORDER', getenv('VIEW_BUY_ORDER') === false ? "view-buyorder" : getenv('VIEW_BUY_ORDER'));
            define('VIEW_PREORDER_PROJECT', getenv('VIEW_PREORDER_PROJECT') === false ? "view-preorder-project" : getenv('VIEW_PREORDER_PROJECT'));

            define('QUERYSTRING_VERSION', getenv('QUERYSTRING_VERSION') === false ? "v1.0" : getenv('QUERYSTRING_VERSION'));

            define('SEQUENCE_AUDIT_TABLES', getenv('SEQUENCE_AUDIT_TABLES'));
            define('SEQUENCE_AUDIT_LOGIN', getenv('SEQUENCE_AUDIT_LOGIN'));
            

        }

    }

}
