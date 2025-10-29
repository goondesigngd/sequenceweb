<?php

class RespostaPerguntaPesquisa extends ADAO {

    public function listarDadosAMF(PesquisasVO $dados = null) {

        $obQuery = new QueryManager();

        $filtro = " 
            select *,
            (select descricao from {$obQuery->getSchema("opcoesrespostapesquisa")} 
            where codopcaorespostapesquisa = tempo.codopcaorespostapesquisa 
            and inativar = false) as opcaoresposta
            from (
            select 
            max(pq.codpesquisa) as codpesquisa,
            max(pq.codperguntapesquisa) as codperguntapesquisa,
            max(pq.pergunta) as pergunta, 
            getCounter(rpq.codopcaorespostapesquisa) as quantidade,
            rpq.codopcaorespostapesquisa as codopcaorespostapesquisa,
            max(rpq.participante) as participante, 
            max(rpq.resposta) as resposta
            from {$obQuery->getSchema("perguntaspesquisa")}  pq 
            left join {$obQuery->getSchema("respostaperguntapesquisa")} rpq on pq.codperguntapesquisa = rpq.codperguntapesquisa 
            where pq.reciclar = false 
            AND rpq.reciclar = false
            AND pq.codpesquisa = {$dados->codpesquisa} 
            group by rpq.codperguntapesquisa , rpq.codopcaorespostapesquisa ,rpq.resposta 
            ) as tempo 
            order by codpesquisa, codperguntapesquisa asc ";
       
       
        $obQuery -> selectDados($filtro);

        return $obQuery -> getObjetoDados();
    }

    public function listarRespostas(RespostasPerguntaPesquisaVO $dados = null) {
        $dados->mandatoryProp(["codpesquisa"]);

        $this->sql = " SELECT rpp.codrespostaperguntapesquisa AS id, 
                                (SELECT pp.pergunta FROM {$this->getSchema("perguntaspesquisa")} pp WHERE pp.codperguntapesquisa = rpp.codperguntapesquisa ) AS pergunta,
                                rpp.* 
                            FROM {$this->getSchema("respostaperguntapesquisa")} rpp 
                            WHERE rpp.codpesquisa = {$dados->codpesquisa} ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    } 

    public function listarRespostaPorAvaliacaoColetiva(RespostasPerguntaPesquisaVO $dados = null) {
        $dados->mandatoryProp(["codavaliacaocoletiva"]);

        $this->sql = " SELECT * FROM {$this->getSchema("respostaperguntapesquisa")} WHERE codavaliacaocoletiva = {$dados->codavaliacaocoletiva} ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    } 

    public function listarRespostaPorAvaliacaoIndividual(RespostasPerguntaPesquisaVO $dados = null) {
        $dados->mandatoryProp(["codavaliacaoindividual"]);

        $this->sql = " SELECT * FROM {$this->getSchema("respostaperguntapesquisa")} WHERE codavaliacaoindividual = {$dados->codavaliacaoindividual} ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    } 

    public function inserirRespostasAvalicaoColetiva(RespostasPerguntaPesquisaVO $dados)
    {
        $obQuery = new QueryManager();
        $obQuery->insertDados(" INSERT INTO {$obQuery->getSchema("respostaperguntapesquisa")}
                                (codperguntapesquisa, codpesquisa, resposta, dataresposta, horaresposta, codavaliacaocoletiva, participante) 
                                VALUES 
                                ({$dados->codperguntapesquisa}, {$dados->codpesquisa}, '{$dados->resposta}', 
                                '{$dados->dataresposta}', '{$dados->horaresposta}', {$dados->codavaliacaocoletiva}, '{$dados->participante}') ");
    }

    public function inserirRespostasAvalicaoIndividual(RespostasPerguntaPesquisaVO $dados)
    {
        $obQuery = new QueryManager();
        $obQuery->insertDados(" INSERT INTO {$obQuery->getSchema("respostaperguntapesquisa")}
                                (codperguntapesquisa, codpesquisa, resposta, dataresposta, horaresposta, codavaliacaoindividual, participante) 
                                VALUES 
                                ({$dados->codperguntapesquisa}, {$dados->codpesquisa}, '{$dados->resposta}', 
                                '{$dados->dataresposta}', '{$dados->horaresposta}', {$dados->codavaliacaoindividual}, '{$dados->participante}') ");
    }

    public function deleteByCodAvalicaoColetiva(RespostasPerguntaPesquisaVO $dados = null)
    {
        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("respostaperguntapesquisa")} WHERE codavaliacaocoletiva = {$dados->codavaliacaocoletiva} ");
    }

    public function deleteByCodAvalicaoIndividual(RespostasPerguntaPesquisaVO $dados = null)
    {
        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("respostaperguntapesquisa")} WHERE codavaliacaoindividual = {$dados->codavaliacaoindividual} ");
    }
}