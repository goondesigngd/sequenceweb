<?php

namespace AssinadoresApi\adapters;

use AssinadoresApi\interfaces\AssinadoresApiAdapterReceiverInterface;

class RetornoAdapter implements AssinadoresApiAdapterReceiverInterface
{

    public $msg_error;

    public function fromMelhorEnvio($data)
    {

    }

    public function fromFlixlog($data)
    {

        if (isset($data->message) && !empty($data->message)) {
            $this->msg_error = $data->message;
        }

        if (!empty($this->msg_error)) {
            return false;
        }

        return $data;

    }

    public function fromFrenet($data)
    {

        $this->msg_error = "";

        $arr_services = array();

        if (isset($data->ShippingSevicesArray) && getCounter($data->ShippingSevicesArray) > 0) {

            foreach ($data->ShippingSevicesArray as $key => $value) {

                if ($value->Error == true) {
                    $this->msg_error .= $value->Msg . " em " . $value->ServiceDescription . " | ";
                }

            }

            $arr_services = $data->ShippingSevicesArray;

        }

        if (!empty($this->msg_error)) {
            return false;
        }

        return $arr_services;

    }

}
