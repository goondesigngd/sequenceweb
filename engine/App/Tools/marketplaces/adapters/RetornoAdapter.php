<?php

namespace Marketplaces\adapters;

use Marketplaces\interfaces\MarketplaceAdapterReceiverInterface;
use Marketplaces\models\Retorno;

class RetornoAdapter implements MarketplaceAdapterReceiverInterface
{

    public function fromB2W($data)
    {

    }

    public function fromMercadoLivre($data)
    {

        $retorno = new Retorno();
        $retorno->setSuccess(true);

        if (isset($data['body'])) {

            if (isset($data['body']->message)) {
                $retorno->setMsg($data['body']->message);
                $retorno->setSuccess(false);
            }

            foreach ($data['body'] as $key => $value) {
                # code...

                if (isset($data['body']->cause)) {

                    for ($iCause = 0; $iCause < getCounter($data['body']->cause); $iCause++) {
                        # code...

                        $retorno->setMsg($data['body']->cause[$iCause]->message . "\r\n\r\n");
                        $retorno->setSuccess(false);

                    }

                }

                if (isset($data['body']->warnings)) {

                    for ($iCause = 0; $iCause < getCounter($data['body']->warnings); $iCause++) {
                        # code...

                        $retorno->setMsg($data['body']->warnings[$iCause]->message . "\r\n\r\n");
                        $retorno->setSuccess(false);

                    }

                }

                break;
            }

        }

        return $retorno;
    }

    public function fromViaVarejo($data)
    {

    }

}
