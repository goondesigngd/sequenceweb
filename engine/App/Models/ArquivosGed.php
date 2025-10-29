<?php

class ArquivosGed extends ADAO
{

    public function listarDadosAMF(ArquivosGedVO $dados = null)
    {
        $sql = " SELECT ag.codarquivoged as id,
                        c.nome as cliente,
                        (SELECT dg.nome FROM {$this->getSchema("diretoriosged")} dg WHERE dg.coddiretorioged = ag.coddiretorioged ) AS diretorio,
                        (SELECT count(codfile) FROM {$this->getSchema("files")} WHERE ag.codarquivoged = codarquivoged ) AS countfiles,
                        ag.* ". $this->filter($dados);
                        
        if (isset($dados->ordem) && getCounter($dados->ordem) > 0) {
            $sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $sql .= " ORDER BY ag.titulo ASC";
        }

        if (!empty($dados->limite)) {
            $sql .= " LIMIT {$dados->limite}";
        }

        if (!empty($dados->offset)) {
            $sql .= " OFFSET {$dados->offset}";
        }

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function countData(ArquivosGedVO $dados = null)
    {
        $sql = "SELECT count(codarquivoged) " . $this->filter($dados);

        parent::select($sql);

        return parent::getObjetoDados();
    }

    private function filter(ArquivosGedVO $dados = null)
    {

        $sql = " FROM {$this->getSchema('arquivosged')} ag 
                LEFT JOIN {$this->getSchema("cadastros")} c ON c.codcadastro = ag.codcadastro 
                WHERE 1=1 ";

        if (!empty($dados->id)) {
            $sql .= " AND ag.codarquivoged = {$dados->id} ";
        }

        if (!empty($dados->codarquivoged)) {
            $sql .= " AND ag.codarquivoged = {$dados->codarquivoged} ";
        }

        if (!empty($dados->coddiretorioged)) {
            $sql .= " AND ag.coddiretorioged = {$dados->coddiretorioged} ";
        }

        if (!empty($dados->codcadastro)) {
            $sql .= " AND ag.codcadastro = {$dados->codcadastro} ";
        }

        if (!empty($dados->titulo)) {
            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||ag.titulo||' '))
            ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->titulo}'))||'%' ";
        }

        if (!empty($dados->seek)) {
            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||coalesce(ag.titulo,' ')||coalesce(ag.resumo,' ')||coalesce(c.nome,' ')||' '))
            ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->seek}'))||'%' ";
        }

        if (!empty($dados->datacadastroinicial)) {
            $sql .= " AND ag.datacadastro >= '{$dados->datacadastroinicial}' ";
        }

        if (!empty($dados->datacadastrofinal)) {
            $sql .= " AND ag.datacadastro <= '{$dados->datacadastrofinal}' ";
        }

        if (!empty($dados->datavencimentoinicial)) {
            $sql .= " AND ag.datavencimento >= '{$dados->datavencimentoinicial}' ";
        }

        if (!empty($dados->datavencimentofinal)) {
            $sql .= " AND ag.datavencimento <= '{$dados->datavencimentofinal}' ";
        }

        // Inativos
        if (isset($dados->inativar)) {
            if ($this->getBoolean($dados->inativar)) {
                $sql .= " AND ag.inativar = true ";
            } else {
                $sql .= " AND ag.inativar = false ";
            }
        }

        return $sql;

    }

    public function inserirDadosAMF(ArquivosGedVO $dados = null)
    {
        $obQuery = new QueryManager();
        $obQuery->setSqlVerificaRegistroPerdido(" SELECT MIN(codarquivoged) AS proximocodigo FROM {$obQuery->getSchema('arquivosged')} i WHERE i.titulo is null ");
        $obQuery->setSqlGeraProximoCodigo(" INSERT INTO  {$obQuery->getSchema('arquivosged')}(codarquivoged, titulo) VALUES (null,null) ");
        $obQuery->setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(codarquivoged),0)) AS proximocodigo FROM {$obQuery->getSchema('arquivosged')} ");
        return $obQuery->getCodigoRegistro();
    }

    public function alterarDadosAMF(ArquivosGedVO $dados)
    {
        $this->setTable($this->getSchema("arquivosged"));

        $this->setFieldAndValue("coddiretorioged", $dados->coddiretorioged, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codcadastro", $dados->codcadastro, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codloja", $dados->codloja, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("titulo", $dados->titulo, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("resumo", $dados->resumo, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("datacadastro", $dados->datacadastro, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("datavencimento", $dados->datavencimento, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codarquivoged", $dados->codarquivoged, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $this->getObjetoDados();
    }

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNew(ArquivosGedVO $dados)
    {
        if (empty($dados->codarquivoged)) {
            $dados->codarquivoged = $this->inserirDadosAMF()->proximocodigo;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(["titulo", "codarquivoged"]);

        $this->alterarDadosAMF($dados);

        return $dados;

    }

    public function excluir(ArquivosGedVO $dados)
    {
        $dados->mandatoryProp(["codarquivoged"]);

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("arquivosged")} WHERE codarquivoged = {$dados->codarquivoged} ");
    }

    public function toggleInativar(ArquivosGedVO $dados)
    {
        $dados->mandatoryProp(["codarquivoged", "inativar"]);

        $this->forceFieldsEmpty();

        $this->setTable($this->getSchema("arquivosged"));

        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codarquivoged", $dados->codarquivoged, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $dados;
    }



    public function listarDadosApi(ArquivosGedVO $dados)
    {

        $dados->mandatoryProp(["codcadastro"]);

        $sql = " SELECT ag.codarquivoged as id,
                        (SELECT c.nome FROM {$this->getSchema("cadastros")} c WHERE c.codcadastro = ag.codcadastro ) AS cliente,
                        (SELECT dg.nome FROM {$this->getSchema("diretoriosged")} dg WHERE dg.coddiretorioged = ag.coddiretorioged ) AS diretorio,
                        ag.titulo,
                        ag.resumo,
                        ag.datacadastro
                        FROM {$this->getSchema('arquivosged')} ag WHERE ag.inativar = false ";

        if (!empty($dados->codarquivoged)) {
            $sql .= " AND ag.codarquivoged = {$dados->codarquivoged} ";
        }

        if (!empty($dados->coddiretorioged)) {
            $sql .= " AND ag.coddiretorioged = {$dados->coddiretorioged} ";
        }

        if (!empty($dados->codcadastro)) {
            $sql .= " AND ag.codcadastro = {$dados->codcadastro} ";
        }

        if (!empty($dados->titulo)) {
            //$sql .= " AND ag.titulo ILIKE '%{$dados->titulo}%' ";

            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||ag.titulo||' '))
            ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->titulo}'))||'%' ";

        }

        $sql .= " ORDER BY ag.datacadastro DESC, ag.titulo ASC";

        if (!empty($dados->limite)) {
            $sql .= " LIMIT {$dados->limite}";
        }

        if (!empty($dados->offset)) {
            $sql .= " OFFSET {$dados->offset}";
        }

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function countDataToApi(ArquivosGedVO $dados = null)
    {
        $sql = "SELECT count(codarquivoged) FROM {$this->getSchema("arquivosged")} WHERE inativar = false ";

        if (!empty($dados->codarquivoged)) {
            $sql .= " AND codarquivoged = {$dados->codarquivoged} ";
        }

        if (!empty($dados->coddiretorioged)) {
            $sql .= " AND coddiretorioged = {$dados->coddiretorioged} ";
        }

        if (!empty($dados->codcadastro)) {
            $sql .= " AND codcadastro = {$dados->codcadastro} ";
        }

        if (!empty($dados->titulo)) {
            $sql .= " AND titulo ILIKE '%{$dados->titulo}%' ";
        }

        parent::select($sql);

        return parent::getObjetoDados();
    }

    // Notificação Novo Cadastro
    public function prepareNotification(ArquivosGedVO $dados)
    {
        $dados->mandatoryProp(array("codarquivoged", "codloja", "codcadastro"));

        $arquivosged = $this->row("arquivosged", "codarquivoged", $dados->codarquivoged);

        $cadastrosVO = new CadastrosVO();
        $cadastrosVO->codcadastro = $arquivosged->get("codcadastro");

        $cadastros = new Cadastros();
        $cadastros->listToServices($cadastrosVO);

        $title = "📎 Novo documento {$arquivosged->get('titulo')}.";
        //disponibilizado para {$cadastros->get('nome')}

        if ($arquivosged->get('codloja')) {

            $msg = "O documento {$arquivosged->get('titulo')} de {$cadastros->get('nome')} foi incluído no sistema.<br><br>";
            $msg .= "Resumo: {$arquivosged->get('resumo')}<br><br>";
            $msg = nl2br($msg);

            $link = DIRHOME . "/admin/arquivos-ged/{$dados->codarquivoged}";
            $link = 'Clique <a href="' . $link . '"> aqui </a> para ver o documento no ambiente administrativo.';

            $msg .= $link;

            $lojas = $this->row("lojas", "codloja", $arquivosged->get('codloja'));

            $email = "";

            if (!empty($lojas->get("email"))) {
                $email .= $lojas->get("email") . ";";
            }

            // Cria notificação para loja e atendente
            $this->createMailNotification($msg, $title, $email, $arquivosged->get('codloja'));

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

                    $msg = "Prezado(a) {$cadastros->get('nome')}, <br> informamos que o arquivo <strong>{$arquivosged->get('titulo')}</strong>, se encontra disponível em nosso painel de documentos.";
                    //$msg .= "{$arquivosged->get('resumo')}<br><br>";
                    //$msg = nl2br($msg);
                    $msg .= "<br><br>";

                    $msg .= "Para acessa-lo, utilize o link abaixo com seu usuário: {$cadastros->get('usuario')}<br>";

                    $link_painel = DOMAIN_PAINEL_CLIENTE . "documentos";
                    $link_painel = '<a href="' . $link_painel . '">Clique aqui para ver o documento</a>';

                    $msg .= $link_painel;
                    $msg .= "<br><br>";
                    $msg .= "Em caso de dificuldades no acesso, favor, entre em contato conosco através do e-mail: {$lojas->get("email")}.";

                    // Cria notificação para o cliente
                    $this->createMailNotification($msg, $title, $email, $arquivosged->get('codloja'));
                }
            }

        }

    }

    public function listToReportArquivosGed(ArquivosGedFilterVO $dados)
    {
        $sql = "
            SELECT
            ag.codarquivoged,
            (SELECT nome FROM {$this->getSchema("cadastros")} WHERE codcadastro = ag.codcadastro) as proprietario,
            (SELECT nome FROM {$this->getSchema("diretoriosged")} WHERE coddiretorioged = ag.coddiretorioged) as diretorioged,
            ag.titulo,
            ag.datacadastro,
            ag.datavencimento
            FROM {$this->getSchema("arquivosged")} ag
            WHERE 1=1 ";

        if (!empty($dados->codcadastro)) {
            $sql .= " AND ag.codcadastro = {$dados->codcadastro} ";
        }

        if (!empty($dados->seek)) {
            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||ag.titulo||ag.resumo||' '))
            ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->seek}'))||'%' ";
        }

        if (!empty($dados->coddiretorioged)) {
            $sql .= " AND ag.coddiretorioged = {$dados->coddiretorioged} ";
        }

        if (!empty($dados->codarquivoged)) {
            $sql .= " AND ag.codarquivoged = {$dados->codarquivoged} ";
        }

        if (!empty($dados->codloja)) {
            $sql .= " AND ag.codloja = {$dados->codloja} ";
        }

        if (!empty($dados->datacadastroinicial)) {
            $sql .= " AND ag.datacadastro >= '{$dados->datacadastroinicial}' ";
        }

        if (!empty($dados->datacadastrofinal)) {
            $sql .= " AND ag.datacadastro <= '{$dados->datacadastrofinal}' ";
        }

        if (!empty($dados->datavencimentoinicial)) {
            $sql .= " AND ag.datavencimento >= '{$dados->datavencimentoinicial}' ";
        }

        if (!empty($dados->datavencimentofinal)) {
            $sql .= " AND ag.datavencimento <= '{$dados->datavencimentofinal}' ";
        }

        $sql .= " ORDER BY proprietario, diretorioged, ag.titulo ";

        parent::select($sql);
        return parent::getObjetoDados();
    }

}
