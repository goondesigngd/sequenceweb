<?php

class TreeControls
{

    public function listarDadosAMF(TreeControlVO $dados = null)
    {

        $paginasVO = new PaginasVO();
        $paginasVO->codusuario = $dados->codusuario;
        $paginasVO->inativar = 'f';

        $paginas = new Paginas();
        $paginas->listarDadosAMF($paginasVO);

        $xml = "<modulos label='Páginas' tipo='R' codigo='0'>";

        /**
         * Loop de páginas
         */
        for ($i = 0; $i < getCounter($paginas->result); $i++) {

            //  $paginas->result[$i]->descricao = TrataCaracteres::strip_scapes($paginas->result[$i]->descricao);

            $xml .= "<modulos label='{$paginas->result[$i]->descricao} ({$paginas->result[$i]->qtdpub})' tipo='P' codigo='{$paginas->result[$i]->codpagina}'>";

            if ((int) $paginas->result[$i]->qtdpub > 0) {

                $publicacoesVO = new PublicacoesVO();
                $publicacoesVO->codpagina = $paginas->result[$i]->codpagina;
                $publicacoesVO->limite = 10;
                $publicacoesVO->addOrder("p.codpublicacao", "DESC");

                $publicacoes = new Publicacoes();
                $publicacoes->listarDadosAMF($publicacoesVO);

                /**
                 * Loop de publicações
                 */
                for ($i2 = 0; $i2 < getCounter($publicacoes->result); $i2++) {
                    $publicacoesVO->codpublicacao = $publicacoes->result[$i2]->codpublicacao;
                    $publicacoesVO->titulo = $publicacoes->result[$i2]->titulo;

                    $xml .= "<modulos label='{$publicacoesVO->titulo}' tipo='I' codigo='{$publicacoesVO->codpublicacao}' />";
                }

            }
            $xml .= "</modulos>";
        }

        $xml .= "</modulos>";

        return $xml;
    }

}
