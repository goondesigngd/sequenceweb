<?php

class Publicacoes extends ADAO
{

    public function listarDadosAMF(PublicacoesVO $dados = null)
    {

        $this->sql = " SELECT
					( CASE WHEN (p.dataretirada is not null) THEN
						CASE
							WHEN p.dataretirada < current_date THEN
								'R'
							WHEN p.dataretirada = current_date THEN
								'H'
						END
					Else
						'N'
					END
					) AS posicaoret,

					pg.descricao,
					pg.descricao AS pagina,
					pg.questionanewsletter,
                    pg.finpublicacao,
                    p.codpublicacao as id,
					(select descricao from {$this->getSchema("categoriaspublicacoes")} where p.codcategoriapublicacao = codcategoriapublicacao ) AS categoria,
					(select nome from {$this->getSchema("cadastros")} where p.codcadastro = codcadastro ) AS cadastro,
					(select count(codfotocadastro) from {$this->getSchema("fotoscadastros")} where p.codpublicacao = codpublicacao ) AS qtdfoto,
					(select count(codfile) from {$this->getSchema("files")} where p.codpublicacao = codpublicacao ) AS qtdfile,
					p.*
					FROM {$this->getSchema("publicacoes")} p
					INNER JOIN {$this->getSchema("paginas")} pg ON pg.codpagina = p.codpagina
					WHERE p.reciclar = false";

        if (!empty($dados->titulo)) {
            $this->sql .= " AND p.titulo ILIKE '%{$dados->titulo}%' ";
        }

        if (!empty($dados->texto)) {
            $this->sql .= " AND p.texto ILIKE '%{$dados->texto}%' ";
        }

        if (!empty($dados->link)) {
            $this->sql .= " AND p.link ILIKE '%{$dados->link}%' ";
        }

        if (!empty($dados->id)) {
            $this->sql .= " AND p.codpublicacao = {$dados->id} ";
        }

        if (!empty($dados->codpublicacao)) {
            $this->sql .= " AND p.codpublicacao = {$dados->codpublicacao} ";
        }

        if (!empty($dados->siglaidioma)) {
            $this->sql .= " AND p.siglaidioma = '{$dados->siglaidioma}' ";
        }

        if (!empty($dados->slug)) {
            $this->sql .= " AND p.slug = '{$dados->slug}' ";
        }

        if (!empty($dados->codpagina)) {
            $this->sql .= " AND p.codpagina = {$dados->codpagina} ";
        }

        if (!empty($dados->codloja)) {
            $this->sql .= " AND ( p.codloja = {$dados->codloja} or p.codloja IS NULL )";
        }

        if (!empty($dados->finalidade)) {
            $this->sql .= " AND p.finalidade = {$dados->finalidade} ";
        }

        if (!empty($dados->codcategoriapublicacao)) {
            $this->sql .= " AND p.codcategoriapublicacao = {$dados->codcategoriapublicacao} ";
        }

        if (!empty($dados->codcadastro)) {
            $this->sql .= " AND p.codcadastro = {$dados->codcadastro} ";
        }

        if (!empty($dados->retiradainicial)) {
            $this->sql .= " AND p.dataretirada >= '{$dados->retiradainicial}' ";
        }

        if (!empty($dados->retiradafinal)) {
            $this->sql .= " AND p.dataretirada <= '{$dados->retiradafinal}' ";
        }

        if (!empty($dados->publicacaoinicial)) {
            $this->sql .= " AND p.datapublicacao >= '{$dados->publicacaoinicial}' ";
        }

        if (!empty($dados->publicacaofinal)) {
            $this->sql .= " AND p.datapublicacao <= '{$dados->publicacaofinal}' ";
        }

        // pesquisa avançada
        if (!empty($dados->seek)) {
            $this->sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||titulo||' '||cast(codpublicacao AS CHARACTER VARYING)||' '||coalesce(texto,'')||' '||coalesce(subtitulo,'')))
                    ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->seek}'))||'%' ";
            $this->lock = false;
        }

        if (!empty($dados->codusuario)) {

            $paginasUsuariosVO = new PaginasUsuariosVO();
            $paginasUsuariosVO->codusuario = $dados->codusuario;

            $paginasUsuarios = new PaginasUsuarios();
            $paginasUsuarios->listarDadosAMF($paginasUsuariosVO);

            //throw new Exception($paginasUsuarios -> countResults);

            if ($paginasUsuarios->countResults > 0) {

                $this->sql .= " AND p.codpagina in (select codpagina from {$this->getSchema("paginasusuarios")} pu where pu.codusuario = {$dados->codusuario}) ";

            }

        }

        // Inativos
        if (isset($dados->inativar)) {
            if ($this->getBoolean($dados->inativar)) {
                $this->sql .= " AND p.inativar = true ";
            } else {
                $this->sql .= " AND p.inativar = false ";
            }
        }

        // if (!empty($dados->finpublicacao)) {

        //     if ($this->getBoolean($dados->finpublicacao)) {
        //         $this->sql .= " AND pg.finpublicacao = true ";
        //     }

        //     if (!$this->getBoolean($dados->finpublicacao)) {
        //         $this->sql .= " AND pg.finpublicacao = false ";
        //     }
        // }

        if (getCounter($dados->ordem) > 0) {
            $this->sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $this->sql .= " ORDER BY p.titulo ASC, p.codpublicacao ASC ";
        }

        if (!empty($dados->limite)) {
            $this->sql .= " LIMIT {$dados->limite}";
        }

        if (!empty($dados->offset)) {
            $this->sql .= " OFFSET {$dados->offset}";
        }

        //$obQuery -> setArrFieldRemSlash(array("subtitulo", "texto"));

        //dd($this->sql);

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    // retorna somente as categorias das publicacoes já vinculadas
    public function getCategoriesFromPubs(PublicacoesVO $dados = null)
    {

        $this->sql = " SELECT
						--DISTINCT ON (p.codcategoriapublicacao)  codcategoriapublicacao,
						max(datapublicacao) as datapublicacao,
						codcategoriapublicacao,
                        (SELECT max(cp.informacao) FROM {$this->getSchema('categoriaspublicacoes')} cp WHERE p.codcategoriapublicacao = cp.codcategoriapublicacao) as informacao,
						(SELECT max(cp.descricao) FROM {$this->getSchema('categoriaspublicacoes')} cp WHERE p.codcategoriapublicacao = cp.codcategoriapublicacao) as desccategorias,
                        (SELECT max(cp.slug) FROM {$this->getSchema('categoriaspublicacoes')} cp WHERE p.codcategoriapublicacao = cp.codcategoriapublicacao) as slugcategorias
						FROM {$this->getSchema('publicacoes')} p
						WHERE p.reciclar = false
						AND p.inativar = false
						AND codcategoriapublicacao IS NOT NULL ";
        //echo $this->sql;

        if (!empty($dados->codpagina)) {
            $this->sql .= " AND codpagina = {$dados->codpagina} ";
            $this->lock = false;
        }

        // you could entrace with any sql conditions, in not, =, or, !=, ...
        if ($dados->sqlcondition) {
            $this->sql .= $this->queryManager->getPreparedSqlCondition($dados->sqlcondition);
            $this->lock = false;
        }

        if ($this->lock) {
            $this->sql .= " AND codpublicacao = 0 ";
        }

        $this->sql .= " GROUP BY codcategoriapublicacao ";

        if (getCounter($dados->ordem) > 0) {
            $this->sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        }

        if (!empty($dados->limite)) {
            $this->sql .= " LIMIT {$dados->limite} ";
        }
        //echo $this->sql;
        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    /**
     * Função que retorna somente as Tags que já estão relacionadas à publicações
     * @param TagsVO $dados
     * @return array
     */

    private function getFiltersToCountRegisters(PublicacoesVO $dados)
    {

        $sql = " FROM {$this->getSchema("publicacoes")} pub
        WHERE inativar = false
        AND reciclar = false ";

        if (!empty($dados->codpublicacao)) {
            $sql .= " AND codpublicacao = {$dados->codpublicacao} ";
            $this->lock = false;
        }

        // pesquisa avançada
        if (!empty($dados->seek)) {
            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||titulo||' '||cast(codpublicacao AS CHARACTER VARYING)||' '||coalesce(texto,'')||' '||coalesce(subtitulo,'')))
			ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->seek}'))||'%' ";
            $this->lock = false;
        }

        if (!empty($dados->periodo)) {
            $sql .= " AND ((EXTRACT(YEAR FROM dataretirada)||'-'||EXTRACT(MONTH FROM dataretirada)) = (EXTRACT(YEAR FROM CAST('{$dados->periodo}' AS date))||'-'||EXTRACT(MONTH FROM CAST('{$dados->periodo}' AS date)))) ";
            $this->lock = false;
        }

        // para situaçoes onde precisa ser comparada alguma data isolada, mes, ou dia ou ano
        if (getCounter($dados->extract) > 0) {
            $sql .= 'AND ' . $this->queryManager->getPreparedExtract($dados->extract);
            $this->lock = false;
        }

        if (!empty($dados->codpagina)) {
            $sql .= " AND codpagina = {$dados->codpagina} ";
            $this->lock = false;
        }

        if (!empty($dados->siglaidioma)) {
            $sql .= " AND siglaidioma = '{$dados->siglaidioma}' ";
            $this->lock = false;
        }

        if (!empty($dados->slug)) {
            $sql .= " AND slug = '{$dados->slug}' ";
            $this->lock = false;
        }

        if (!empty($dados->codcategoriapublicacao)) {
            $sql .= " AND codcategoriapublicacao = {$dados->codcategoriapublicacao} ";
            $this->lock = false;
        }

        if (!empty($dados->codcadastro)) {
            $sql .= " AND codcadastro = {$dados->codcadastro} ";
            $this->lock = false;
        }

        if (!empty($dados->codloja)) {
            $sql .= " AND (codloja = {$dados->codloja} OR codloja IS null) ";
            $this->lock = false;
        }

        /**
         * Retornar as publicaoces que estiver relacionadas aos modulos publicacoes
         */
        if (!empty($dados->modulos)) {
            $sql .= " AND codpublicacao IN ( SELECT codpublicacao FROM {$this->getSchema('modulospublicacoes')} WHERE codmodulo " . $this->queryManager->getPreparedIn($dados->modulos) . " ) ";
            $this->lock = false;
        }

        /**
         * Retornar as publicaoces que estiver relacionadas as tags de publicacoes
         */
        if (!empty($dados->tags)) {
            $sql .= " AND codpublicacao IN ( SELECT codpublicacao FROM {$this->getSchema('relacoestags')} WHERE codtag " . $this->queryManager->getPreparedIn($dados->tags) . " ) ";
            $this->lock = false;
        }

        if (!empty($dados->datapublicacao)) {

            $sql .= " AND ( CAST(datapublicacao as timestamp) <= CAST('{$dados->datapublicacao}' AS date )  OR  datapublicacao IS null)";
            $this->lock = false;
        }

        if (!empty($dados->dataretirada)) {

            $obj = new stdClass();
            $obj->time = "";
            if (!empty($dados->horaretirada)) {
                //$obj->time = " + CAST('{$dados->horaretirada}' AS time) ";
                $obj->time = " " . $dados->horaretirada;
            }

            $sql .= " AND ( CAST(dataretirada+horaretirada AS timestamp) >= CAST( '{$dados->dataretirada}{$obj->time}' as timestamp )  OR  dataretirada IS null)";
            $this->lock = false;
        }

        // carregam somente imagens
        if (!empty($dados->justimg)) {
            $sql .= " AND ( SELECT count(codfotocadastro) FROM {$this->getSchema("fotoscadastros")} WHERE codpublicacao = pub.codpublicacao ) > 0";
        }

        // carregam somente arquivos
        if (!empty($dados->justfile)) {
            $sql .= " AND ( SELECT count(codfile) FROM {$this->getSchema("files")} WHERE codpublicacao = pub.codpublicacao ) > 0 ";
        }

        // you could entrace with any sql conditions, in not, =, or, !=, ...
        if ($dados->sqlcondition) {
            $sql .= $this->queryManager->getPreparedSqlCondition($dados->sqlcondition);
            $this->lock = false;
        }

        if (!empty($dados->sql_statement)) {
            $sql .= $dados->sql_statement;
            $this->lock = false;
        }

        if ($this->lock) {
            $sql .= " AND codpublicacao = 0 ";
        }

        return $sql;
    }

    public function getCountRegistersToApi(PublicacoesVO $dados)
    {

        $this->sql = " SELECT COUNT(codpublicacao) AS countreg ";

        $this->sql .= $this->getFiltersToCountRegisters($dados);

        parent::select($this->sql);

        $arr = parent::getObjetoDados();

        $this->countResults = (isset($arr[0]) ? $arr[0]->countreg : null);

        return $arr;

    }

    public function getPublishesToApi(PublicacoesVO $dados)
    {

        $this->sql = " SELECT * ,
		(SELECT catpub.descricao FROM {$this->getSchema('categoriaspublicacoes')} catpub
        WHERE catpub.inativar = false
        AND catpub.reciclar = false
        AND pub.codcategoriapublicacao = catpub.codcategoriapublicacao  LIMIT 1) AS desccategorias ";

        $this->sql .= $this->getFiltersToCountRegisters($dados);

        if (getCounter($dados->ordem) > 0) {
            $this->sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        }

        if (!empty($dados->offset)) {
            $this->sql .= " OFFSET {$dados->offset} ";
        }

        if (!empty($dados->limite)) {
            $this->sql .= " LIMIT {$dados->limite} ";
        }

        parent::select($this->sql);

        return parent::getObjetoDados();

    }

    /**
     * Retorna registro mais próximo levando em consideração a latitude e a longitude
     */
    public function getNearestList(PublicacoesVO $dados)
    {

        $this->sql = " SELECT * FROM (SELECT POINT(CAST(complemento1 AS float), CAST(complemento2 as float)) AS geo, * ";

        $this->sql .= $this->getFiltersToCountRegisters($dados);

        $this->sql .= " ) temp ";

        $this->sql .= " ORDER by temp.geo <-> point({$dados->latlong}) ";

        parent::select($this->sql);

        return parent::getObjetoDados();

    }

    // agrupa as datas para as agendas para uso das API's
    public function getPublicByGroupDate(PublicacoesVO $dados)
    {
        // TODO Auto-generated method stub

        $fiel_group = 'dataretirada';

        if (getCounter($dados->extract) > 0) {
            $fiel_group = $this->queryManager->getExtractedField($dados->extract);
        }

        $this->sql = "
        SELECT
        CAST((EXTRACT(YEAR FROM {$fiel_group})||'-'||EXTRACT(MONTH FROM {$fiel_group})||'-01' ) as date) as periodo,
        MAX(EXTRACT(MONTH FROM {$fiel_group})) as month,
        MAX(EXTRACT(YEAR FROM {$fiel_group})) as year
        FROM {$this->getSchema("publicacoes")}
        WHERE inativar = false AND {$fiel_group} IS not null ";

        if (!empty($dados->codpagina)) {
            $this->sql .= " AND codpagina = {$dados->codpagina} ";
        }

        if ($dados->dataretirada) {
            $this->sql .= " AND dataretirada >= '{$dados->dataretirada}' ";
        }

        $this->sql .= " group by (EXTRACT(YEAR FROM {$fiel_group})||'-'||EXTRACT(MONTH FROM {$fiel_group})) ";

        if (getCounter($dados->ordem) > 0) {
            $this->sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $dados->ordem = array("periodo" => "DESC");
            $this->sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        }

        if (!empty($dados->limite)) {
            $this->sql .= " LIMIT {$dados->limite} ";
        }

        parent::select($this->sql);

        return parent::getObjetoDados();

    }

    // agrupa as datas para as agendas para uso das API's
    public function getPublicByGroupDateEntire(PublicacoesVO $dados)
    {
        // TODO Auto-generated method stub

        $fiel_group = 'dataretirada';

        if (getCounter($dados->extract) > 0) {
            $fiel_group = $this->queryManager->getExtractedField($dados->extract);
        }

        $this->sql = "
        SELECT
        {$fiel_group} as periodo,
        MAX(EXTRACT(MONTH FROM {$fiel_group})) as month,
        MAX(EXTRACT(YEAR FROM {$fiel_group})) as year
        FROM {$this->getSchema("publicacoes")}
        WHERE inativar = false 
        AND {$fiel_group} IS not null ";

        if (!empty($dados->codpagina)) {
            $this->sql .= " AND codpagina = {$dados->codpagina} ";
        }

        if ($dados->dataretirada) {
            $this->sql .= " AND dataretirada >= '{$dados->dataretirada}' ";
        }

        $this->sql .= " group by {$fiel_group} ";

        if (getCounter($dados->ordem) > 0) {
            $this->sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $dados->ordem = array("periodo" => "DESC");
            $this->sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        }

        if (!empty($dados->limite)) {
            $this->sql .= " LIMIT {$dados->limite} ";
        }

        parent::select($this->sql);

        return parent::getObjetoDados();

    }

    public function getPublicacaoPaginas(PublicacoesVO $dados)
    {

        $this->sql = " SELECT
				 pu.*,
				 pa.modelo
				 FROM  {$this->getSchema('publicacoes')} pu
				 INNER JOIN {$this->getSchema('paginas')} pa ON pa.codpagina = pu.codpagina
				 WHERE pu.reciclar = false AND pa.reciclar = false
				 AND pu.codpublicacao = {$dados->codpublicacao} ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(PublicacoesVO $dados = null)
    {
        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido("SELECT MIN(codpublicacao) AS proximocodigo
												FROM {$obQuery->getSchema("publicacoes")} p
												WHERE p.titulo is null
												AND p.reciclar = true ");

        $obQuery->setSqlGeraProximoCodigo(" 	INSERT INTO {$obQuery->getSchema("publicacoes")}(
            									codpublicacao, titulo)
    											VALUES (null,null) ");

        $obQuery->setSqlRecuperaProximoCodigo("SELECT (COALESCE(MAX(codpublicacao),0)) AS proximocodigo
												FROM {$obQuery->getSchema("publicacoes")} ");

        return $obQuery->getCodigoRegistro();
    }

    // checa a existência de um nome de cliente para a mesma loja
    public function checkExistentSlug(PublicacoesVO $dados)
    {

        $dados->mandatoryProp(array('slug', 'codpublicacao', 'codloja'));

        $arr = $this->select("SELECT p.slug FROM {$this->getSchema('publicacoes')} p
                                WHERE p.slug = '{$dados->slug}'
                                AND p.codloja = {$dados->codloja}
                                AND p.codpublicacao != {$dados->codpublicacao} ");

        return (getCounter($arr) > 0);

    }

    public function alterarDadosAMF(PublicacoesVO $dados)
    {

        $obQuery = new QueryManager();

        $dados->titulo = TrataCaracteres::caracteresParaBanco($dados->titulo);
        $dados->subtitulo = TrataCaracteres::caracteresParaBancoHtml($dados->subtitulo);
        $dados->titulolink = TrataCaracteres::caracteresParaBancoHtml($dados->titulolink);
        $dados->texto = TrataCaracteres::caracteresParaBancoHtml($dados->texto);
        $dados->palavraschave = TrataCaracteres::caracteresParaBanco($dados->palavraschave);

        // se vier do flex
        if ($this->emptyRec && empty($dados->slug)) {
            $dados->slug = $this->createSlug($dados->titulo);
        }

        if (!empty($dados->slug)) {
            if ($this->checkExistentSlug($dados)) {
                //throw new SequenceException("Já existe uma SLUG / Título utilizada em outra publicação. ");
                $dados->slug .= "-" . $dados->codpublicacao;
            }
        }

        $obQuery->setTable($obQuery->getSchema("publicacoes"));
        $obQuery->setFieldAndValue("codloja", $dados->codloja, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("codpagina", $dados->codpagina, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("codcategoriapublicacao", $dados->codcategoriapublicacao, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("codcadastro", $dados->codcadastro, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("codevento", $dados->codevento, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("titulo", $dados->titulo);
        $obQuery->setFieldAndValue("subtitulo", $dados->subtitulo);
        $obQuery->setFieldAndValue("texto", $dados->texto);
        $obQuery->setFieldAndValue("complemento1", $dados->complemento1);
        $obQuery->setFieldAndValue("complemento2", $dados->complemento2);
        $obQuery->setFieldAndValue("complemento3", $dados->complemento3);
        $obQuery->setFieldAndValue("datapublicacao ", $dados->datapublicacao, QueryManager::$tipo_data);
        $obQuery->setFieldAndValue("dataretirada", $dados->dataretirada, QueryManager::$tipo_data);
        $obQuery->setFieldAndValue("horaretirada", $dados->horaretirada, QueryManager::$tipo_data);
        $obQuery->setFieldAndValue("link", $dados->link);
        $obQuery->setFieldAndValue("titulolink", $dados->titulolink);
        $obQuery->setFieldAndValue("palavraschave", $dados->palavraschave);
        $obQuery->setFieldAndValue("siglaidioma", $dados->siglaidioma);
        $obQuery->setFieldAndValue("slug", $dados->slug);
        $obQuery->setFieldAndValue("embedyoutube", $dados->embedyoutube);
        $obQuery->setFieldAndValue("defineyoutubecapa", $dados->defineyoutubecapa);
        $obQuery->setFieldAndValue("finalidade", $dados->finalidade, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("inativar", $dados->inativar);

        $obQuery->setFieldAndValue("reciclar", 'false');

        $obQuery->setFieldAndValueWhereCondition("codpublicacao", $dados->codpublicacao);

        $obQuery->updateDados($obQuery->getPreparedUpdateStatement());

        return $obQuery->getObjetoDados();
    }

    /**
     * Funcao usada pelo flex
     */
    public function deletarDadosAMF(PublicacoesVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if ($dados->countSelects() > 0) {
            for ($i = 0; $i < $dados->countSelects(); $i++) {
                $publicacoesVO = new PublicacoesVO();
                $publicacoesVO->codpublicacao = $dados->selects[$i];
                $this->excluir($publicacoesVO);
            }
        } else {
            $this->excluir($dados);
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    /**
     * Funcao usada pelo HMTL
     */
    public function excluir(PublicacoesVO $dados)
    {

        $dados->mandatoryProp(array("codpublicacao"));

        $obQuery = new QueryManager();

        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("publicacoes")}
									WHERE codpublicacao = {$dados->codpublicacao} ");
        //return $obQuery->getObjetoDados();
    }

    public function getFinalidadeOptions()
    {

        $arr = array();
        $arr[] = array("codigo" => 1, "value" => "Publicaçao");
        $arr[] = array("codigo" => 2, "value" => "Módulo");

        return $arr;

    }

    public function insertNewPublishes(PublicacoesVO $dados)
    {

        if (empty($dados->codpublicacao)) {
            $dados->codpublicacao = $this->inserirDadosAMF()->proximocodigo;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        if (empty($dados->defineyoutubecapa)) {
            $dados->defineyoutubecapa = 'f';
        }

        if (empty($dados->horaretirada)) {
            $dados->horaretirada = $this->getCurrentTime();
        }

        $dados->mandatoryProp(array("titulo", "finalidade", "codpagina", "codpublicacao"));

        $this->alterarDadosAMF($dados);

        return $dados;

    }

    public function toggleInativar(PublicacoesVO $dados)
    {
        $dados->mandatoryProp(["codpublicacao", "inativar"]);

        $this->forceFieldsEmpty();

        $this->setTable($this->getSchema("publicacoes"));

        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codpublicacao", $dados->codpublicacao, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $dados;
    }

    public function countData(PublicacoesVO $dados = null)
    {
        $sql = " SELECT count(p.codpublicacao) FROM {$this->getSchema("publicacoes")} p
                 INNER JOIN {$this->getSchema("paginas")} pg ON pg.codpagina = p.codpagina WHERE 1=1 ";

        if (!empty($dados->titulo)) {
            $sql .= " AND p.titulo ILIKE '%{$dados->titulo}%' ";
        }

        if (!empty($dados->texto)) {
            $sql .= " AND p.texto ILIKE '%{$dados->texto}%' ";
        }

        if (!empty($dados->link)) {
            $sql .= " AND p.link ILIKE '%{$dados->link}%' ";
        }

        if (!empty($dados->codpublicacao)) {
            $sql .= " AND p.codpublicacao = {$dados->codpublicacao} ";
        }

        if (!empty($dados->siglaidioma)) {
            $sql .= " AND p.siglaidioma = '{$dados->siglaidioma}' ";
        }

        if (!empty($dados->slug)) {
            $sql .= " AND p.slug = '{$dados->slug}' ";
        }

        if (!empty($dados->codpagina)) {
            $sql .= " AND p.codpagina = {$dados->codpagina} ";
        }

        if (!empty($dados->finalidade)) {
            $sql .= " AND p.finalidade = {$dados->finalidade} ";
        }

        if (!empty($dados->codcategoriapublicacao)) {
            $sql .= " AND p.codcategoriapublicacao = {$dados->codcategoriapublicacao} ";
        }

        if (!empty($dados->codcadastro)) {
            $sql .= " AND p.codcadastro = {$dados->codcadastro} ";
        }

        if (!empty($dados->codloja)) {
            $sql .= " AND p.codloja = {$dados->codloja} ";
        }

        if (!empty($dados->retiradainicial)) {
            $sql .= " AND p.dataretirada >= '{$dados->retiradainicial}' ";
        }

        if (!empty($dados->retiradafinal)) {
            $sql .= " AND p.dataretirada <= '{$dados->retiradafinal}' ";
        }

        if (!empty($dados->publicacaoinicial)) {
            $sql .= " AND p.datapublicacao >= '{$dados->publicacaoinicial}' ";
        }

        if (!empty($dados->publicacaofinal)) {
            $sql .= " AND p.datapublicacao <= '{$dados->publicacaofinal}' ";
        }

        // if (!empty($dados->finpublicacao)) {

        //     if ($this->getBoolean($dados->finpublicacao)) {
        //         $sql .= " AND pg.finpublicacao = true ";
        //     }

        //     if (!$this->getBoolean($dados->finpublicacao)) {
        //         $sql .= " AND pg.finpublicacao = false ";
        //     }
        // }

        if (!empty($dados->codusuario)) {
            $paginasUsuariosVO = new PaginasUsuariosVO();
            $paginasUsuariosVO->codusuario = $dados->codusuario;

            $paginasUsuarios = new PaginasUsuarios();
            $paginasUsuarios->listarDadosAMF($paginasUsuariosVO);

            if ($paginasUsuarios->countResults > 0) {
                $sql .= " AND p.codpagina in (select codpagina from {$this->getSchema("paginasusuarios")} pu where pu.codusuario = {$dados->codusuario}) ";
            }

        }

        // Inativos
        if (isset($dados->inativar)) {
            if ($this->getBoolean($dados->inativar)) {
                $this->sql .= " AND p.inativar = true ";
            } else {
                $this->sql .= " AND p.inativar = false ";
            }
        }

        $sql .= " AND p.reciclar = false ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function listarDadosToApi(PublicacoesVO $dados)
    {

        $this->sql = " SELECT *,
		                (SELECT catpub.descricao FROM {$this->getSchema('categoriaspublicacoes')} catpub
                            WHERE catpub.inativar = false AND catpub.reciclar = false AND pub.codcategoriapublicacao = catpub.codcategoriapublicacao  LIMIT 1
                        ) AS desccategorias
                        FROM {$this->getSchema("publicacoes")} pub
                        WHERE inativar = false
                        AND reciclar = false ";

        if (!empty($dados->codpublicacao)) {
            $this->sql .= " AND codpublicacao = {$dados->codpublicacao} ";
        }

        if (!empty($dados->seek)) {
            $this->sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||titulo||' '||cast(codpublicacao AS CHARACTER VARYING)||' '||coalesce(texto,'')||' '||coalesce(subtitulo,'')))
            ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->seek}'))||'%' ";
        }

        if (!empty($dados->periodo)) {
            $this->sql .= " AND ((EXTRACT(YEAR FROM dataretirada)||'-'||EXTRACT(MONTH FROM dataretirada)) = (EXTRACT(YEAR FROM CAST('{$dados->periodo}' AS date))||'-'||EXTRACT(MONTH FROM CAST('{$dados->periodo}' AS date)))) ";
        }

        if (getCounter($dados->extract) > 0) {
            $this->sql .= 'AND ' . $this->queryManager->getPreparedExtract($dados->extract);
        }

        if (!empty($dados->codpagina)) {
            $this->sql .= " AND codpagina = {$dados->codpagina} ";
        }

        if (!empty($dados->siglaidioma)) {
            $this->sql .= " AND siglaidioma = '{$dados->siglaidioma}' ";
        }

        if (!empty($dados->slug)) {
            $this->sql .= " AND slug = '{$dados->slug}' ";
        }

        if (!empty($dados->codcategoriapublicacao)) {
            $this->sql .= " AND codcategoriapublicacao = {$dados->codcategoriapublicacao} ";
        }

        if (!empty($dados->codcadastro)) {
            $this->sql .= " AND codcadastro = {$dados->codcadastro} ";
        }

        if (!empty($dados->codloja)) {
            $this->sql .= " AND (codloja = {$dados->codloja} OR codloja IS null) ";
        }

        if (!empty($dados->modulos)) {
            $this->sql .= " AND codpublicacao IN ( SELECT codpublicacao FROM {$this->getSchema('modulospublicacoes')} WHERE codmodulo " . $this->queryManager->getPreparedIn($dados->modulos) . " ) ";
        }

        if (!empty($dados->tags)) {
            $this->sql .= " AND codpublicacao IN ( SELECT codpublicacao FROM {$this->getSchema('relacoestags')} WHERE codtag " . $this->queryManager->getPreparedIn($dados->tags) . " ) ";
        }

        if (!empty($dados->datapublicacao)) {
            $this->sql .= " AND ( CAST(datapublicacao as timestamp) <= CAST('{$dados->datapublicacao}' AS date )  OR  datapublicacao IS null)";
        }

        if (!empty($dados->dataretirada)) {
            $obj = new stdClass();
            $obj->time = "";
            if (!empty($dados->horaretirada)) {
                $obj->time = " " . $dados->horaretirada;
            }
            $this->sql .= " AND ( CAST(dataretirada+horaretirada AS timestamp) >= CAST( '{$dados->dataretirada}{$obj->time}' as timestamp )  OR  dataretirada IS null)";
        }

        if (!empty($dados->justimg)) {
            $this->sql .= " AND ( SELECT count(codfotocadastro) FROM {$this->getSchema("fotoscadastros")} WHERE codpublicacao = pub.codpublicacao ) > 0";
        }

        if (!empty($dados->justfile)) {
            $this->sql .= " AND ( SELECT count(codfile) FROM {$this->getSchema("files")} WHERE codpublicacao = pub.codpublicacao ) > 0 ";
        }

        if ($dados->sqlcondition) {
            $this->sql .= $this->queryManager->getPreparedSqlCondition($dados->sqlcondition);
        }

        if (!empty($dados->sql_statement)) {
            $this->sql .= $dados->sql_statement;
        }

        if (!empty($dados->offset)) {
            $this->sql .= " OFFSET {$dados->offset} ";
        }

        if (!empty($dados->limite)) {
            $this->sql .= " LIMIT {$dados->limite} ";
        }

        parent::select($this->sql);

        return parent::getObjetoDados();

    }

    public function countDataToApi(PublicacoesVO $dados)
    {

        $this->sql = " SELECT count(pub.codpublicacao) FROM {$this->getSchema("publicacoes")} pub WHERE inativar = false AND reciclar = false ";

        if (!empty($dados->codpublicacao)) {
            $this->sql .= " AND codpublicacao = {$dados->codpublicacao} ";
        }

        if (!empty($dados->seek)) {
            $this->sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||titulo||' '||cast(codpublicacao AS CHARACTER VARYING)||' '||coalesce(texto,'')||' '||coalesce(subtitulo,'')))
            ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->seek}'))||'%' ";
        }

        if (!empty($dados->periodo)) {
            $this->sql .= " AND ((EXTRACT(YEAR FROM dataretirada)||'-'||EXTRACT(MONTH FROM dataretirada)) = (EXTRACT(YEAR FROM CAST('{$dados->periodo}' AS date))||'-'||EXTRACT(MONTH FROM CAST('{$dados->periodo}' AS date)))) ";
        }

        if (getCounter($dados->extract) > 0) {
            $this->sql .= 'AND ' . $this->queryManager->getPreparedExtract($dados->extract);
        }

        if (!empty($dados->codpagina)) {
            $this->sql .= " AND codpagina = {$dados->codpagina} ";
        }

        if (!empty($dados->siglaidioma)) {
            $this->sql .= " AND siglaidioma = '{$dados->siglaidioma}' ";
        }

        if (!empty($dados->slug)) {
            $this->sql .= " AND slug = '{$dados->slug}' ";
        }

        if (!empty($dados->codcategoriapublicacao)) {
            $this->sql .= " AND codcategoriapublicacao = {$dados->codcategoriapublicacao} ";
        }

        if (!empty($dados->codcadastro)) {
            $this->sql .= " AND codcadastro = {$dados->codcadastro} ";
        }

        if (!empty($dados->codloja)) {
            $this->sql .= " AND (codloja = {$dados->codloja} OR codloja IS null) ";
        }

        if (!empty($dados->modulos)) {
            $this->sql .= " AND codpublicacao IN ( SELECT codpublicacao FROM {$this->getSchema('modulospublicacoes')} WHERE codmodulo " . $this->queryManager->getPreparedIn($dados->modulos) . " ) ";
        }

        if (!empty($dados->tags)) {
            $this->sql .= " AND codpublicacao IN ( SELECT codpublicacao FROM {$this->getSchema('relacoestags')} WHERE codtag " . $this->queryManager->getPreparedIn($dados->tags) . " ) ";
        }

        if (!empty($dados->datapublicacao)) {
            $this->sql .= " AND ( CAST(datapublicacao as timestamp) <= CAST('{$dados->datapublicacao}' AS date )  OR  datapublicacao IS null)";
        }

        if (!empty($dados->dataretirada)) {
            $obj = new stdClass();
            $obj->time = "";
            if (!empty($dados->horaretirada)) {
                $obj->time = " " . $dados->horaretirada;
            }
            $this->sql .= " AND ( CAST(dataretirada+horaretirada AS timestamp) >= CAST( '{$dados->dataretirada}{$obj->time}' as timestamp )  OR  dataretirada IS null)";
        }

        if (!empty($dados->justimg)) {
            $this->sql .= " AND ( SELECT count(codfotocadastro) FROM {$this->getSchema("fotoscadastros")} WHERE codpublicacao = pub.codpublicacao ) > 0";
        }

        if (!empty($dados->justfile)) {
            $this->sql .= " AND ( SELECT count(codfile) FROM {$this->getSchema("files")} WHERE codpublicacao = pub.codpublicacao ) > 0 ";
        }

        if ($dados->sqlcondition) {
            $this->sql .= $this->queryManager->getPreparedSqlCondition($dados->sqlcondition);
        }

        if (!empty($dados->sql_statement)) {
            $this->sql .= $dados->sql_statement;
        }

        parent::select($this->sql);

        return parent::getObjetoDados();

    }

}
