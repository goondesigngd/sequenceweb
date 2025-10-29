<?php

class RelacaoBoletosContasReceber extends ADAO
{

    public function listarDadosAMF(RelacaoBoletosContasReceberVO $dados = null)
    {
        $this->sql = " SELECT
		rbcr.*,
		c.nome AS cliente,
		cr.emissao,
        cr.valorconta,
        cr.documento,
        cr.parcela,
        cr.vencimento
		FROM
		{$this->getSchema("relacaoboletoscontasreceber")} rbcr
		LEFT JOIN {$this->getSchema("contasreceber")} cr ON cr.codcontareceber = rbcr.codcontareceber
        LEFT JOIN {$this->getSchema('cadastros')} c ON cr.codcliente = c.codcadastro
		WHERE 1=1 ";

        if (!empty($dados->codboleto)) {
            $this->sql .= " AND rbcr.codboleto =  {$dados->codboleto} ";
        }

        $this->sql .= " ORDER BY rbcr.codcontareceber DESC ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(BoletosVO $dados)
    {
        //$this->deleteByCodBoleto($dados);

        if (getCounter($dados->contas) > 0) {

            $obQuery = new QueryManager();
            $values = "";

            foreach ($dados->contas as $conta) {
                if (!empty($values)) {
                    $values .= ", ";
                }

                $values .= "({$conta}, {$dados->codboleto})";
            }

            $obQuery->insertDados(" INSERT INTO {$obQuery->getSchema("relacaoboletoscontasreceber")}(codcontareceber, codboleto) VALUES {$values} ");
        }

    }

    public function deleteByCodBoleto(BoletosVO $dados)
    {
        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("relacaoboletoscontasreceber")} WHERE codboleto = {$dados->codboleto} ");

    }

    public function listarBoletosContasReceber(RelacaoBoletosContasReceberVO $dados)
    {
        $dados->mandatoryProp(["codcontareceber"]);

        $this->sql = " SELECT b.codboleto as id,
                        (SELECT razao FROM {$this->getSchema('lojas')} WHERE codloja = b.codloja LIMIT 1) AS loja,
                        (SELECT descricao FROM {$this->getSchema('bancos')} WHERE codbanco = b.codbanco LIMIT 1) AS banco,
                        (SELECT nome FROM {$this->getSchema('cadastros')} WHERE codcadastro = b.codcadastro LIMIT 1) AS cadastro,
                        b.*
                        FROM {$this->getSchema('boletos')} b
                        WHERE codboleto IN (
                            SELECT codboleto FROM {$this->getSchema('relacaoboletoscontasreceber')} WHERE codcontareceber = {$dados->codcontareceber}
                        )  ORDER BY b.datageracao DESC";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

}
