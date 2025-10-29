<?php

class CheckinMercadorias extends ADAO
{

    public function listarDadosAMF(CheckinMercadoriasVO $dados = null)
    {
        $this->sql = " SELECT cm.codcheckinmercadoria as id,
                        (SELECT l.razao FROM {$this->getSchema("lojas")} l WHERE l.codloja = cm.codloja ) AS loja,
                        (SELECT c.nome FROM {$this->getSchema("cadastros")} c WHERE c.codcadastro = cm.codcadastro ) AS cadastro,
                        (SELECT p.descricao FROM {$this->getSchema("produtos")} p WHERE p.codproduto = cm.codproduto ) AS produto,
                        (SELECT te.descricao FROM {$this->getSchema("tiposembalgens")} te WHERE te.codtipoembalagem = cm.codtipoembalagem ) AS embalagem,
                        cm.*
                        FROM {$this->getSchema('checkinmercadorias')} cm WHERE 1=1 ";

        if (!empty($dados->id)) {
            $this->sql .= " AND cm.codcheckinmercadoria = {$dados->id} ";
        }

        if (!empty($dados->codcheckinmercadoria)) {
            $this->sql .= " AND cm.codcheckinmercadoria = {$dados->codcheckinmercadoria} ";
        }

        if (!empty($dados->codloja)) {
            $this->sql .= " AND cm.codloja = {$dados->codloja} ";
        }

        if (!empty($dados->codcadastro)) {
            $this->sql .= " AND cm.codcadastro = {$dados->codcadastro} ";
        }

        if (!empty($dados->codproduto)) {
            $this->sql .= " AND cm.codproduto = {$dados->codproduto} ";
        }

        if (!empty($dados->codtipoembalagem)) {
            $this->sql .= " AND cm.codtipoembalagem = {$dados->codtipoembalagem} ";
        }

        if (!empty($dados->referencia)) {
            $this->sql .= " AND cm.referencia ILIKE '%{$dados->referencia}%' ";
        }

        if (!empty($dados->observacao)) {
            $this->sql .= " AND cm.observacao ILIKE '%{$dados->observacao}%' ";
        }

        // Inativos
        if (isset($dados->inativar)) {
            if ($this->getBoolean($dados->inativar)) {
                $this->sql .= " AND cm.inativar = true ";
            } else {
                $this->sql .= " AND cm.inativar = false ";
            }
        }

        if (isset($dados->ordem) && getCounter($dados->ordem) > 0) {
            $this->sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $this->sql .= " ORDER BY cm.referencia ASC";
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

    public function inserirDadosAMF(CheckinMercadoriasVO $dados = null)
    {
        $obQuery = new QueryManager();
        $obQuery->setSqlVerificaRegistroPerdido(" SELECT MIN(codcheckinmercadoria) AS proximocodigo FROM {$obQuery->getSchema('checkinmercadorias')} i WHERE i.datacadastro is null ");
        $obQuery->setSqlGeraProximoCodigo(" INSERT INTO  {$obQuery->getSchema('checkinmercadorias')}(codcheckinmercadoria, datacadastro) VALUES (null,null) ");
        $obQuery->setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(codcheckinmercadoria),0)) AS proximocodigo FROM {$obQuery->getSchema('checkinmercadorias')} ");
        return $obQuery->getCodigoRegistro();
    }

    public function alterarDadosAMF(CheckinMercadoriasVO $dados)
    {
        $this->setTable($this->getSchema("checkinmercadorias"));

        $this->setFieldAndValue("codloja", $dados->codloja, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codcadastro", $dados->codcadastro, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codproduto", $dados->codproduto, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("datacadastro", $dados->datacadastro, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("observacao", $dados->observacao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("referencia", $dados->referencia, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("peso", $dados->peso, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("quantidade", $dados->quantidade, QueryManager::$tipo_number, $this->emptyRec, true, true);
        $this->setFieldAndValue("unidadesrecebidas", $dados->unidadesrecebidas, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codtipoembalagem", $dados->codtipoembalagem, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codcheckinmercadoria", $dados->codcheckinmercadoria, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $this->getObjetoDados();
    }

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNew(CheckinMercadoriasVO $dados)
    {
        if (empty($dados->codcheckinmercadoria)) {
            $dados->codcheckinmercadoria = $this->inserirDadosAMF()->proximocodigo;
        }

        $dados->mandatoryProp(["codcheckinmercadoria"]);

        $this->alterarDadosAMF($dados);

        return $dados;

    }

    public function excluir(CheckinMercadoriasVO $dados)
    {
        $dados->mandatoryProp(["codcheckinmercadoria"]);

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("checkinmercadorias")} WHERE codcheckinmercadoria = {$dados->codcheckinmercadoria} ");
    }

    public function toggleInativar(PedidoVendasVO $dados)
    {
        $dados->mandatoryProp(["codcheckinmercadoria", "inativar"]);

        $this->forceFieldsEmpty();

        $this->setTable($this->getSchema("checkinmercadorias"));

        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codcheckinmercadoria", $dados->codcheckinmercadoria, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $dados;
    }

    public function countData(CheckinMercadoriasVO $dados = null)
    {
        $this->sql = "SELECT count(codcheckinmercadoria) FROM {$this->getSchema("checkinmercadorias")} cm WHERE 1=1 ";

        if (!empty($dados->id)) {
            $this->sql .= " AND cm.codcheckinmercadoria = {$dados->id} ";
        }

        if (!empty($dados->codcheckinmercadoria)) {
            $this->sql .= " AND cm.codcheckinmercadoria = {$dados->codcheckinmercadoria} ";
        }

        if (!empty($dados->codloja)) {
            $this->sql .= " AND cm.codloja = {$dados->codloja} ";
        }

        if (!empty($dados->codcadastro)) {
            $this->sql .= " AND cm.codcadastro = {$dados->codcadastro} ";
        }

        if (!empty($dados->codproduto)) {
            $this->sql .= " AND cm.codproduto = {$dados->codproduto} ";
        }

        if (!empty($dados->codtipoembalagem)) {
            $this->sql .= " AND cm.codtipoembalagem = {$dados->codtipoembalagem} ";
        }

        if (!empty($dados->referencia)) {
            $this->sql .= " AND cm.referencia ILIKE '%{$dados->referencia}%' ";
        }

        if (!empty($dados->observacao)) {
            $this->sql .= " AND cm.observacao ILIKE '%{$dados->observacao}%' ";
        }

        // Inativos
        if (isset($dados->inativar)) {
            if ($this->getBoolean($dados->inativar)) {
                $this->sql .= " AND cm.inativar = true ";
            } else {
                $this->sql .= " AND cm.inativar = false ";
            }
        }

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function listarDadosApi(CheckinMercadoriasVO $dados)
    {
        $dados->mandatoryProp(["codcadastro", "codloja"]);

        // Seleciona a loja
        $lojasVO = new LojasVO();
        $lojasVO->codloja = $dados->codloja;
        $lojasModel = new Lojas();
        $lojasModel->listarDadosAMF($lojasVO);

        $diasrestantes = $lojasModel->get("periodoarmazenagem") ?? 0;

        $this->sql = " SELECT cm.codcheckinmercadoria as id,
                        (SELECT l.razao FROM {$this->getSchema("lojas")} l WHERE l.codloja = cm.codloja ) AS loja,
                        (SELECT c.nome FROM {$this->getSchema("cadastros")} c WHERE c.codcadastro = cm.codcadastro ) AS cadastro,
                        (SELECT p.descricao FROM {$this->getSchema("produtos")} p WHERE p.codproduto = cm.codproduto ) AS produto,
                        (SELECT te.descricao FROM {$this->getSchema("tiposembalgens")} te WHERE te.codtipoembalagem = cm.codtipoembalagem ) AS embalagem,
                        DATE_PART('day', (cm.datacadastro + INTERVAL '{$diasrestantes} days')::timestamp - (current_date)::timestamp) AS diasrestantes,
                        cm.datacadastro,
                        cm.observacao,
                        cm.referencia,
                        cm.peso,
                        cm.unidadesrecebidas,
                        cm.quantidade,
                        cm.codproduto,
                        cm.codtipoembalagem
                        FROM {$this->getSchema('checkinmercadorias')} cm
                        WHERE cm.inativar = false
                        AND DATE_PART('day', (cm.datacadastro + INTERVAL '{$diasrestantes} days')::timestamp - (current_date)::timestamp) > 0
                        AND cm.quantidade > 0 ";

        if (!empty($dados->id)) {
            $this->sql .= " AND cm.codcheckinmercadoria = {$dados->id} ";
        }

        if (!empty($dados->codcheckinmercadoria)) {
            $this->sql .= " AND cm.codcheckinmercadoria = {$dados->codcheckinmercadoria} ";
        }

        if (!empty($dados->codloja)) {
            $this->sql .= " AND cm.codloja = {$dados->codloja} ";
        }

        if (!empty($dados->codcadastro)) {
            $this->sql .= " AND cm.codcadastro = {$dados->codcadastro} ";
        }

        if (!empty($dados->codproduto)) {
            $this->sql .= " AND cm.codproduto = {$dados->codproduto} ";
        }

        if (!empty($dados->codtipoembalagem)) {
            $this->sql .= " AND cm.codtipoembalagem = {$dados->codtipoembalagem} ";
        }

        if (!empty($dados->referencia)) {
            $this->sql .= " AND cm.referencia ILIKE '%{$dados->referencia}%' ";
        }

        if (!empty($dados->observacao)) {
            $this->sql .= " AND cm.observacao ILIKE '%{$dados->observacao}%' ";
        }

        if (isset($dados->ordem) && getCounter($dados->ordem) > 0) {
            $this->sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $this->sql .= " ORDER BY cm.referencia ASC";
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

    public function countDataToApi(CheckinMercadoriasVO $dados = null)
    {
        $dados->mandatoryProp(["codcadastro"]);

        $this->sql = "SELECT count(cm.codcheckinmercadoria) FROM {$this->getSchema("checkinmercadorias")} cm WHERE cm.inativar = false ";

        if (!empty($dados->id)) {
            $this->sql .= " AND cm.codcheckinmercadoria = {$dados->id} ";
        }

        if (!empty($dados->codcheckinmercadoria)) {
            $this->sql .= " AND cm.codcheckinmercadoria = {$dados->codcheckinmercadoria} ";
        }

        if (!empty($dados->codloja)) {
            $this->sql .= " AND cm.codloja = {$dados->codloja} ";
        }

        if (!empty($dados->codcadastro)) {
            $this->sql .= " AND cm.codcadastro = {$dados->codcadastro} ";
        }

        if (!empty($dados->codproduto)) {
            $this->sql .= " AND cm.codproduto = {$dados->codproduto} ";
        }

        if (!empty($dados->codtipoembalagem)) {
            $this->sql .= " AND cm.codtipoembalagem = {$dados->codtipoembalagem} ";
        }

        if (!empty($dados->referencia)) {
            $this->sql .= " AND cm.referencia ILIKE '%{$dados->referencia}%' ";
        }

        if (!empty($dados->observacao)) {
            $this->sql .= " AND cm.observacao ILIKE '%{$dados->observacao}%' ";
        }

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    // Notificação Novo Cadastro
    public function prepareNotification(CheckinMercadoriasVO $dados)
    {
        $dados->mandatoryProp(array("codcheckinmercadoria", "codloja", "codcadastro"));

        $checkinmercadorias = $this->row("checkinmercadorias", "codcheckinmercadoria", $dados->codcheckinmercadoria);

        $cadastrosVO = new CadastrosVO();
        $cadastrosVO->codcadastro = $checkinmercadorias->get("codcadastro");

        $cadastros = new Cadastros();
        $cadastros->listToServices($cadastrosVO);

        $title = "📦 Check-in de Produto Nº {$checkinmercadorias->get('codcheckinmercadoria')} para {$cadastros->get('nome')}  ";

        if (!empty($checkinmercadorias->get('codloja'))) {
            
            $msg = "Houve uma nova entrada de produto através do check-in de mercadorias, confira abaixo:<br><br>";

            $msg .= "Produto: {$checkinmercadorias->get('observacao')} <br>";
            $msg .= "Referencia: {$checkinmercadorias->get('referencia')}<br>";
            $msg .= "Quantidade: {$checkinmercadorias->get('quantidade')}<br>";
            $msg .= "Peso: {$checkinmercadorias->get('peso')}<br>";
            $msg = nl2br($msg);

            $link = DIRHOME . "/admin/checkin-mercadorias/{$dados->codcheckinmercadoria}";
            $link = 'Clique <a href="' . $link . '"> aqui </a> para ver a mercadoria.';

            $msg .= $link;

            $lojas = $this->row("lojas", "codloja", $checkinmercadorias->get('codloja'));

            $email = "";

            if (!empty($lojas->get("email"))) {
                $email .= $lojas->get("email") . ";";
            }

            // Cria notificação para loja e atendente
            $this->createMailNotification($msg, $title, $email, $checkinmercadorias->get('codloja'));

            // Envio para o cliente
            if (!empty($cadastros->get('codlojacadastro')) && !empty($cadastros->get('usuario'))) {

                // Notificação para acesso ao Painel
                $formasContatosVO = new FormasContatosVO();
                $formasContatosVO->codcadastro = $dados->codcadastro;

                $formasContatos = new FormasContatos();
                $formasContatos->listarDadosAMF($formasContatosVO);

                $email = "";

                for ($iMail = 0; $iMail < $formasContatos->countResults; $iMail++) {

                    $email_contact = "";

                    if (!empty($formasContatos->getItem($iMail, "email"))) {
                        $email_contact = $formasContatos->getItem($iMail, "email");
                    }

                    if (!empty($email_contact)) {

                        if ($this->validaMailPadrao($email_contact)) {
                            $email .= trim(strtolower($email_contact)) . ";";
                            //$email = trim(strtolower($email_contact));
                        }

                    }

                }

                if (!empty($email)) {

                    $msg = "Prezado(a) cliente,<br>Informamos uma nova entrada de mercadoria em nosso estoque.<br><br>";
                    $msg .= "Veja abaixo mais informações sobre o produto:<br><br>";
                    $msg .= "Produto: {$checkinmercadorias->get('observacao')} <br>";
                    $msg .= "Referencia: {$checkinmercadorias->get('referencia')}<br>";
                    $msg .= "Quantidade: {$checkinmercadorias->get('quantidade')}<br>";
                    $msg .= "Peso: {$checkinmercadorias->get('peso')}<br>";
                    $msg = nl2br($msg);

                    //$link_painel = DOMAIN_PAINEL_CLIENTE . "caixas-recebidas";
                    
                    $link_painel = $lojas->get("site");
                    $link_painel = '<a href="' . $link_painel . '">Clique aqui para ver suas mercadorias</a>';
                    $msg .= $link_painel;

                    // Cria notificação para o cliente
                    $this->createMailNotification($msg, $title, $email, $checkinmercadorias->get('codloja'));
                }
            }

        }

    }

    public function listarDadosDashboard(CheckinMercadoriasVO $dados = null)
    {
        $this->sql = "SELECT sum(cm.quantidade) AS estoque FROM {$this->getSchema("checkinmercadorias")} cm WHERE cm.inativar = false ";

        if (!empty($dados->codcadastro)) {
            $this->sql .= " AND cm.codcadastro = {$dados->codcadastro} ";
        }

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function listarDadosDashboardApi(CheckinMercadoriasVO $dados = null)
    {
        $dados->mandatoryProp(["codcadastro"]);

        $this->sql = "SELECT sum(cm.quantidade) AS estoque FROM {$this->getSchema("checkinmercadorias")} cm WHERE cm.inativar = false ";

        if (!empty($dados->id)) {
            $this->sql .= " AND cm.codcheckinmercadoria = {$dados->id} ";
        }

        if (!empty($dados->codcheckinmercadoria)) {
            $this->sql .= " AND cm.codcheckinmercadoria = {$dados->codcheckinmercadoria} ";
        }

        if (!empty($dados->codloja)) {
            $this->sql .= " AND cm.codloja = {$dados->codloja} ";
        }

        if (!empty($dados->codcadastro)) {
            $this->sql .= " AND cm.codcadastro = {$dados->codcadastro} ";
        }

        if (!empty($dados->codproduto)) {
            $this->sql .= " AND cm.codproduto = {$dados->codproduto} ";
        }

        if (!empty($dados->codtipoembalagem)) {
            $this->sql .= " AND cm.codtipoembalagem = {$dados->codtipoembalagem} ";
        }

        if (!empty($dados->referencia)) {
            $this->sql .= " AND cm.referencia ILIKE '%{$dados->referencia}%' ";
        }

        if (!empty($dados->observacao)) {
            $this->sql .= " AND cm.observacao ILIKE '%{$dados->observacao}%' ";
        }

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

}
