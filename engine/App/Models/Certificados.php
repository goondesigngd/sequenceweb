<?php

use NFePHP\Common\Certificate;

// static public var arrayTipoCert:ArrayCollection = new ArrayCollection([
//     {codigo:1, descricao:"A1"},
//     {codigo:2, descricao:"A3"}		
// ]);	

// static public var arrayTipoArmazenamentoCert:ArrayCollection = new ArrayCollection([
//     {codigo:1, descricao:"No Sistema"},
//     {codigo:2, descricao:"No Cliente"}	
// ]);	

class Certificados extends ADAO {

    //public $oCertificate;

    public function listarDadosAMF(CertificadosVO $dados) {
        $this->sql = "SELECT c.codcertificado AS id, 
                        (SELECT razao FROM {$this->getSchema('lojas')} WHERE codloja = c.codloja AND reciclar = false  LIMIT 1) AS loja, 
                        c.* 
                        FROM {$this->getSchema("certificados")} c 
                        WHERE reciclar = false ";

        if (!empty($dados->codcertificado)) {
            $this->sql .= " AND c.codcertificado = {$dados->codcertificado} ";
        }

        if (!empty($dados->id)) {
            $this->sql .= " AND c.codcertificado = {$dados->id} ";
        }

        if (!empty($dados->codloja)) {
            $this->sql .= " AND c.codloja = {$dados->codloja} ";
        }

        if (!empty($dados->descricao)) {
            $this->sql .= " AND c.descricao ILIKE '%{$dados->descricao}%' ";
        }
        
        if (isset($dados->ordem) && getCounter($dados->ordem) > 0) {
            $this->sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $this->sql .= " ORDER BY c.descricao ASC";
        }

        if (!empty($dados->limite)) {
            $this->sql .= " LIMIT {$dados->limite}";
        }

        if (!empty($dados->offset)) {
            $this->sql .= " OFFSET {$dados->offset}";
        }

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    /**
     * Retorna os certificados válidos
     */

    public function getValidCertified(CertificadosVO $dados)
    {

        $this->sql = " SELECT * FROM {$this->getSchema("certificados")}
								WHERE reciclar = false
								AND codloja = {$dados->codloja}
								AND (datavalidade >= CURRENT_DATE OR datavalidade is null)
								AND inativar = false
								LIMIT 1 ";

        parent::select($this->sql);

        return parent::getObjetoDados();

    }

    public function inserirDadosAMF(CertificadosVO $dados = null) {
        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido(" SELECT MIN(codcertificado) AS proximocodigo FROM {$obQuery->getSchema("certificados")} p WHERE p.descricao is null AND p.reciclar = true ");

        $obQuery->setSqlGeraProximoCodigo(" INSERT INTO {$obQuery->getSchema("certificados")} (codcertificado, descricao) VALUES (null,null) ");

        $obQuery->setSqlRecuperaProximoCodigo(" SELECT (COALESCE(MAX(codcertificado),0)) AS proximocodigo FROM {$obQuery->getSchema("certificados")} ");

        return $obQuery->getCodigoRegistro();
    }

    public function alterarDadosAMF(CertificadosVO $dados) {
        //$dados->descricao = TrataCaracteres::caracteresParaBanco($dados->descricao);

        $this->setTable($this->getSchema("certificados"));
        $this->setFieldAndValue("codloja", $dados->codloja, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("tipocert", $dados->tipocert, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("tipoarmazenamento", $dados->tipoarmazenamento, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("pin", $dados->pin, QueryManager::$tipo_char, $this->emptyRec);
        //$this -> setFieldAndValue("path", $dados -> path, QueryManager::$tipo_char, $this -> emptyRec);
        //$this -> setFieldAndValue("certname", $dados -> certname, QueryManager::$tipo_char, $this -> emptyRec);
        //$this -> setFieldAndValue("datavalidade", $dados -> datavalidade, QueryManager::$tipo_data, $this -> emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');
        $this->setFieldAndValueWhereCondition("codcertificado", $dados->codcertificado);

        $this->update($this->getPreparedUpdateStatement());

        return $this->getObjetoDados();
    }

    public function alterByImportation(CertificadosVO $dados)
    {

        //$dados->descricao = TrataCaracteres::caracteresParaBanco($dados->descricao);

        $this->setTable($this->getSchema("certificados"));
        $this->setFieldAndValue("path", $dados->path, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("certname", $dados->certname, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("datavalidade", $dados->datavalidade, QueryManager::$tipo_data, $this->emptyRec);
        //$this -> setFieldAndValue("inativar", $dados -> inativar, QueryManager::$tipo_bool, $this -> emptyRec);
        //$this -> setFieldAndValue("reciclar", 'false');
        $this->setFieldAndValueWhereCondition("codcertificado", $dados->codcertificado);

        $this->update($this->getPreparedUpdateStatement());

        return $this->getObjetoDados();
    }

    public function deletarDadosAMF(CertificadosVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("certificados")}
								  WHERE codcertificado = {$dados->codcertificado} ");

        return $obQuery->getObjetoDados();

    }

    public function getExtractCertInServer(CertificadosVO $dados)
    {

        if (empty($dados->codloja)) {
            throw new SequenceException("nao foi informado codigo da loja");
        }

        $lojasVO = new LojasVO();
        $lojasVO->codloja = $dados->codloja;

        $lojas = new Lojas();
        $lojas->listarDadosAMF($lojasVO);

        if (empty($lojas->getItem(0, "cnpj"))) {
            throw new SequenceException("CNPJ nao encontra do na loja:" . $lojas->getItem(0, "razao"));
        }

        $cnpj = $this->utils->cleanTexts($lojas->getItem(0, "cnpj"));

        $path_cert = $dados->path . DIRECTORY_SEPARATOR . $dados->certname;

        //throw new SequenceException($path_cert);

        $pfx = file_get_contents($path_cert);

        try {

            $cert = Certificate::readPfx($pfx, $dados->pin);

            if ($cert->isExpired()) {
                throw new SequenceException("Certificado VENCIDO! Não é possivel mais usá-lo");
            }

            if ($cnpj != $this->utils->cleanTexts($cert->getCnpj())) {
                throw new SequenceException("CNPJ do certificado de {$cert->getCompanyName()} diverge do cadastro no Sequence Web.");
            }

        } catch (\Exception $e) {
            //aqui você trata a exceção
            throw new SequenceException($e->getMessage());
        }

        //if ($this->oCertificate->priKey == '') {

        //tentar carregar novo certificado
        // if ($this->atualizaCertificado($dados->path . DIRECTORY_SEPARATOR . $dados->certname, $dados->pin)) {

        $certificadosVO = new CertificadosVO();
        $certificadosVO->codcertificado = $dados->codcertificado;
        $certificadosVO->datavalidade = $cert->getValidTo()->format("Y-m-d");
        $certificadosVO->certname = $dados->certname;
        $certificadosVO->path = $dados->path;

        //$this -> emptyRec = false;

        $this->alterByImportation($certificadosVO);

        //throw new SequenceException("Certificado importado, valido até: " . date("d-m-Y", $this->oCertificate->expireTimestamp));

        //  }
        // if ($this->oCertificate->expireTimestamp == 0) {
        //     $msg = 'Não existe certificado válido disponível. Atualize o Certificado.';
        //     throw new Exception\RuntimeException($msg);
        // }
        //}

    }

    // public function atualizaCertificado($certpfx = '', $senha = '')
    // {
    //     if ($certpfx == '' && $senha != '') {
    //         return false;
    //     }
    //     if (is_file($certpfx)) {
    //         $this->oCertificate->loadPfxFile($certpfx, $senha);
    //         return true;
    //     }
    //     $this->oCertificate->loadPfx($certpfx, $senha);

    // }

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNew(CertificadosVO $dados) {
        if (empty($dados->codcertificado)) {
            $dados->codcertificado = $this->inserirDadosAMF()->proximocodigo;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("descricao", "codcertificado"));

        $this->alterarDadosAMF($dados);

        return $dados->codcertificado;

    }

    public function excluir(CertificadosVO $dados) {
        $dados->mandatoryProp(array("codcertificado"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("certificados")} WHERE codcertificado = {$dados->codcertificado} ");
    }

    public function toggleInativar(CertificadosVO $dados) {
        $dados->mandatoryProp(["codcertificado", "inativar"]);
        
        $this->forceFieldsEmpty();
        
        $this->setTable($this->getSchema("certificados"));
        
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codcertificado", $dados->codcertificado, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());
        
        return $dados;
    }

    public function countData(CertificadosVO $dados = null) {
        $this->sql = "SELECT count(codcertificado) FROM {$this->getSchema("certificados")} WHERE 1=1 ";

        if (!empty($dados->id)) {
            $this->sql .= " AND codcertificado = {$dados->id} ";
        }

        if (!empty($dados->codcertificado)) {
            $this->sql .= " AND codcertificado = {$dados->codcertificado} ";
        }

        if (!empty($dados->codloja)) {
            $this->sql .= " AND c.codloja = {$dados->codloja} ";
        }

        if (!empty($dados->descricao)) {
            $this->sql .= " AND descricao ILIKE '%{$dados->descricao}%' ";
        }

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

}
