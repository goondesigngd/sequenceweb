<?php

class RelacaoAtletasAvaliacoesColetivas extends ADAO
{

    public function listarDadosAMF(RelacaoAtletasAvaliacoesColetivasVO $dados = null)
    {
        $this->sql = " SELECT
		rac.*,
        (SELECT codfotocadastro FROM {$this->getSchema('fotoscadastros')} WHERE codcadastro = c.codcadastro AND fotocapa = 1 LIMIT 1 ) as codfotocadastro,
		(SELECT count(ai.codavaliacaoindividual) FROM {$this->getSchema("avaliacoesindividuais")} ai WHERE ai.codavaliacaocoletiva = rac.codavaliacaocoletiva AND ai.codatleta = rac.codatleta ) AS qtdavaliacoesindividuais,
        (SELECT descricao FROM {$this->getSchema('turmasatleta')} WHERE codturmaatleta = da.codturmaatleta ) as turmaatleta,
        (SELECT descricao FROM {$this->getSchema('categoriasatleta')} WHERE codcategoriaatleta = da.codcategoriaatleta ) as categoriaatleta,
        (SELECT descricao FROM {$this->getSchema('posicoesatleta')} WHERE codposicaoatleta = da.codposicaoatleta ) as posicaoatleta,
        (SELECT descricao FROM {$this->getSchema('nucleosesportivos')} WHERE codnucleoesportivo = da.codnucleoesportivo ) as nucleoesportivo,
        c.codcadastro AS codcadastro,
		c.nome AS nome
		FROM 
		{$this->getSchema("relacaoatletasavaliacoescoletivas")} rac
		INNER JOIN {$this->getSchema("cadastros")} c ON c.codcadastro = rac.codatleta
        INNER JOIN {$this->getSchema("dadosatleta")} da ON da.codcadastro = rac.codatleta 
		WHERE 1=1 ";

        if (!empty($dados->codavaliacaocoletiva)) {
            $this->sql .= " AND rac.codavaliacaocoletiva = {$dados->codavaliacaocoletiva} ";
        }

        if (!empty($dados->codcadastro)) {
            $this->sql .= " AND c.codcadastro = {$dados->codcadastro} ";
        }

        if (!empty($dados->nome)) {
            $this->sql .= " AND c.nome ILIKE '%{$dados->nome}%' ";
        }

        $this->sql .= " ORDER BY c.nome DESC ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(AvaliacoesColetivasVO $dados)
    {
        
        $this->deleteByCodAvalicaoColetiva($dados);

        if (getCounter($dados->atletas) > 0) {

            $obQuery = new QueryManager();
            $values = "";

            foreach($dados->atletas as $atleta) {
                if(!empty($values)) {
                    $values .= ", ";
                }

                $values .= "({$atleta}, {$dados->codavaliacaocoletiva})";
            }

            $obQuery->insertDados(" INSERT INTO {$obQuery->getSchema("relacaoatletasavaliacoescoletivas")}(codatleta, codavaliacaocoletiva) VALUES {$values} ");
        }

    }

    public function deleteByCodAvalicaoColetiva(AvaliacoesColetivasVO $dados = null)
    {
        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("relacaoatletasavaliacoescoletivas")} WHERE codavaliacaocoletiva = {$dados->codavaliacaocoletiva} ");

    }

}
