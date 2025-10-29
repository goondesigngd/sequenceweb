<?php

/**
 * TABELA DE OPCOES DE SELECAO
 */

class EtapasPedidosVO extends AVO
{

    /**
     * CHAVE PRIMÁRIA
     */
    public $codetapapedido;
    /**
     * nome da etapa
     */
    public $descricao;
    /**
     * titulo da etapa, usado como subject de email
     */
    public $titulo;
    /**
     * sequencia, ordem como devera se exibido e inserido no pedido
     */
    public $sequencia;
    /**
     * modelo, recebe um HTML para envio a cada inclusao de etapa no pedido
     */
    public $modeloemail;

    /**
     * Tipocontrole para filtro nos pedidos
     * 1 = Externo (utilizados por APIs)
     * 2 = Interno (utilizados somente pelo usuário do sistema)
     * 3 = Ambos (utilizado pelos dois)
     */
    public $tipocontrole;
    /**
     * enviaemailcliped = envia email para o cliente do pedido
     */
    public $enviaemailcliped;
    /**
     * enviaemaillojped = envia email para o loja do pedido
     */
    public $enviaemaillojped;

    /**
     * enviaemaillojped = envia email para o vendedor do pedido
     */
    public $enviaemailvendped;

    /**
     * Possibilita a relação entre os gateway de pagamento e o sistema
     */
    public $statusexterno;

    /**
     * Exige que o código de postagem seja fixado nas relacoes de etapas do pedido.
     */
    public $informapostagem;

    /**
     * Texto de instrucao para notificação do destinatário.
     */
    public $instrucao;

    /**
     * @var color
     */
    public $color;

    /**
     * @var habilita opção de mensagem ao comprador em relacoe etapas pedidos
     */
    public $permitemensagemcomprador;

    /**
     * @var Mostra produtos nas notificacoes de troca de etapas
     */
    public $listarprodutos;

    /**
     * @var Fluxo de Estoque das Etapas dos Pedido Vendas
     * 1 = Entrada
     * 2 = Saída
     * 3 = Nenhum
     */
    public $fluxoestoque;

    /**
     * Exige que o código de postagem seja fixado nas relacoes de etapas do pedido.
     */
    public $envialinkboleto;

    /**
     * enviaanexopedido
     */
    public $enviaanexopedido;

    /**
     * 1 = Nada
     * 2 = Bloqueia
     * 3 = Libera
     */
    public $acaoorcamentovenda;

    public $tipomovimentocheckinmercadoria;

    /**
     * @var Tipo de Estoque das Etapas dos Pedido Vendas
     * 1 = Físico
     * 2 = Virtual
     */
    public $tipoestoque;

    public $diasprazo;

}
