<?php
class GeradorDePdf
{

    private $gerador;

    public function __construct($titulo, $descricao = "", $palavrasChave = "", $forcarQuebra = false, $fonte = "")
    {
        $this->gerador = new \Mpdf\Mpdf();
        $this->configurarMetadados($titulo, $descricao, $palavrasChave, $fonte);

        if ($forcarQuebra) {
            $this->gerador->setAutoBottomMargin = "stretch";
            $this->gerador->autoMarginPadding = -20;
        }
    }

    public function renderizar()
    {
        $this->gerador->Output();
    }

    public function salvar($name = null)
    {

        if (empty($name)) {
            $name = sha1(mktime(0, 0, 0, 0, 0, 0) * mt_rand(0, 500));
        }

        $path_tmp = tempnam(sys_get_temp_dir(), $name) . ".pdf";

        //dd($path_tmp);

        $this->gerador->Output($path_tmp, \Mpdf\Output\Destination::FILE);

        return $path_tmp;
    }

    public function baixar($nomeArquivo)
    {
        $this->gerador->Output($nomeArquivo . ".pdf", \Mpdf\Output\Destination::DOWNLOAD);
    }

    public function obterString()
    {
        return $this->gerador->Output("arquivo.pdf", \Mpdf\Output\Destination::STRING_RETURN);
    }

    public function escreverPagina($html, $cabecalho = null, $rodape = null, ConfiguracaoPagina $configuracoesPagina = null)
    {
        if (!is_null($cabecalho)) {
            $this->definirCabecalho($cabecalho);
        }

        if (!is_null($rodape)) {
            $this->definirRodape($rodape);
        }

        if (is_null($configuracoesPagina)) {
            $configuracoesPagina = new ConfiguracaoPagina();
        }

        $this->gerador->AddPageByArray($configuracoesPagina->getArrayConfiguracoes());

        $this->gerador->WriteHTML($html);
    }

    private function definirCabecalho($html)
    {
        $this->gerador->SetHTMLHeader($html);
    }

    private function definirRodape($html)
    {
        $this->gerador->SetHTMLFooter($html);
    }

    private function configurarMetadados($titulo, $descricao = "", $palavrasChave = "", $fonte = "")
    {
        $this->gerador->SetTitle($titulo);
        $this->gerador->SetAuthor("Goon Design");
        $this->gerador->SetCreator("Goon Design");
        $this->gerador->SetSubject($descricao);
        $this->gerador->SetKeywords($palavrasChave);

        if (!empty($fonte)) {
            $this->gerador->SetFont($fonte);
        }
    }

    public function getTitulo()
    {
        return $this->gerador->title;
    }

    public function getDescricao()
    {
        return $this->gerador->subject;
    }

}
