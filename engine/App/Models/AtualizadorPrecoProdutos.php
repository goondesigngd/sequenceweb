<?php

class AtualizadorPrecoProdutos extends ADAO
{

    public function getAll(AtualizadorPrecoProdutosFilterVO $dados = null)
    {

        $sql = " SELECT
                p.codproduto as id,
                p.*,
                (select descricao from {$this->getSchema("marcas")} WHERE codmarca = p.codmarca ) as marca,
                (select descricao from {$this->getSchema("categoriasprodutos")} WHERE codcategoriaproduto = p.codcategoriaproduto ) as categoriaproduto,
                (select descricao from {$this->getSchema("grupoprodutos1")} WHERE codgrupo1 = p.codgrupo1 ) as grupo1,
                (select descricao from {$this->getSchema("grupoprodutos2")} WHERE codgrupo2 = p.codgrupo2 ) as grupo2,
                (select descricao from {$this->getSchema("grupoprodutos3")} WHERE codgrupo3 = p.codgrupo3 ) as grupo3,
                (select descricao from {$this->getSchema("grupoprodutos4")} WHERE codgrupo4 = p.codgrupo4 ) as grupo4,
                (select razao from {$this->getSchema("fornecedores")} WHERE codfornecedor = p.codfornecedor ) as fornecedor ";

        $sql .= $this->getFilter($dados);

        $sql .= " ORDER BY p.descricao ASC ";

        if (!empty($dados->limite)) {
            $sql .= " LIMIT {$dados->limite}";
        }

        if (!empty($dados->offset)) {
            $sql .= " OFFSET {$dados->offset}";
        }

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function countData(AtualizadorPrecoProdutosFilterVO $dados = null)
    {
        $sql = "SELECT COUNT(codproduto) " . $this->getFilter($dados);

        parent::select($sql);

        return parent::getObjetoDados();

    }

    public function getFilter(AtualizadorPrecoProdutosFilterVO $dados = null)
    {

        $sql = "  FROM {$this->getSchema("produtos")} p ";
        $sql .= $this->getEnds($dados);

        return $sql;

    }

    public function getEnds(AtualizadorPrecoProdutosFilterVO $dados = null)
    {

        $sql = " WHERE reciclar = false ";

        if (!empty($dados->reffabricante)) {
            $sql .= " AND reffabricante = '{$dados->reffabricante}' ";
        }

        if (!empty($dados->referencia)) {
            $sql .= " AND referencia = '{$dados->referencia}' ";
        }

        if (!empty($dados->codloja)) {
            $sql .= " AND codloja = {$dados->codloja} ";
        }

        if (!empty($dados->codfornecedor)) {
            $sql .= " AND codfornecedor = {$dados->codfornecedor} ";
        }

        if (!empty($dados->tipo)) {
            $sql .= " AND tipo = {$dados->tipo} ";
        }

        if (!empty($dados->codproduto)) {
            $sql .= " AND codproduto = {$dados->codproduto} ";
        }

        if (!empty($dados->codprodutode)) {
            $sql .= " AND codproduto >= {$dados->codprodutode} ";
        }

        if (!empty($dados->codprodutoate)) {
            $sql .= " AND codproduto <= {$dados->codprodutoate} ";
        }

        if (!empty($dados->codgrupo1)) {
            $sql .= " AND codgrupo1 = {$dados->codgrupo1} ";
        }

        if (!empty($dados->codgrupo2)) {
            $sql .= " AND codgrupo2 = {$dados->codgrupo2} ";
        }

        if (!empty($dados->codgrupo3)) {
            $sql .= " AND codgrupo3 = {$dados->codgrupo3} ";
        }

        if (!empty($dados->codgrupo4)) {
            $sql .= " AND codgrupo4 = {$dados->codgrupo4} ";
        }

        if (!empty($dados->un)) {
            $sql .= " AND un = {$dados->un} ";
        }

        if (!empty($dados->validadecainicial)) {
            $sql .= " AND validadeca >= '{$dados->validadecainicial}' ";
        }

        if (!empty($dados->validadecafinal)) {
            $sql .= " AND validadeca <= '{$dados->validadecafinal}' ";
        }

        if (!empty($dados->descricao)) {
            //$sql .= " AND descricao ilike '%{$dados->descricao}%' ";
            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||descricao||' '))
            ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->descricao}'))||'%' ";
        }

        if (!empty($dados->sku)) {
            $sql .= " AND sku ILIKE '%{$dados->sku}%' ";
        }

        if (!empty($dados->tipo)) {
            $sql .= " AND tipo = {$dados->tipo} ";
        }

        if (!empty($dados->inativar)) {

            if ($this->getBoolean($dados->inativar)) {
                $sql .= " AND inativar = 't' ";
            }

            if (!$this->getBoolean($dados->inativar)) {
                $sql .= " AND inativar = 'f' ";
            }
        }

        return $sql;

    }

    public function atualizarFiltrados(AtualizadorPrecoProdutosVO $dados)
    {

        $atualizadorPrecoProdutosFilterVO = $this->prepareVO($dados->objectFilter, new AtualizadorPrecoProdutosFilterVO);

        $sql = $this->updatesAndRulers($dados);
        $sql .= $this->getEnds($atualizadorPrecoProdutosFilterVO);

        $this->executeSql($sql);

    }

    public function atualizarSelecionados(AtualizadorPrecoProdutosVO $dados)
    {

        $atualizadorPrecoProdutosFilterVO = $this->prepareVO($dados->objectFilter, new AtualizadorPrecoProdutosFilterVO);

        foreach ($dados->selecteds as $key => $value) {

            $sql = $this->updatesAndRulers($dados);
            $sql .= $this->getEnds($atualizadorPrecoProdutosFilterVO);
            $sql .= " AND codproduto = " . $value["codproduto"];

            $this->executeSql($sql);

        }

    }

    public function updatesAndRulers(AtualizadorPrecoProdutosVO $dados)
    {
        $sql = "";

        // atualiza preço de venda + marge com base no custo
        if ($dados->regra == 1) {

            if ($dados->fator == 1) {
                //  Aplica percentual de acrescimo/descrescimo sobre o preço de venda e calcular a margem do produto
                $sql .= " UPDATE {$this->getSchema("produtos")}
                         SET margem=round( cast((((((venda*{$dados->valoraplicado})/100)+venda)/custo)-1)*100 as numeric), 2),
                            venda=((venda*{$dados->valoraplicado})/100)+venda, ";
            }

            if ($dados->fator == 2) {

                //  Aplica valor fixo sobre o preço de venda e calcular a margem do produto
                $sql .= " UPDATE {$this->getSchema("produtos")}
                         SET margem=round(
                                            cast(

                                                    (({$dados->valoraplicado}/custo)-1 )*100

                                                as numeric)
                                        , 2),
                            venda={$dados->valoraplicado},";
            }

            //$sql .= $this->getEnds($atualizadorPrecoProdutosFilterVO);
            $sql .= " dataalteracao='{$this->getCurrentDate()}' ";

        }

        // atualiza preço de venda + marge com base no custo
        if ($dados->regra == 2) {

            if ($dados->fator == 1) {
                //  Aplica percentual de acrescimo/descrescimo sobre o preço de venda e IGNORA margem do produto
                $sql = " UPDATE {$this->getSchema("produtos")}
                         SET margem=0,
                            venda=((venda*{$dados->valoraplicado})/100)+venda, ";
            }

            if ($dados->fator == 2) {

                //  Aplica valor fixo sobre o preço de venda e IGNORA a margem do produto
                $sql = " UPDATE {$this->getSchema("produtos")}
                         SET margem=0,
                            venda={$dados->valoraplicado}, ";
            }

            //$sql .= $this->getEnds($atualizadorPrecoProdutosFilterVO);

            $sql .= " dataalteracao='{$this->getCurrentDate()}' ";

        }

        return $sql;
    }

}
