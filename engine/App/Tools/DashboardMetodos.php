<?php

class DashboardMetodos
{

    use Tools, QueryTools;

    public function getTotalPedidos($codusuario)
    {
        $totalpedidos = 0;
        $codfornecedor = null;

        $usuariosVO = new UsuariosVO();
        $usuariosVO->codusuario = $codusuario;
        $usuarios = new Usuarios();
        $usuarios->listarDadosAMF($usuariosVO);
        $usuario = $usuarios->result[0];

        if ($usuario->codcolaboradorpadrao) {
            $codfornecedor = $usuario->codcolaboradorpadrao;
        }

        $pedidoVendas = new PedidoVendas();
        $pedidoVendas->getListToDashboard($codfornecedor);

        foreach ($pedidoVendas->result as $key => $value) {
            $totalpedidos += $value->valorfinal;
        }

        return "{$this->getCurrencyPrefix()} " . $this->getCurrencyFormat($totalpedidos);
    }

    public function getCountPedidosDoDia($codusuario)
    {

        $usuariosVO = new UsuariosVO();
        $usuariosVO->codusuario = $codusuario;

        $usuarios = new Usuarios();
        $usuarios->listarDadosAMF($usuariosVO);

        $usuario = $usuarios->result[0];

        $pedidoVendasVO = new PedidoVendasVO();

        if ($usuario->codcolaboradorpadrao) {
            $pedidoVendasVO->codfornecedor = $usuario->codcolaboradorpadrao;
        }

        $pedidoVendas = new PedidoVendas();
        $pedidoVendas->getCountDayToDashboard($pedidoVendasVO);

        return $this->formatNumberToDashboard($pedidoVendas->get("quantidade"));
    }

    public function getCountFaturamentoDoDia($codusuario)
    {

        // $usuariosVO = new UsuariosVO();
        // $usuariosVO->codusuario = $codusuario;

        // $usuarios = new Usuarios();
        // $usuarios->listarDadosAMF($usuariosVO);

        // $usuario = $usuarios->result[0];

        $faturamentosVO = new FaturamentosVO();

        // if ($usuario->codcolaboradorpadrao) {
        //     $pedidoVendasVO->codfornecedor = $usuario->codcolaboradorpadrao;
        // }

        $faturamento = new Faturamentos();
        $faturamento->getCountDayToDashboard($faturamentosVO);

        return $this->formatNumberToDashboard($faturamento->get("quantidade"));
    }

    public function getCountMovimentoEstoquePorProdutoDoDia($codusuario)
    {

        $estoques = new Estoques();
        $estoques->getCountDayMovimentAProductToDashboard();

        return $this->formatNumberToDashboard($estoques->get("quantidade"));
    }

    // Gateways de markeplaces ativos
    public function getTotalGatewaisMPAtivos($codusuario)
    {

        $gate = new GatewayMarketplace();
        $gate->getTotalAtivosToDashboard();

        return $this->formatNumberToDashboard($gate->get("quantidade"));
    }

    public function getProdutosMaisMovimentadosDoDia($codusuario)
    {

        $estoques = new Estoques();
        $estoques->getProdutosMaisMovimentadosDoDiaToDashboard();

        $colunas = [
            ["field" => "produto", "label" => "Produto"],
            ["field" => "quantidade", "label" => "Quantidade"],
        ];

        $dados = [];

        foreach ($estoques->result as $item) {
            $item->quantidade = (int) $item->quantidade;
            array_push($dados, $item);
        }

        return [
            "colunas" => $colunas,
            "dados" => $dados,
        ];
    }

    public function getMediaPedidos($codusuario)
    {
        $totalpedidos = 0;
        $codfornecedor = null;

        $usuariosVO = new UsuariosVO();
        $usuariosVO->codusuario = $codusuario;
        $usuarios = new Usuarios();
        $usuarios->listarDadosAMF($usuariosVO);
        $usuario = $usuarios->result[0];

        if ($usuario->codcolaboradorpadrao) {
            $codfornecedor = $usuario->codcolaboradorpadrao;
        }

        $pedidoVendas = new PedidoVendas();
        $pedidoVendas->getListToDashboard($codfornecedor);

        foreach ($pedidoVendas->result as $key => $value) {
            $totalpedidos += $value->valorfinal;
        }

        $media = 0;
        if (getCounter($pedidoVendas->result) > 0) {
            $media = ($totalpedidos / getCounter($pedidoVendas->result));
        }

        return "{$this->getCurrencyPrefix()} " . $this->getCurrencyFormat($media);
    }

    public function getFilesSize()
    {
        return $this->readableBytes($this->getDirSize(DIRFILES . ConexaoPadrao::getSchema()));
    }

    public function getFotosSize()
    {
        return $this->readableBytes($this->getDirSize(DIRFOTOS . ConexaoPadrao::getSchema()));
    }

    public function getDbSchemaSize()
    {
        return $this->readableBytes($this->getSchemaSize());
    }

    public function getTotalSystemSize()
    {

        $sum = 0;
        // calcula banco
        $sum += $this->getSchemaSize();

        // calcula fotos
        $sum += $this->getDirSize(DIRFOTOS . ConexaoPadrao::getSchema());

        // calcula files
        $sum += $this->getDirSize(DIRFILES . ConexaoPadrao::getSchema());

        return $this->readableBytes($sum);
    }

    public function getQtdPedidos($codusuario)
    {
        $codfornecedor = null;

        $usuariosVO = new UsuariosVO();
        $usuariosVO->codusuario = $codusuario;
        $usuarios = new Usuarios();
        $usuarios->listarDadosAMF($usuariosVO);
        $usuario = $usuarios->result[0];

        if ($usuario->codcolaboradorpadrao) {
            $codfornecedor = $usuario->codcolaboradorpadrao;
        }

        $pedidoVendas = new PedidoVendas();
        $pedidoVendas->getListToDashboard($codfornecedor);
        return $this->formatNumberToDashboard(getCounter($pedidoVendas->result));
    }

    public function getTotalProdutos($codusuario)
    {
        $totalprodutos = 0;
        $codfornecedor = null;

        $usuariosVO = new UsuariosVO();
        $usuariosVO->codusuario = $codusuario;
        $usuarios = new Usuarios();
        $usuarios->listarDadosAMF($usuariosVO);
        $usuario = $usuarios->result[0];

        if ($usuario->codcolaboradorpadrao) {
            $codfornecedor = $usuario->codcolaboradorpadrao;
        }

        $produtosPedidoVendas = new ProdutosPedidoVendas();
        $produtosPedidoVendas->getListToDashboard($codfornecedor);

        foreach ($produtosPedidoVendas->result as $key => $value) {
            $totalprodutos += $value->valortotalcomdesconto;
        }

        return "{$this->getCurrencyPrefix()} " . $this->getCurrencyFormat($totalprodutos);
    }

    public function getQtdProdutos($codusuario)
    {
        $qtdprodutos = 0;
        $codfornecedor = null;

        $usuariosVO = new UsuariosVO();
        $usuariosVO->codusuario = $codusuario;
        $usuarios = new Usuarios();
        $usuarios->listarDadosAMF($usuariosVO);
        $usuario = $usuarios->result[0];

        if ($usuario->codcolaboradorpadrao) {
            $codfornecedor = $usuario->codcolaboradorpadrao;
        }

        $produtosPedidoVendas = new ProdutosPedidoVendas();
        $produtosPedidoVendas->getListToDashboard($codfornecedor);

        foreach ($produtosPedidoVendas->result as $key => $value) {
            $qtdprodutos += $value->quantidade;
        }

        return $this->formatNumberToDashboard($qtdprodutos);
    }

    public function getTotalProdutosAtivos($codusuario)
    {

        $produtos = new Produtos();
        $produtos->totalProdutosAtivosDashboard();

        return $this->formatNumberToDashboard($produtos->get('total'));
    }

    public function getTotalClientes($codusuario)
    {
        $cadastros = new Cadastros();
        $cadastros->getListTotal();
        return $this->formatNumberToDashboard($cadastros->get("total"));
    }

    public function getTotalClientesMes($codusuario)
    {
        $cadastros = new Cadastros();
        $cadastros->getClientesMes();
        return $this->formatNumberToDashboard(getCounter($cadastros->result));
    }

    public function getTotalEmails($codusuario)
    {
        $emails = new Emails();
        $emails->getListToDashboard();
        return $this->formatNumberToDashboard($emails->get("total"));
    }

    public function getTotalAvaliacoes($codusuario)
    {
        $avaliacoesProdutos = new AvaliacoesProdutos();
        $avaliacoesProdutos->getListToDashboard();
        return $this->formatNumberToDashboard(getCounter($avaliacoesProdutos->result));
    }

    public function getStopedCars($codusuario)
    {
        $stopedcars = 0;

        $itensOpenCart = new ItensOpenCart();
        $itensOpenCart->getListToDashboard();

        foreach ($itensOpenCart->result as $key => $value) {
            $stopedcars += $value->quantidade;
        }

        return $this->formatNumberToDashboard($stopedcars);
    }

    public function getTotalFuncionarios($codusuario)
    {
        $usuariosVO = new UsuariosVO();
        $usuariosVO->codusuario = $codusuario;
        $usuarios = new Usuarios();
        $usuarios->listarDadosAMF($usuariosVO);

        $usuario = $usuarios->result[0];

        $vo = new FuncionariosVO();

        if ($usuario->codcadastro) {
            $vo->codcliente = $usuario->codcadastro;
        }

        $funcionarios = new Funcionarios();
        $funcionarios->getListToDashboard($vo);
        return $this->formatNumberToDashboard(getCounter($funcionarios->result));
    }

    public function getTotalEmpresas($codusuario)
    {
        $cadastros = new Cadastros();
        $cadastros->getListTotal();
        return $this->formatNumberToDashboard($cadastros->get("total"));
    }

    public function getTotalMovimentosEpi($codusuario)
    {
        $usuariosVO = new UsuariosVO();
        $usuariosVO->codusuario = $codusuario;
        $usuarios = new Usuarios();
        $usuarios->listarDadosAMF($usuariosVO);

        $usuario = $usuarios->result[0];

        $vo = new MovimentosEpiVO();

        if ($usuario->codcadastro) {
            $vo->codcliente = $usuario->codcadastro;
        }

        $movimentosEpi = new MovimentosEpi();
        $movimentosEpi->getListToDashboard($vo);
        return $this->formatNumberToDashboard(getCounter($movimentosEpi->result));
    }

    public function getPricipaisMotivosMovimentos($codusuario)
    {

        $usuariosVO = new UsuariosVO();
        $usuariosVO->codusuario = $codusuario;
        $usuarios = new Usuarios();
        $usuarios->listarDadosAMF($usuariosVO);

        $usuario = $usuarios->result[0];
        $vo = new MovimentosEpiVO();

        if ($usuario->codcadastro) {
            $vo->codcliente = $usuario->codcadastro;
        }

        $motivos = new MovimentosEpi();
        $motivos->getListMotivosToDashboard($vo);

        $colunas = [
            ["field" => "descricao", "label" => "Descrição"],
            ["field" => "qtditens", "label" => "Quantidade"],
        ];

        $dados = [];

        foreach ($motivos->result as $item) {
            $item->qtditens = (int) $item->qtditens;
            array_push($dados, $item);
        }

        return [
            "colunas" => $colunas,
            "dados" => $dados,
        ];
    }

    public function getEvolucaoMovimentos6Meses($codusuario)
    {
        $usuariosVO = new UsuariosVO();
        $usuariosVO->codusuario = $codusuario;
        $usuarios = new Usuarios();
        $usuarios->listarDadosAMF($usuariosVO);

        $usuario = $usuarios->result[0];

        $vo = new MovimentosEpiVO();

        if ($usuario->codcadastro) {
            $vo->codcliente = $usuario->codcadastro;
        }

        $movimentosEpi = new MovimentosEpi();
        $movimentosEpi->getListToDashboardGraph($vo);

        $colunas = [
            ["field" => "mes", "label" => "Mês"],
            ["field" => "qtditens", "label" => "Quantidade"],
        ];

        $dados = [];

        foreach ($movimentosEpi->result as $item) {
            $item->mes = $this->getMonth(($item->mes - 1));
            $item->qtditens = (int) $item->qtditens;
            array_push($dados, $item);
        }

        return [
            "colunas" => $colunas,
            "dados" => $dados,
        ];
    }

    public function getFornecedoresPorEstado($codusuario)
    {
        $fornecedores = new Fornecedores();
        $fornecedores->getListToDashboardMap();

        $colunas = [
            ["field" => "state", "label" => "Estado"],
            ["field" => "qtditens", "label" => "Quantidade"],
        ];

        $dados = [];

        foreach ($fornecedores->result as $item) {
            $item->state = [
                "v" => "BR-" . $item->sigla,
                "f" => $item->estado,
            ];
            $item->qtditens = (int) $item->qtdfornecedores;
            array_push($dados, $item);
        }

        return [
            "colunas" => $colunas,
            "dados" => $dados,
        ];
    }

    public function getQtdPedidosPorEtapa($codusuario)
    {
        $codfornecedor = null;

        $usuariosVO = new UsuariosVO();
        $usuariosVO->codusuario = $codusuario;
        $usuarios = new Usuarios();
        $usuarios->listarDadosAMF($usuariosVO);
        $usuario = $usuarios->result[0];

        if ($usuario->codcolaboradorpadrao) {
            $codfornecedor = $usuario->codcolaboradorpadrao;
        }

        $etapas = new EtapasPedidos();
        $etapas->getListToDashboard($codfornecedor);

        $colunas = [
            ["field" => "descricao", "label" => "Descrição"],
            ["field" => "qtditens", "label" => "Quantidade"],
        ];

        $dados = [];

        foreach ($etapas->result as $item) {
            $item->qtditens = (int) $item->qtditens;
            array_push($dados, $item);
        }

        return [
            "colunas" => $colunas,
            "dados" => $dados,
        ];
    }

    public function getQtdPedidosPorFornecedor($codusuario)
    {
        $vo = new FornecedoresVO();
        $fornecedores = new Fornecedores();
        $fornecedores->getListToDashboard($vo);

        $colunas = [
            ["field" => "descricao", "label" => "Descrição"],
            ["field" => "qtditens", "label" => "Quantidade"],
        ];

        $dados = [];

        foreach ($fornecedores->result as $item) {
            $item->qtditens = (int) $item->qtditens;
            array_push($dados, $item);
        }

        return [
            "colunas" => $colunas,
            "dados" => $dados,
        ];
    }

    public function getRankingFornecedores($codusuario)
    {
        $vo = new FornecedoresVO();
        $fornecedores = new Fornecedores();
        $fornecedores->getListToDashboardRanking($vo);

        $colunas = [
            ["field" => "descricao", "label" => "Razão"],
            ["field" => "qtditens", "label" => "Quantidade"],
        ];

        $dados = [];

        foreach ($fornecedores->result as $item) {
            $item->qtditens = (int) $item->qtditens;

            if ($item->qtditens == 0) {
                continue;
            }

            array_push($dados, $item);
        }

        return [
            "colunas" => $colunas,
            "dados" => $dados,
        ];
    }

    public function getMovimentosCaixas($codusuario)
    {

        $model = new Lancamentos();
        $model->movimentoCaixaMesDashbord();

        $colunas = [
            ["field" => "caixas", "label" => "Caixas"],
            ["field" => "valor", "label" => "Valor"],
        ];

        $dados = [];

        foreach ($model->result as $item) {
            $item->valor = (float) $item->valor;
            array_push($dados, $item);
        }

        return [
            "colunas" => $colunas,
            "dados" => $dados,
        ];
    }

    public function getTotalTreinosMes($codusuario)
    {
        $vo = new AvaliacoesColetivasVO();
        $avaliacoes = new AvaliacoesColetivas();
        $avaliacoes->getListToDashboard($vo);

        return $this->formatNumberToDashboard(getCounter($avaliacoes->result));
    }

    public function getTotalAvaliacoesIndividuaisMes($codusuario)
    {
        $vo = new AvaliacoesIndividuaisVO();
        $avaliacoes = new AvaliacoesIndividuais();
        $avaliacoes->getListToDashboard($vo);

        return $this->formatNumberToDashboard(getCounter($avaliacoes->result));
    }

    public function getAtletasEnvolvidosMes($codusuario)
    {
        $vo = new AvaliacoesColetivasVO();
        $avaliacoes = new AvaliacoesColetivas();
        $avaliacoes->getListToDashboardAtletas($vo);

        return $this->formatNumberToDashboard(getCounter($avaliacoes->result));
    }

    public function getAtletasMaiorPresencaTreinos($codusuario)
    {
        $vo = new AvaliacoesColetivasVO();
        $avaliacoes = new AvaliacoesColetivas();
        $avaliacoes->getListToDashboardAtletas($vo);

        $colunas = [
            ["field" => "atleta", "label" => "Atleta"],
            ["field" => "qtdtreinos", "label" => "Quantidade"],
        ];

        $dados = [];

        foreach ($avaliacoes->result as $i => $item) {
            if ($i > 9) {
                break;
            }

            $item->qtdtreinos = (int) $item->qtdtreinos;
            array_push($dados, $item);
        }

        return [
            "colunas" => $colunas,
            "dados" => $dados,
        ];
    }

    public function getPorcentagemEspacoOcupado($codusuario)
    {
        $sum = 0;
        $sum += $this->getSchemaSize();
        $sum += $this->getDirSize(DIRFOTOS . ConexaoPadrao::getSchema());
        $sum += $this->getDirSize(DIRFILES . ConexaoPadrao::getSchema());

        $total = (float) $this->getValParameter("totaldiscosistema");

        return [
            "atual" => $this->readableBytes($sum),
            "total" => $this->readableBytes($total),
            "porcentagem" => ($sum > 0 ? ($sum / $total) * 100 : 0),
        ];
    }

    public function getTotalAniversariantes($codusuario)
    {
        $cadastros = new Cadastros();
        $cadastros->getAniversariantesToDashboard(new CadastrosVO());

        return $cadastros->get("qtdeaniversariantes");
    }

    public function getQuantidadePedidosCompraPorStatus($codusuario)
    {
        $codfornecedor = null;

        $usuariosVO = new UsuariosVO();
        $usuariosVO->codusuario = $codusuario;
        $usuarios = new Usuarios();
        $usuarios->listarDadosAMF($usuariosVO);
        $usuario = $usuarios->result[0];

        if ($usuario->codcolaboradorpadrao) {
            $codfornecedor = $usuario->codcolaboradorpadrao;
        }

        $pedidoCompras = new PedidoCompras();
        $pedidoCompras->getQuantidadePorStatusToDashboard($codfornecedor);

        $colunas = [
            ["field" => "etapa", "label" => "Etapa"],
            ["field" => "qtditens", "label" => "Quantidade"],
        ];

        $dados = [];

        foreach ($pedidoCompras->result as $item) {
            $item->qtditens = (int) $item->quantpedidos;
            array_push($dados, $item);
        }

        return [
            "colunas" => $colunas,
            "dados" => $dados,
        ];
    }

    public function getQuantidadePedidosCompra($codusuario)
    {
        $codfornecedor = null;

        $usuariosVO = new UsuariosVO();
        $usuariosVO->codusuario = $codusuario;
        $usuarios = new Usuarios();
        $usuarios->listarDadosAMF($usuariosVO);
        $usuario = $usuarios->result[0];

        if ($usuario->codcolaboradorpadrao) {
            $codfornecedor = $usuario->codcolaboradorpadrao;
        }

        $pedidoCompras = new PedidoCompras();
        $pedidoCompras->getQuantidadeToDashboard($codfornecedor);

        return $this->formatNumberToDashboard($pedidoCompras->get("quantpedidos"));
    }

    public function getMediaPedidosCompra($codusuario)
    {
        $codfornecedor = null;

        $usuariosVO = new UsuariosVO();
        $usuariosVO->codusuario = $codusuario;
        $usuarios = new Usuarios();
        $usuarios->listarDadosAMF($usuariosVO);
        $usuario = $usuarios->result[0];

        if ($usuario->codcolaboradorpadrao) {
            $codfornecedor = $usuario->codcolaboradorpadrao;
        }

        $pedidoCompras = new PedidoCompras();
        $pedidoCompras->getTicketMedioToDashboard($codfornecedor);

        return "{$this->getCurrencyPrefix()} " . $this->getCurrencyFormat($pedidoCompras->get("mediapedidos"));
    }

    public function getMediaPedidosCompraPorFornecedor($codusuario)
    {
        $codfornecedor = null;

        $usuariosVO = new UsuariosVO();
        $usuariosVO->codusuario = $codusuario;
        $usuarios = new Usuarios();
        $usuarios->listarDadosAMF($usuariosVO);
        $usuario = $usuarios->result[0];

        if ($usuario->codcolaboradorpadrao) {
            $codfornecedor = $usuario->codcolaboradorpadrao;
        }

        $pedidoCompras = new PedidoCompras();
        $pedidoCompras->getTicketMedioPorFornecedorToDashboard($codfornecedor);

        $colunas = [
            ["field" => "fornecedor", "label" => "Fornecedor"],
            ["field" => "mediapedidos", "label" => "Média"],
        ];

        $dados = [];

        foreach ($pedidoCompras->result as $item) {
            $item->mediapedidos = "{$this->getCurrencyPrefix()} " . $this->getCurrencyFormat($item->mediapedidos);
            array_push($dados, $item);
        }

        return [
            "colunas" => $colunas,
            "dados" => $dados,
        ];
    }

    public function getTotalTicketsPorStatus($codusuario)
    {
        $codfornecedor = null;

        $usuariosVO = new UsuariosVO();
        $usuariosVO->codusuario = $codusuario;
        $usuarios = new Usuarios();
        $usuarios->listarDadosAMF($usuariosVO);
        $usuario = $usuarios->result[0];

        if ($usuario->codcolaboradorpadrao) {
            $codfornecedor = $usuario->codcolaboradorpadrao;
        }

        $vo = new TicketsAtendimentoVO();
        $vo->codatendente = $codfornecedor;
        $vo->dataaberturainicial = date("Y-m-d", strtotime("-30 days"));
        $vo->dataaberturafinal = date("Y-m-d");
        $model = new TicketsAtendimento();
        $model->listarDadosDashboardPorStatus($vo);

        $colunas = [
            ["field" => "status", "label" => "Status"],
            ["field" => "qtdtickets", "label" => "Quantidade"],
        ];

        $dados = [];

        foreach ($model->result as $item) {
            $item->qtdtickets = (int) $item->qtdtickets;
            array_push($dados, $item);
        }

        return [
            "colunas" => $colunas,
            "dados" => $dados,
        ];
    }

    public function getHistoricoTicketsPorStatus($codusuario)
    {
        $codfornecedor = null;

        $usuariosVO = new UsuariosVO();
        $usuariosVO->codusuario = $codusuario;
        $usuarios = new Usuarios();
        $usuarios->listarDadosAMF($usuariosVO);
        $usuario = $usuarios->result[0];

        if ($usuario->codcolaboradorpadrao) {
            $codfornecedor = $usuario->codcolaboradorpadrao;
        }

        $vo = new TicketsAtendimentoVO();
        $vo->codatendente = $codfornecedor;
        $model = new TicketsAtendimento();
        $model->listarDadosDashboardPorStatus($vo);

        $colunas = [
            ["field" => "status", "label" => "Status"],
            ["field" => "qtdtickets", "label" => "Quantidade"],
        ];

        $dados = [];

        foreach ($model->result as $item) {
            $item->qtdtickets = (int) $item->qtdtickets;
            array_push($dados, $item);
        }

        return [
            "colunas" => $colunas,
            "dados" => $dados,
        ];
    }

    public function getTotalTickets($codusuario)
    {
        $codfornecedor = null;

        $usuariosVO = new UsuariosVO();
        $usuariosVO->codusuario = $codusuario;
        $usuarios = new Usuarios();
        $usuarios->listarDadosAMF($usuariosVO);
        $usuario = $usuarios->result[0];

        if ($usuario->codcolaboradorpadrao) {
            $codfornecedor = $usuario->codcolaboradorpadrao;
        }

        $vo = new TicketsAtendimentoFilterVO();
        $vo->codatendente = $codfornecedor;
        $model = new TicketsAtendimento();
        $model->listarDadosAMF($vo);

        return $this->formatNumberToDashboard(getCounter($model->result));
    }

    public function getTotalTicketsPorAtendente($codusuario)
    {
        $model = new TicketsAtendimento();
        $model->listarDadosDashboardPorAtendente(new TicketsAtendimentoVO());

        $colunas = [
            ["field" => "atendente", "label" => "Atendente"],
            ["field" => "qtdtickets", "label" => "Quantidade"],
        ];

        $dados = [];

        foreach ($model->result as $item) {
            $item->qtdtickets = (int) $item->qtdtickets;
            array_push($dados, $item);
        }

        return [
            "colunas" => $colunas,
            "dados" => $dados,
        ];
    }

    public function getTotalTicketsPorDepartamento($codusuario)
    {
        $model = new TicketsAtendimento();
        $model->listarDadosDashboardPorDepartamento(new TicketsAtendimentoVO());

        $colunas = [
            ["field" => "departamento", "label" => "Departamento"],
            ["field" => "qtdtickets", "label" => "Quantidade"],
        ];

        $dados = [];

        foreach ($model->result as $item) {
            $item->qtdtickets = (int) $item->qtdtickets;
            array_push($dados, $item);
        }

        return [
            "colunas" => $colunas,
            "dados" => $dados,
        ];
    }

    // Utilitários
    // private function getCurrencyFormat($value, $ret_empty = false, $decimal = 2)
    // {
    //     $val = number_format((float) $value, $decimal, ',', '.');
    //     if ($ret_empty == true) {
    //         return (str_pad("0,", $decimal + 2, 0, STR_PAD_RIGHT) == $val ? '' : $val);
    //     }
    //     return $val;
    // }

    // private function getMonth(int $index)
    // {
    //     if ($index > 11) {
    //         return "";
    //     }

    //     $arrMonth = array();
    //     $arrMonth[] = "Janeiro";
    //     $arrMonth[] = "Fevereiro";
    //     $arrMonth[] = "Março";
    //     $arrMonth[] = "Abril";
    //     $arrMonth[] = "Maio";
    //     $arrMonth[] = "Junho";
    //     $arrMonth[] = "Julho";
    //     $arrMonth[] = "Agosto";
    //     $arrMonth[] = "Setembro";
    //     $arrMonth[] = "Outubro";
    //     $arrMonth[] = "Novembro";
    //     $arrMonth[] = "Dezembro";

    //     return $arrMonth[$index];
    // }

    //
    public function getTotalFalhaProdutosMarketplace($codusuario)
    {
        $produtosMarketPlaces = new ProdutosMarketPlaces();
        $produtosMarketPlaces->listFalhaSincronizacao();
        return $this->formatNumberToDashboard($produtosMarketPlaces->get("total"));
    }

    public function getTotalProdutosMarketplaceAguardando($codusuario)
    {
        $produtosMarketPlaces = new ProdutosMarketPlaces();
        $produtosMarketPlaces->listAguardandoSincronizacao();
        return $this->formatNumberToDashboard($produtosMarketPlaces->get("total"));
    }

    public function getTotalProdutosMarketplaceSincronizadosDia($codusuario)
    {
        $produtosMarketPlaces = new ProdutosMarketPlaces();
        $produtosMarketPlaces->listSincronizadosDia();
        return $this->formatNumberToDashboard($produtosMarketPlaces->get("total"));
    }

    public function getQuantidadeProdutosCheckin($codusuario)
    {
        $usuariosVO = new UsuariosVO();
        $usuariosVO->codusuario = $codusuario;
        $usuarios = new Usuarios();
        $usuarios->listarDadosAMF($usuariosVO);

        $usuario = $usuarios->result[0];

        $vo = new CheckinMercadoriasVO();

        if ($usuario->codcadastro) {
            $vo->codcadastro = $usuario->codcadastro;
        }

        $model = new CheckinMercadorias();
        $model->listarDadosDashboard($vo);
        return $this->formatNumberToDashboard($model->get("estoque"));
    }

    public function getTotalCreditoClientes($codusuario)
    {
        $cadastros = new Cadastros();
        $cadastros->getTotalCreditos();

        return "{$this->getCurrencyPrefix()} " . $this->getCurrencyFormat($cadastros->get("total"));

    }

    public function getTotalPedidosPorcentagem($codusuario)
    {
        $pedidoVendas = new PedidoVendas();
        $pedidoVendas->getTotalSelloutDashboard();

        return [
            "valor" => "{$this->getCurrencyPrefix()} {$this->getCurrencyFormat($pedidoVendas->get("valorpedido"))}",
            "porcentagem" => "{$this->getCurrencyFormat($pedidoVendas->get("porcentagem"))} %",
        ];
    }

    public function getTotalPedidosOrcadosRealizadosPorcentagem($codusuario)
    {
        $pedidoVendas = new PedidoVendas();
        $pedidoVendas->getTotalSelloutDashboard();

        return [
            "item1" => [
                "nome" => "Orçado",
                "valor" => "{$this->getCurrencyPrefix()} {$this->getCurrencyFormat($pedidoVendas->get("valororcamento"))}",
            ],
            "item2" => [
                "nome" => "Realizado",
                "valor" => "{$this->getCurrencyPrefix()} {$this->getCurrencyFormat($pedidoVendas->get("valorpedido"))}",
            ],
            "porcentagem" => "{$this->getCurrencyFormat($pedidoVendas->get("porcentagem"))} %",
        ];
    }

    public function getRankingAnaliticoFornecedores($codusuario)
    {
        $vo = new FornecedoresVO();
        $fornecedores = new Fornecedores();
        $fornecedores->getListToDashboardRankingAnalitico($vo);

        $colunas = [
            ["field" => "descricao", "label" => "Razão"],
            ["field" => "qtditens", "label" => "Qtde."],
            ["field" => "valorfinal", "label" => "Total ({$this->getCurrencyPrefix()})"],
            ["field" => "porcentagem", "label" => "% Total"],
        ];

        $dados = [];

        foreach ($fornecedores->result as $item) {
            $item->qtditens = (int) $item->qtditens;

            // if($item->qtditens == 0) {
            //     continue;
            // }

            $item->valorfinal = $this->getCurrencyFormat($item->valorfinal);
            $item->porcentagem = $this->getCurrencyFormat($item->porcentagem);
            array_push($dados, $item);
        }

        return [
            "colunas" => $colunas,
            "dados" => $dados,
        ];
    }

}
