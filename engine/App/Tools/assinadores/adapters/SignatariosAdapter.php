<?php

namespace AssinadoresApi\adapters;

use AssinadoresApi\interfaces\AssinadoresApiAdapterSendInterface;

class SignatariosAdapter implements AssinadoresApiAdapterSendInterface
{

    public function toD4Sign(array $arr_data)
    {

        $arr_signers = array();

        //dd($arr_data);

        foreach ($arr_data as $item) {

            $arr_item = array();

            $arr_item["email"] = $item->email;
            $arr_item["act"] = $item->act;
            $arr_item["foreign"] = $item->foreign;
            $arr_item["certificadoicpbr"] = $item->certificadoicpbr;
            $arr_item["assinatura_presencial"] = $item->assinatura_presencial;
            $arr_item["docauth"] = $item->docauth;
            $arr_item["docauthandselfie"] = $item->docauthandselfie;
            $arr_item["embed_methodauth"] = $item->embed_methodauth;
            $arr_item["embed_smsnumber"] = $item->embed_smsnumber;
            $arr_item["upload_allow"] = $item->upload_allow;
            $arr_item["upload_obs"] = $item->upload_obs;
            $arr_item["whatsapp_number"] = $item->whatsapp_number;
            $arr_item["auth_pix_nome"] = $item->auth_pix_nome;

            $arr_signers['signers'][] = $arr_item;
        }

        return json_encode($arr_signers);

    }

}
