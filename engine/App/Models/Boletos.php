<?php

class Boletos extends ADAO
{

    // TIPO MULTA
    const TIPO_MULTA_SEM = 1;
    const TIPO_MULTA_FIXO = 2;
    const TIPO_MULTA_PERCENTUAL = 3;

    // TIPO MORA
    const TIPO_MORA_VALORDIA = 1;
    const TIPO_MORA_TAXAMENSAL = 2;
    const TIPO_MORA_ISENTO = 3;
    const TIPO_MORA_CONTROLEBANCO = 4;

    public function alterarDadosAMF(BoletosVO $dados)
    {

        try {
            $obQuery = new QueryManager();

            $sql = " SELECT * FROM dadosbancarios WHERE coddadobancario = {$dados->titulos[0]->coddadobancario} ";

            $obQuery->selectDados($sql);

            $arrDadosBancario = array();
            $arrDadosBancario = $obQuery->getObjetoDados();

            $dadosBancariosVO = new DadosBancariosVO();
            $dadosBancariosVO->carteira = $arrDadosBancario[0]->carteira;
            $dadosBancariosVO->agencia = $arrDadosBancario[0]->agencia;
            $dadosBancariosVO->dvagencia = $arrDadosBancario[0]->dvagencia;
            $dadosBancariosVO->numeroconta = $arrDadosBancario[0]->numeroconta;
            $dadosBancariosVO->dv = $arrDadosBancario[0]->dv;

            if (empty($dadosBancariosVO->carteira)) {
                throw new SequenceException("N�o foi informado carteira nos dados banc�rios para gerar o boleto.");
            }

            $contasReceber = new ContasReceber();

            for ($i = 0; $i < getCounter($dados->titulos); $i++) {

                $contasReceberVO = new ContasReceberVO();
                $contasReceberVO->coddadobancario = $dados->titulos[$i]->coddadobancario;
                $contasReceberVO->codcontareceber = $dados->titulos[$i]->codcontareceber;
                $contasReceberVO->codloja = $dados->titulos[$i]->codloja;
                $contasReceberVO->documento = $dados->titulos[$i]->documento;

                $contasReceberVO->nossonumero = $this->geraNossoNumeroItau($contasReceberVO, $dadosBancariosVO);

                $contasReceberVO->codigodigitavel = $this->geraCodigoDigitavelItau($contasReceberVO);
                $contasReceberVO->codigobarras = $this->geraCodigoBarrasItau($contasReceberVO);

                $contasReceber->alterarTitulosBoletos($contasReceberVO);
            }

            return $obQuery->getObjetoDados();
        } catch (SequenceException $ee) {
            return array("Exception" => $ee->getMessage());
        }
    }

    public function geraNossoNumeroItau(ContasReceberVO $dados, DadosBancariosVO $dadosBancariosVO)
    {

        // AG / CONTA = 0057 / 12345-7    CART / NN�  =  110 / 12345678-?
        if (empty($dadosBancariosVO->agencia)) {
            throw new SequenceException("N�o foi informado n�mero de ag�ncia nos dados banc�rios para gerar o boleto.");
        }

        if (empty($dadosBancariosVO->numeroconta)) {
            throw new SequenceException("N�o foi informado n�mero de conta nos dados banc�rios para gerar o boleto.");
        }

        if (empty($dadosBancariosVO->carteira)) {
            throw new SequenceException("N�o foi informado carteira nos dados banc�rios para gerar o boleto.");
        }

        if (empty($dadosBancariosVO->dvagencia)) {
            throw new SequenceException("N�o foi informado d�gito verificador da ag�ncia nos dados banc�rios para gerar o boleto.");
        }

        if (empty($dados->documento)) {
            throw new SequenceException("N�o foi informado N�MERO DO DOCUMENTO/NOTA para gerar o boleto.");
        }

        $somaInt = 0;
        $concatNum = "";
        $baseMultplicador = 1;

        $dados->nossonumero = str_pad($dadosBancariosVO->agencia . $dadosBancariosVO->dvagencia, 4, "0", STR_PAD_LEFT) .
        str_pad($dadosBancariosVO->numeroconta, 4, "0", STR_PAD_LEFT) .
        str_pad($dadosBancariosVO->carteira, 3, "0", STR_PAD_LEFT) .
        str_pad($dados->documento, 4, "0", STR_PAD_LEFT);

        $arr = str_split($dados->nossonumero);

        for ($i = 0; $i < getCounter($arr); $i++) {
            $concatNum .= (String) ($arr[$i] * $baseMultplicador);
            $baseMultplicador = ($baseMultplicador == 2 ? 1 : 2);
        }

        $arr = str_split($concatNum);
        foreach ($arr as $key => $numchar) {
            $somaInt += $numchar;
        }

        return $dadosBancariosVO->carteira . "/" . str_pad($dados->codloja . $dados->documento, 8, "0", STR_PAD_LEFT) . "-" . (10 - ($somaInt % 10));
    }

    public function geraCodigoBarrasItau(ContasReceberVO $dados)
    {

        $codigo = "3419166700000123451101234567880057123457000";

        $arrChar = str_split($codigo);

        $soma = 0;
        $baseMultiplicar = 2;
        $baseMax = 9;

        for ($i = getCounter($arrChar); $i > 0; $i--) {

            $soma += ($arrChar[$i - 1] * $baseMultiplicar);

            if ($baseMultiplicar == $baseMax) {
                $baseMultiplicar = 2;
            } else {
                $baseMultiplicar++;
            }
        }
        $dac = (11 - ($soma % 11));
        $codigo = substr($codigo, 0, 4) . $dac . substr($codigo, 4, 39);

        if (strlen($codigo) != 44) {
            echo "Nao foi obtido 44 digitos, entre em contato com o suporte do sistema.";
            exit();
        }
        //exit();
        return $codigo;

    }

    public function geraCodigoDigitavelItau(ContasReceberVO $dados)
    {

        $codigoDigitavel = "3419166700000123451101234567880057123457000";

        if (strlen($codigoDigitavel) != 43) {
            echo "O codigo deve ter 43 digitos.";
            exit();
        }

        $posicao1 = substr($codigoDigitavel, 0, 11);
        $posicao2 = substr($codigoDigitavel, 11, 11);
        $posicao3 = substr($codigoDigitavel, 22, 11);
        $posicao5 = substr($codigoDigitavel, 33, strlen($codigoDigitavel));

        $codigoDigitavel = $this->getPosicao($posicao1, 2) . $this->getPosicao($posicao2, 1) . $this->getPosicao($posicao3, 1) .
        $this->getDac($codigoDigitavel) . $posicao5;

        if (strlen($codigoDigitavel) != 47) {
            echo "O codigo deve ter 47 digitos.";
            exit();
        }

        return $codigoDigitavel;
    }

    private function getDac($codigo)
    {

        $arrChar = str_split($codigo);

        $soma = 0;
        $baseMultiplicar = 2;
        $baseMax = 2;

        for ($i = getCounter($arrChar); $i > 0; $i--) {

            $soma += ($arrChar[$i - 1] * $baseMultiplicar);

            if ($baseMultiplicar == $baseMax) {
                $baseMultiplicar = 1;
            } else {
                $baseMultiplicar = 2;
            }
        }
        return (10 - ($soma % 10));
    }

    private function getPosicao($value, $baseMultplicador)
    {

        $somaInt = 0;
        $concatNum = "";

        $arr = str_split($value);

        for ($i = 0; $i < getCounter($arr); $i++) {
            $concatNum .= (String) ($arr[$i] * $baseMultplicador);
            $baseMultplicador = ($baseMultplicador == 2 ? 1 : 2);
        }

        $arr = str_split($concatNum);
        foreach ($arr as $key => $numchar) {
            $somaInt += $numchar;
        }

        return $value . (10 - ($somaInt % 10));
    }
    // Relatório de boletos
    //
    public function listToReport(BoletosFilterVO $dados)
    {
        $this->sql = " SELECT b.codboleto as id,
        (SELECT razao FROM {$this->getSchema('lojas')} WHERE codloja = b.codloja LIMIT 1) AS loja,
        (SELECT descricao FROM {$this->getSchema('bancos')} WHERE codbanco = b.codbanco LIMIT 1) AS banco,
        (SELECT nome FROM {$this->getSchema('cadastros')} WHERE codcadastro = b.codcadastro LIMIT 1) AS cadastro,
        b.*
        FROM {$this->getSchema('boletos')} b
        WHERE 1=1 ";

        if (!empty($dados->id)) {
            $this->sql .= " AND b.codboleto = {$dados->id} ";
        }

        if (!empty($dados->codboleto)) {
            $this->sql .= " AND b.codboleto = {$dados->codboleto} ";
        }

        if (!empty($dados->codloja)) {
            $this->sql .= " AND b.codloja = {$dados->codloja} ";
        }

        if (!empty($dados->codbanco)) {
            $this->sql .= " AND b.codbanco = {$dados->codbanco} ";
        }

        if (!empty($dados->codcadastro)) {
            $this->sql .= " AND b.codcadastro = {$dados->codcadastro} ";
        }

        if (!empty($dados->datageracaoinicial)) {
            $this->sql .= " AND b.datageracao >= '{$dados->datageracaoinicial}' ";
        }

        if (!empty($dados->datageracaofinal)) {
            $this->sql .= " AND b.datageracao <= '{$dados->datageracaofinal}' ";
        }

        if (!empty($dados->datavencimentoinicial)) {
            $this->sql .= " AND b.datavencimento >= '{$dados->datavencimentoinicial}' ";
        }

        if (!empty($dados->datavencimentofinal)) {
            $this->sql .= " AND b.datavencimento <= '{$dados->datavencimentofinal}' ";
        }

        if (!empty($dados->datapagamentoinicial)) {
            $this->sql .= " AND b.datapagamento >= '{$dados->datapagamentoinicial}' ";
        }

        if (!empty($dados->datapagamentofinal)) {
            $this->sql .= " AND b.datapagamento <= '{$dados->datapagamentofinal}' ";
        }

        if (isset($dados->ordem) && getCounter($dados->ordem) > 0) {
            $this->sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $this->sql .= " ORDER BY b.datageracao DESC";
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
    //
    // MÉTODOS SEQUENCE ANGULAR
    public function listarDadosAMF(BoletosFilterVO $dados = null)
    {
        $this->sql = " SELECT b.codboleto as id,
                        (SELECT razao FROM {$this->getSchema('lojas')} WHERE codloja = b.codloja LIMIT 1) AS loja,
                        (SELECT descricao FROM {$this->getSchema('bancos')} WHERE codbanco = b.codbanco LIMIT 1) AS banco,
                        (SELECT nome FROM {$this->getSchema('cadastros')} WHERE codcadastro = b.codcadastro LIMIT 1) AS cadastro,
                        b.*
                        FROM {$this->getSchema('boletos')} b
                        WHERE 1=1 ";

        if (!empty($dados->id)) {
            $this->sql .= " AND b.codboleto = {$dados->id} ";
        }

        if (!empty($dados->codboleto)) {
            $this->sql .= " AND b.codboleto = {$dados->codboleto} ";
        }

        if (!empty($dados->codloja)) {
            $this->sql .= " AND b.codloja = {$dados->codloja} ";
        }

        if (!empty($dados->codbanco)) {
            $this->sql .= " AND b.codbanco = {$dados->codbanco} ";
        }

        if (!empty($dados->codcadastro)) {
            $this->sql .= " AND b.codcadastro = {$dados->codcadastro} ";
        }

        if (!empty($dados->datageracaoinicial)) {
            $this->sql .= " AND b.datageracao >= '{$dados->datageracaoinicial}' ";
        }

        if (!empty($dados->datageracaofinal)) {
            $this->sql .= " AND b.datageracao <= '{$dados->datageracaofinal}' ";
        }

        if (!empty($dados->datavencimentoinicial)) {
            $this->sql .= " AND b.datavencimento >= '{$dados->datavencimentoinicial}' ";
        }

        if (!empty($dados->datavencimentofinal)) {
            $this->sql .= " AND b.datavencimento <= '{$dados->datavencimentofinal}' ";
        }

        if (!empty($dados->datapagamentoinicial)) {
            $this->sql .= " AND b.datapagamento >= '{$dados->datapagamentoinicial}' ";
        }

        if (!empty($dados->datapagamentofinal)) {
            $this->sql .= " AND b.datapagamento <= '{$dados->datapagamentofinal}' ";
        }

        if (isset($dados->ordem) && getCounter($dados->ordem) > 0) {
            $this->sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $this->sql .= " ORDER BY b.datageracao DESC";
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

    public function inserirDadosAMF(BoletosVO $dados = null)
    {
        $obQuery = new QueryManager();
        $obQuery->setSqlVerificaRegistroPerdido(" SELECT MIN(codboleto) AS proximocodigo FROM {$obQuery->getSchema('boletos')} i WHERE i.codbanco is null ");
        $obQuery->setSqlGeraProximoCodigo(" INSERT INTO  {$obQuery->getSchema('boletos')}(codboleto, codbanco) VALUES (null,null) ");
        $obQuery->setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(codboleto),0)) AS proximocodigo FROM {$obQuery->getSchema('boletos')} ");
        return $obQuery->getCodigoRegistro();
    }

    public function alterarDados(BoletosVO $dados = null)
    {
        $this->setTable($this->getSchema("boletos"));

        $this->setFieldAndValue("codloja", $dados->codloja, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codbanco", $dados->codbanco, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codcadastro", $dados->codcadastro, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("datageracao", $dados->datageracao, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("horageracao", $dados->horageracao, QueryManager::$tipo_data, $this->emptyRec);

        $this->setFieldAndValue("codgatewaypagamento", $dados->codgatewaypagamento, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("valorboleto", $dados->valorboleto, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("seunumero", $dados->seunumero, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("datavencimento", $dados->datavencimento, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("quantidadediascancelamento", $dados->quantidadediascancelamento, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("mensagem", $dados->mensagem, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("tipomulta", $dados->tipomulta, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("percmulta", $dados->percmulta, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("valormulta", $dados->valormulta, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("tipomora", $dados->tipomora, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("percmora", $dados->percmora, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("valormora", $dados->valormora, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("nossonumero", $dados->nossonumero, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("codigobarras", $dados->codigobarras, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("linhadigitavel", $dados->linhadigitavel, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("datapagamento", $dados->datapagamento, QueryManager::$tipo_data, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codboleto", $dados->codboleto, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $this->getObjetoDados();
    }

    public function insertNew(BoletosVO $dados)
    {
        $isInsert = false;

        if (empty($dados->codboleto)) {
            $isInsert = true;
            $dados->codboleto = $this->inserirDadosAMF()->proximocodigo;
        }

        $dados->mandatoryProp(["codloja", "codbanco", "codcadastro", "codboleto"]);

        if (empty($dados->datageracao)) {
            $dados->datageracao = $this->getCurrentDate();
        }

        if (empty($dados->horageracao)) {
            $dados->horageracao = $this->getCurrentTime();
        }

        $this->alterarDados($dados);

        if ($isInsert) {
            $relacao = new RelacaoBoletosContasReceber();
            $relacao->inserirDadosAMF($dados);
        }

        return $dados->codboleto;

    }

    public function excluir(BoletosVO $dados)
    {
        $dados->mandatoryProp(["codboleto"]);

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("boletos")} WHERE codboleto = {$dados->codboleto} AND nossonumero IS NULL ");
    }

    public function toggleInativar(BoletosVO $dados)
    {
        $dados->mandatoryProp(["codboleto", "inativar"]);

        $this->forceFieldsEmpty();

        $this->setTable($this->getSchema("boletos"));

        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codboleto", $dados->codboleto, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $dados;
    }

    public function countData(BoletosFilterVO $dados = null)
    {
        $this->sql = " SELECT count(codboleto), sum(valorboleto) AS valorboletototal FROM {$this->getSchema("boletos")} WHERE 1=1 ";

        if (!empty($dados->id)) {
            $this->sql .= " AND codboleto = {$dados->id} ";
        }

        if (!empty($dados->codboleto)) {
            $this->sql .= " AND codboleto = {$dados->codboleto} ";
        }

        if (!empty($dados->codloja)) {
            $this->sql .= " AND codloja = {$dados->codloja} ";
        }

        if (!empty($dados->codbanco)) {
            $this->sql .= " AND codbanco = {$dados->codbanco} ";
        }

        if (!empty($dados->codcadastro)) {
            $this->sql .= " AND codcadastro = {$dados->codcadastro} ";
        }

        if (!empty($dados->datageracaoinicial)) {
            $this->sql .= " AND datageracao >= '{$dados->datageracaoinicial}' ";
        }

        if (!empty($dados->datageracaofinal)) {
            $this->sql .= " AND datageracao <= '{$dados->datageracaofinal}' ";
        }

        if (!empty($dados->datavencimentoinicial)) {
            $this->sql .= " AND datavencimento >= '{$dados->datavencimentoinicial}' ";
        }

        if (!empty($dados->datavencimentofinal)) {
            $this->sql .= " AND datavencimento <= '{$dados->datavencimentofinal}' ";
        }

        if (!empty($dados->datapagamentoinicial)) {
            $this->sql .= " AND datapagamento >= '{$dados->datapagamentoinicial}' ";
        }

        if (!empty($dados->datapagamentofinal)) {
            $this->sql .= " AND datapagamento <= '{$dados->datapagamentofinal}' ";
        }

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

}
