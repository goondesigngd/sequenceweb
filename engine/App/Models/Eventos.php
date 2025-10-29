<?php

class Eventos extends ADAO
{

    public function listarDadosAMF(EventosVO $dados = null)
    {

        $this->sql = " SELECT
					e.codevento AS id, 
                    e.*
					FROM {$this->getSchema("eventos")}  e
					WHERE e.reciclar = false ";

        if (!empty($dados->codevento)) {
            $this->sql .= " AND e.codevento = {$dados->codevento} ";
        }

        if (!empty($dados->titulo)) {
            $this->sql .= " AND e.titulo ILIKE '%{$dados->titulo}%' ";
        }

        if (!empty($dados->datainicio)) {
            $this->sql .= " AND e.datainicio >= '{$dados->datainicio}' ";
        }

        if (!empty($dados->datatermino)) {
            $this->sql .= " AND e.datatermino <= '{$dados->datatermino}' ";
        }

        // Inativos
        if (isset($dados->inativar)) {
            if ($this->getBoolean($dados->inativar)) {
                $this->sql .= " AND e.inativar = true ";
            } else {
                $this->sql .= " AND e.inativar = false ";
            }
        }

        if (isset($dados->ordem) && getCounter($dados->ordem) > 0) {
            $this->sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $this->sql .= " ORDER BY titulo ASC";
        }

        //dd($this->sql);

        if (!empty($dados->limite)) {
            $this->sql .= " LIMIT {$dados->limite}";
        }

        if (!empty($dados->offset)) {
            $this->sql .= " OFFSET {$dados->offset}";
        }

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function listToServices(EventosVO $dados = null)
    {

        $this->sql = " SELECT
                    e.codevento AS id, 
					e.*
					FROM {$this->getSchema("eventos")}  e
					WHERE e.reciclar = false
                    AND e.inativar = false";

        if (!empty($dados->codevento)) {
            $this->sql .= " AND e.codevento = {$dados->codevento} ";
            $this->lock = false;
        }

        if (!empty($dados->hash)) {
            $this->sql .= " AND e.hash = '{$dados->hash}' ";
            $this->lock = false;
        }

        if (!empty($dados->codtabelagenerica)) {
            $this->sql .= " AND e.codtabelagenerica = {$dados->codtabelagenerica} ";
            $this->lock = false;
        }

        // Inicio
        if (!empty($dados->datainiciocredenciamento)) {
            $this->sql .= " AND ( datainiciocredenciamento <= cast('{$dados->datainiciocredenciamento}' as date ) or datainiciocredenciamento is null)";
            $this->lock = false;
        }

        // Término
        if (!empty($dados->dataterminocredenciamento)) {
            $this->sql .= " AND ( dataterminocredenciamento  >= cast('{$dados->dataterminocredenciamento}' as date ) or dataterminocredenciamento is null)";
            $this->lock = false;
        }

        $this->sql .= " ORDER BY codevento DESC ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(EventosVO $dados = null)
    {
        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido("SELECT MIN(codevento) AS codevento
												FROM {$obQuery->getSchema("eventos")} p
												WHERE p.codloja is null
												AND p.reciclar = true ");

        $obQuery->setTable($obQuery->getSchema("eventos"));
        $obQuery->setFieldAndValue("hash", $this->compositeToken());
        $obQuery->setFieldAndValue("titulo", null);
        $obQuery->setReturningFields(array("codevento"));

        return $obQuery->getNewCodeByInsert($obQuery->getPreparedInsertStatement());
    }

    public function alterarDadosAMF(EventosVO $dados)
    {

        $obQuery = new QueryManager();

        $dados->titulo = TrataCaracteres::caracteresParaBanco($dados->titulo);
        //$dados -> texto = TrataCaracteres::caracteresParaBanco($dados -> texto);
        $dados->textotermo = TrataCaracteres::caracteresParaBanco($dados->textotermo);
        $dados->emailnotificacao = TrataCaracteres::caracteresParaBanco($dados->emailnotificacao);

        $obQuery->setTable($obQuery->getSchema("eventos"));
        $obQuery->setFieldAndValue("codloja", $dados->codloja, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("codtabelagenerica", $dados->codtabelagenerica, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("campochave", $dados->campochave, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("titulo", $dados->titulo, QueryManager::$tipo_char);
        $obQuery->setFieldAndValue("texto", $dados->texto, QueryManager::$tipo_char);
        $obQuery->setFieldAndValue("datainicio", $dados->datainicio, QueryManager::$tipo_data);
        $obQuery->setFieldAndValue("horainicio", $dados->horainicio, QueryManager::$tipo_time);
        $obQuery->setFieldAndValue("datatermino", $dados->datatermino, QueryManager::$tipo_data);
        $obQuery->setFieldAndValue("horatermino", $dados->horatermino, QueryManager::$tipo_time);
        $obQuery->setFieldAndValue("datainiciocredenciamento", $dados->datainiciocredenciamento, QueryManager::$tipo_data);
        $obQuery->setFieldAndValue("dataterminocredenciamento", $dados->dataterminocredenciamento, QueryManager::$tipo_data);
        $obQuery->setFieldAndValue("emailnotificacao", $dados->emailnotificacao, QueryManager::$tipo_char);

        if ($dados->enviaemail) {
            $obQuery->setFieldAndValue("enviaemail", $dados->enviaemail, QueryManager::$tipo_char);
        }

        $obQuery->setFieldAndValue("youtube", $dados->youtube, QueryManager::$tipo_char);
        $obQuery->setFieldAndValue("textotermo", $dados->textotermo, QueryManager::$tipo_char);

        if ($dados->aceitartermo) {
            $obQuery->setFieldAndValue("aceitartermo", $dados->aceitartermo, QueryManager::$tipo_bool);
        }

        $obQuery->setFieldAndValue("redirect", $dados->redirect, QueryManager::$tipo_char);

        //dados complementares
        if ($dados->marcarecaptcha) {
            $obQuery->setFieldAndValue("marcarecaptcha", $dados->marcarecaptcha, QueryManager::$tipo_bool);
        }

        $obQuery->setFieldAndValue("coderecaptcha", $dados->coderecaptcha, QueryManager::$tipo_char);
        $obQuery->setFieldAndValue("codpagina", $dados->codpagina, QueryManager::$tipo_number);

        $obQuery->setFieldAndValue("camposemails", $dados->camposemails, QueryManager::$tipo_char);
        $obQuery->setFieldAndValue("camposgenericosemailsnews", $dados->camposgenericosemailsnews, QueryManager::$tipo_char);
        $obQuery->setFieldAndValue("campogenericonome", $dados->campogenericonome, QueryManager::$tipo_char);

        // gateway pagamentos
        $obQuery->setFieldAndValue("gateway", $dados->gateway, QueryManager::$tipo_char);
        $obQuery->setFieldAndValue("redirecionapospagamento", $dados->redirecionapospagamento, QueryManager::$tipo_char);

        $obQuery->setFieldAndValue("mailvendedor", $dados->mailvendedor, QueryManager::$tipo_char);
        $obQuery->setFieldAndValue("tokenvendedor", $dados->tokenvendedor, QueryManager::$tipo_char);

        $obQuery->setFieldAndValue("campogenericoemailcomp", $dados->campogenericoemailcomp, QueryManager::$tipo_char);
        $obQuery->setFieldAndValue("campogenericonomecomp", $dados->campogenericonomecomp, QueryManager::$tipo_char);
        $obQuery->setFieldAndValue("campogenericodoccomp", $dados->campogenericodoccomp, QueryManager::$tipo_char);
        $obQuery->setFieldAndValue("campogenericofonecomp", $dados->campogenericofonecomp, QueryManager::$tipo_char);
        $obQuery->setFieldAndValue("campogenericoendcomp", $dados->campogenericoendcomp, QueryManager::$tipo_char);
        $obQuery->setFieldAndValue("campogenericonumendcomp", $dados->campogenericonumendcomp, QueryManager::$tipo_char);
        $obQuery->setFieldAndValue("campogenericocomplemcomp", $dados->campogenericocomplemcomp, QueryManager::$tipo_char);
        $obQuery->setFieldAndValue("campogenericocepcomp", $dados->campogenericocepcomp, QueryManager::$tipo_char);
        $obQuery->setFieldAndValue("campogenericobairrocomp", $dados->campogenericobairrocomp, QueryManager::$tipo_char);
        $obQuery->setFieldAndValue("camposgenericoscidadecomp", $dados->camposgenericoscidadecomp, QueryManager::$tipo_char);
        $obQuery->setFieldAndValue("campogenericoestadocomp", $dados->campogenericoestadocomp, QueryManager::$tipo_char);
        $obQuery->setFieldAndValue("campogenericopaiscomp", $dados->campogenericopaiscomp, QueryManager::$tipo_char);
        $obQuery->setFieldAndValue("camposgenericosvalores", $dados->camposgenericosvalores, QueryManager::$tipo_char);

        $obQuery->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool);
        $obQuery->setFieldAndValue("reciclar", 'false');

        $obQuery->setFieldAndValueWhereCondition("codevento", $dados->codevento);

        $obQuery->updateDados($obQuery->getPreparedUpdateStatement());

        return $obQuery->getObjetoDados();
    }

    public function deletarDadosAMF(EventosVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("eventos")}
            					  WHERE codevento = {$dados->codevento}  ");

        return $obQuery->getObjetoDados();

    }

    public function insertNew(EventosVO $dados)
    {
        if (empty($dados->codevento)) {
            $dados->codevento = $this->inserirDadosAMF()->codevento;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("codevento", "codloja", "titulo", "datainicio", "horainicio", "datatermino", "horatermino"));

        $this->alterarDadosAMF($dados);

        return $dados->codevento;

    }

    public function excluir(EventosVO $dados)
    {
        $dados->mandatoryProp(array("codevento"));

        $obQuery = new QueryManager();

        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("eventos")}
									WHERE codevento = {$dados->codevento} ");
    }

    public function toggleInativar(EventosVO $dados)
    {
        $dados->mandatoryProp(["codevento", "inativar"]);

        $this->forceFieldsEmpty();

        $this->setTable($this->getSchema("eventos"));

        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codevento", $dados->codevento, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $dados;
    }

    public function countData(EventosVO $dados = null)
    {
        $this->sql = " SELECT count(e.codevento) FROM {$this->getSchema("eventos")} e WHERE e.reciclar = false ";

        if (!empty($dados->codevento)) {
            $this->sql .= " AND e.codevento = {$dados->codevento} ";
        }

        if (!empty($dados->titulo)) {
            $this->sql .= " AND e.titulo ILIKE '%{$dados->titulo}%' ";
        }

        if (!empty($dados->datainicio)) {
            $this->sql .= " AND e.datainicio >= '{$dados->datainicio}' ";
        }

        if (!empty($dados->datatermino)) {
            $this->sql .= " AND e.datatermino <= '{$dados->datatermino}' ";
        }

        // Inativos
        if (isset($dados->inativar)) {
            if ($this->getBoolean($dados->inativar)) {
                $this->sql .= " AND e.inativar = true ";
            } else {
                $this->sql .= " AND e.inativar = false ";
            }
        }

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function voucherGenerate(EventosVO $dados)
    {

        $dados->mandatoryProp(array("codevento"));

        $eventos = new Eventos();
        $eventos->listToServices($dados);

        if ($eventos->countResults == 0) {
            throw new SequenceException("Evento não localizado");
        }

        //$this->mandatoryProp($eventos->result[0], array("campogenericoemailcomp", "campogenericonomecomp", "campogenericodoccomp"));

        //$this->addMeta("title", "Voucher Evento " . $eventos->get('titulo'));

        $tabelasGenericasVO = new TabelasGenericasVO();
        $tabelasGenericasVO->codtabelagenerica = $eventos->get('codtabelagenerica');

        $tabelasGenericasLastEvents = new TabelasGenericas();
        $tabelasGenericasLastEvents->getGenericDataFromEvent($tabelasGenericasVO, $eventos->get('codevento'), $this->getVariableByGet('r', false));

        if ($tabelasGenericasLastEvents->countResults == 0) {
            throw new SequenceException("Incrição nao encontrada");
        }

        $lojasVO = new LojasVO();
        $lojasVO->codloja = $eventos->queryManager->getRowByKey("lojas", "codlojafoca", $eventos->getCodEmpresa())->get("codloja");

        //dd($lojasVO);

        $lojas = new Lojas();
        $lojas->listToServices($lojasVO);

        try {

            if ($eventos->countResults == 0) {
                throw new SequenceException("Evento não localizado");
            } else {

                $dados->codevento = $eventos->get("codevento");

                //**** Lista campo chave para consulta
                // check dos campos da tabela generica
                $CamposTabelasGenericasVO = new CamposTabelasGenericasVO();
                $CamposTabelasGenericasVO->codtabelagenerica = $eventos->get("codtabelagenerica");
                //$CamposTabelasGenericasVO -> ocultar = 'f';
                $CamposTabelasGenericasVO->addOrder("ordem");

                $camposTabelasGenericas = new CamposTabelasGenericas();
                $camposTabelasGenericas->listToServices($CamposTabelasGenericasVO);

                $arr_values = array();

                // Entra no laco para concentra os valores do ultimo evento deste participante e aproveitar os dados
                for ($i = 0; $i < getCounter($camposTabelasGenericas->result); $i++) {

                    $field = $camposTabelasGenericas->result[$i]->nome;

                    $arr_values[$field] = isset($tabelasGenericasLastEvents->result[0]->$field) ? $tabelasGenericasLastEvents->result[0]->$field : "";

                }

                $fotosCadastrosVO = new FotosCadastrosVO();
                $fotosCadastrosVO->codevento = $dados->codevento;
                $fotosCadastrosVO->ordem = array("fotocapa" => "ASC", "codfotocadastro" => "DESC");

                $fotosCadastros = new FotosCadastros();
                $fotosCadastros->listToServices($fotosCadastrosVO);

                dd($dados, $fotosCadastros->result);


                $img_organizacao = "";

                if (isset($fotosCadastros->result[0])) {
                    $img_organizacao = get_img($fotosCadastros->result[0]->codfotocadastro);
                }
                $img_apoio = "";
                if (isset($fotosCadastros->result[1])) {
                    $img_apoio = get_img($fotosCadastros->result[1]->codfotocadastro);
                }

                dd($img_organizacao, $img_apoio);

                $arr_dados = array(
                    "logo" => get_logo($eventos->get("codloja")),
                    "ob_result" => (object) $arr_values,
                    "ob_evento" => $eventos->result[0],
                );

                $conf = new ConfiguracaoPagina();
                $conf->setMargemEsquerda(10);
                $conf->setMargemDireita(10);
                $conf->setMargemSuperior(10);
                $conf->setMargemInferior(10);

                $gerador = new GeradorDePdf("Voucher Inscrição");
                $gerador->escreverPagina(view("reports.view-voucher-event", $arr_dados), null, null, $conf);

                return $gerador;

            }

        } catch (SequenceException $e) {

        }

    }

}
