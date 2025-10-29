<?php

class ConexaoFoca
{

    // MODALIDADE DE CONFIGURAÇÃO
    const MOD_CONFIG_WEBSITE = 1;
    const MOD_CONFIG_ECOMMERCE = 2;
    const MOD_CONFIG_GERAL = 3;
    const MOD_CONFIG_DROPSHIPPING = 4;
    const MOD_CONFIG_ATLETAS = 5;
    const MOD_CONFIG_ENCOMENDAS = 6;

    private $pdo;
    public $result = array();
    private static $conexaoFoca;

    use Tools;

    // Estabelece conexão com o PDO do PHP
    public function __construct()
    {

        $localBanco = FOCA_LOCALBANCO;
        //$localBanco = '';
        $usuarioBanco = FOCA_USUARIOBANCO;
        $senhaBanco = FOCA_SENHABANCO;
        $nomebanco = FOCA_NOMEBANCO;
        $porta = FOCA_PORTA;

        try {

            $this->pdo = new PDO("pgsql:dbname=$nomebanco;host=$localBanco;port=$porta", $usuarioBanco, $senhaBanco);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        } catch (PDOException $e) {
            throw new SequenceException($e->getMessage() . "\r\n Host: " . $localBanco . "\r Database: " . $nomebanco);
        }

    }

    /**
     * Valida a existencia da estrutura das tabelas do foca
     */
    public function checkStructure()
    {

        try {

            /**
             * Check the table existis
             * */
            $sql = " SELECT
					table_schema,table_name
					FROM
					information_schema.tables
					WHERE trim(lower(table_schema)) = trim(lower('" . FOCA_SCHEMA . "'))
					AND table_name = 'clientes'
					LIMIT 1 ";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();
            $dt = $stmt->fetch(PDO::FETCH_OBJ);

            return isset($dt->table_name);

        } catch (PDOException $e) {
            throw new SequenceException($e->getMessage());
        }
    }

    /**
     * Check if there is any row of store
     */
    public function checkExistentRow()
    {

        try {

            $stmt = $this->pdo->prepare(" SELECT c.clientes_id FROM " . FOCA_SCHEMA . ".clientes c LIMIT 1 ");

            $stmt->execute();

            $dt = $stmt->fetch(PDO::FETCH_OBJ);

            return (isset($dt->clientes_id) && ($dt->clientes_id > 0));

        } catch (PDOException $e) {
            throw new SequenceException($e->getMessage());
        }

    }

    // seek a single customer to atuentication
    public function getCustomer(ConexaoFocaVO $dados)
    {

        try {
            $stmt = $this->pdo->prepare(" SELECT
										c.*
										FROM " . FOCA_SCHEMA . ".clientes c
										WHERE c.clientes_id = :clientes_id
										LIMIT 1 ");

            $stmt->execute(array(':clientes_id' => $dados->clientes_id));

            return $stmt->fetch(PDO::FETCH_OBJ);

        } catch (PDOException $e) {
            throw new SequenceException($e->getMessage());
        }

    }

    // Verifica informacoes do usuario no banco do foca pelo numero da loja padrï¿½o;
    public function listAnyCustomers(ConexaoFocaVO $dados = null)
    {

        try {

            $arr_exc = array();

            $sql = " SELECT
					c.*
					FROM " . FOCA_SCHEMA . ".clientes c
					WHERE 1=1 ";

            //AND c.schema IS NOT NULL
            //AND c.dominio != ''

            if (!empty($dados->dominio)) {
                $sql .= " AND lower(c.dominio) = lower(:dominio) ";
                $arr_exc = array_merge($arr_exc, array(':dominio' => $dados->dominio));
            }

            if (!empty($dados->clientes_id)) {
                $sql .= " AND c.clientes_id = :clientes_id ";
                $arr_exc = array_merge($arr_exc, array(':clientes_id' => $dados->clientes_id));
            }

            $sql .= " ORDER BY c.clientes_id DESC, c.razao_social ASC ";

            $stmt = $this->pdo->prepare($sql);

            $stmt->execute($arr_exc);

            while ($dados = $stmt->fetch(PDO::FETCH_OBJ)) {
                $this->result[] = $dados;
            }

        } catch (PDOException $e) {
            throw new SequenceException($e->getMessage());
        }

    }

    // Verifica informacoes do usuario no banco do foca pelo numero da loja padrï¿½o;
    public function listActiveCustomers(ConexaoFocaVO $dados = null)
    {

        try {

            $arr_exc = array();

            $sql = " SELECT
					c.*
					FROM " . FOCA_SCHEMA . ".clientes c
					WHERE c.ativo = true ";

            //AND c.schema IS NOT NULL
            //AND c.dominio != ''

            if (!empty($dados->dominio)) {
                $sql .= " AND lower(c.dominio) = lower(:dominio) ";
                $arr_exc = array_merge($arr_exc, array(':dominio' => $dados->dominio));
            }

            if (!empty($dados->clientes_id)) {
                $sql .= " AND c.clientes_id = :clientes_id ";
                $arr_exc = array_merge($arr_exc, array(':clientes_id' => $dados->clientes_id));
            }

            $sql .= " ORDER BY c.clientes_id DESC, c.razao_social ASC ";

            $stmt = $this->pdo->prepare($sql);

            $stmt->execute($arr_exc);

            while ($dados = $stmt->fetch(PDO::FETCH_OBJ)) {
                $this->result[] = $dados;
            }

        } catch (PDOException $e) {
            throw new SequenceException($e->getMessage());
        }

    }

    // Verifica informacoes do usuario no banco do foca pelo numero da loja padrï¿½o;
    public function listCustomer(ConexaoFocaVO $dados = null)
    {

        try {

            $arr_exc = array();

            $sql = " SELECT
					c.*
					FROM " . FOCA_SCHEMA . ".clientes c
					WHERE c.ativo = true ";

            //AND c.schema IS NOT NULL
            //AND c.dominio != ''

            if (!empty($dados->dominio)) {
                $sql .= " AND lower(c.dominio) = lower(:dominio) ";
                $arr_exc = array_merge($arr_exc, array(':dominio' => $dados->dominio));
            }

            if (!empty($dados->clientes_id)) {
                $sql .= " AND c.clientes_id = :clientes_id ";
                $arr_exc = array_merge($arr_exc, array(':clientes_id' => $dados->clientes_id));
            }

            $sql .= " ORDER BY c.clientes_id DESC, c.razao_social ASC ";

            $stmt = $this->pdo->prepare($sql);

            $stmt->execute($arr_exc);

            while ($dados = $stmt->fetch(PDO::FETCH_OBJ)) {
                $this->result[] = $dados;
            }

        } catch (PDOException $e) {
            throw new SequenceException($e->getMessage());
        }

    }

    public static function getConnection()
    {

        if (self::$conexaoFoca == null) {
            self::$conexaoFoca = new ConexaoFoca();
        }

        return self::$conexaoFoca;
    }

    public function getResource()
    {
        //   var_dump($this -> resource);
        return $this->resource;
    }

    public function insertUpdate(FocaVO $dados)
    {

        $dados->mandatoryProp(array("razao_social", "nome_fantasia", "modalidadeconfiguracao"));

        //throw new SequenceException($this->cleanTexts($dados->cpf_cnpj));

        try {

            $arr_exc = array(
                ':razao_social' => $dados->razao_social,
                ':nome_fantasia' => $dados->nome_fantasia,
                ':cidade' => $dados->cidade,
                ':bairro' => $dados->bairro,
                ':endereco' => $dados->endereco,
                ':estado' => $dados->estado,
                ':cpf_cnpj' => $this->cleanTexts($dados->cpf_cnpj),
                ':rg_ie' => $dados->rg_ie,
                ':empresa_id' => $dados->empresa_id,
                ':telefone' => $this->cleanTexts($dados->telefone),
                ':fax' => $this->cleanTexts($dados->fax),
                ':celular' => $this->cleanTexts($dados->celular),
                ':responsavel' => $dados->responsavel,
                ':pessoa_contato' => $dados->pessoa_contato,
                ':obs' => $dados->obs,
                ':rev_id' => $dados->rev_id,
                ':tipo' => $dados->tipo,
                ':satisfacao' => $dados->satisfacao,
                ':complemento' => $dados->complemento,
                ':cep' => $this->cleanTexts($dados->cep),
                ':ativo' => $dados->ativo,
                ':servidor' => $dados->servidor,
                ':portaservidor' => $dados->portaservidor,
                ':nomebancodados' => $dados->nomebancodados,
                ':usuariobancodados' => $dados->usuariobancodados,
                ':senhabancodados' => $dados->senhabancodados,
                ':descricaobancodados' => $dados->descricaobancodados,
                ':schema' => $dados->schema,
                ':nomecatalogo' => $dados->nomecatalogo,
                ':dominio' => $dados->dominio,
                ':modalidadeconfiguracao' => $dados->modalidadeconfiguracao);

            $op = " INSERT INTO " . FOCA_SCHEMA . ".clientes";
            $where = "";
            $att = " VALUES ";

            if (!empty($dados->clientes_id)) {

                $op = " UPDATE " . FOCA_SCHEMA . ".clientes SET ";
                $att = " = ";
                $where = " WHERE " . FOCA_SCHEMA . ".clientes.clientes_id = :clientes_id ";

                $arr_exc = array_merge($arr_exc, array(':clientes_id' => $dados->clientes_id));

            }

            $sql = $op . " (
					razao_social,
					nome_fantasia,
					cidade,
					bairro,
					endereco,
					estado,
					cpf_cnpj,
					rg_ie,
					empresa_id,
					telefone,
					fax,
					celular,
					responsavel,
					pessoa_contato,
					obs,
					rev_id,
					tipo,
					satisfacao,
					complemento,
					cep,
					ativo,
					servidor,
					portaservidor,
					nomebancodados,
					usuariobancodados,
					senhabancodados,
					descricaobancodados,
					schema,
					nomecatalogo,
					dominio,
                    modalidadeconfiguracao
					) " . $att . " (
					:razao_social,
					:nome_fantasia,
					:cidade,
					:bairro,
					:endereco,
					:estado,
					:cpf_cnpj,
					:rg_ie,
					:empresa_id,
					:telefone,
					:fax,
					:celular,
					:responsavel,
					:pessoa_contato,
					:obs,
					:rev_id,
					:tipo,
					:satisfacao,
					:complemento,
					:cep,
					:ativo,
					:servidor,
					:portaservidor,
					:nomebancodados,
					:usuariobancodados,
					:senhabancodados,
					:descricaobancodados,
					:schema,
					:nomecatalogo,
					:dominio,
                    :modalidadeconfiguracao
                    ) " . $where;

            //throw new SequenceException($sql);

            $stmt = $this->pdo->prepare($sql);

            $stmt->execute($arr_exc);

            return true;

        } catch (PDOException $e) {
            throw new SequenceException($e->getMessage());
        }

        return false;

    }

    /**
     * Cria as tabelas do foca
     *
     */

    public function generate()
    {

        try {
            $this->pdo->beginTransaction();

            $sql = " CREATE SCHEMA " . FOCA_SCHEMA . " AUTHORIZATION " . FOCA_USUARIOBANCO . ";";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();

            $sql = "
			CREATE TABLE " . FOCA_SCHEMA . ".clientes
			(
			clientes_id integer NOT NULL DEFAULT nextval(('" . FOCA_SCHEMA . ".seq_id_clientes'::text)::regclass),
			razao_social character varying(50),
			nome_fantasia character varying(50),
			cidade character varying(35),
			bairro character varying(30),
			endereco character varying(70),
			estado character(2),
			cpf_cnpj character varying(15),
			rg_ie character varying(15),
			empresa_id integer NOT NULL,
			telefone character varying(20),
			fax character varying(20),
			celular character varying(20),
			responsavel character varying(70),
			pessoa_contato character varying(70),
			obs text,
			rev_id integer,
			tipo character varying(3), -- C = CLIENTE, R = REVENDA
			satisfacao smallint DEFAULT 1,
			complemento character varying(250),
			cep character varying(10),
			ativo boolean DEFAULT true,
			servidor character varying(250),
			portaservidor integer DEFAULT 5432,
			nomebancodados character varying(100),
			usuariobancodados character varying(100),
			senhabancodados character varying(50),
			descricaobancodados text,
			schema character varying(240),
			nomecatalogo character varying,
			dominio text,
			CONSTRAINT pk_clientes PRIMARY KEY (clientes_id)
			)
			WITH (
			OIDS=FALSE
			);";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();

            $sql = "
			ALTER TABLE " . FOCA_SCHEMA . ".clientes
			OWNER TO " . FOCA_USUARIOBANCO . "; ";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();

            $sql = "
			CREATE SEQUENCE " . FOCA_SCHEMA . ".seq_id_clientes
			INCREMENT 1
			MINVALUE 1
			MAXVALUE 9999999999
			START 1
			CACHE 1;";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();

            $sql = "
			ALTER TABLE " . FOCA_SCHEMA . ".seq_id_clientes OWNER TO " . FOCA_USUARIOBANCO . ";";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();

            $sql = "
			ALTER TABLE " . FOCA_SCHEMA . ".clientes ADD COLUMN modalidadeconfiguracao SMALLINT NULL ;";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();

            $this->pdo->commit();

            return "Tabela CLIENTES no foca criada com sucesso!!!";

        } catch (PDOException $e) {
            throw new SequenceException($e->getMessage());
        }

    }

}
