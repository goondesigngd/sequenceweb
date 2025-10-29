<?php

class Workflow extends ADAO {

    public function sendWorkFlow(WorkflowVO $dados) {

        // pegar os dados do smtp do cadastro da loja
        if ($dados -> codloja) {

            $lojasVO = new LojasVO();
            $lojasVO -> codloja = $dados -> codloja;

            $lojas = new Lojas();
            $lojas -> listarDadosSendMail($lojasVO);

            $mailManagerVO = new MailManagerVO();
            $mailManagerVO -> setSubject($dados -> assunto);
            $mailManagerVO -> setMailTo($dados -> to);
            $mailManagerVO -> setNameMailTo($dados -> to);
            $mailManagerVO -> setHost($lojas -> result[0] -> host);
            $mailManagerVO -> setPort($lojas -> result[0] -> port);
            $mailManagerVO -> setAuthentication($lojas -> result[0] -> authentication);
            $mailManagerVO -> setUsername($lojas -> result[0] -> username);
            $mailManagerVO -> setPassword($lojas -> result[0] -> password);
            $mailManagerVO -> setSecure($lojas -> result[0] -> secure);
            $mailManagerVO -> setMailFrom($lojas -> result[0] -> emailremetente);
            $mailManagerVO -> setFrom($lojas -> result[0] -> emailremetente);

            $mailManager = new MailManager();
            $mailManager -> sendMail($mailManagerVO, $dados -> conteudo);
        }

    }

}
