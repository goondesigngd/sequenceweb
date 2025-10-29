</br>
<font face="Verdana, Arial, sans-serif" size="2" align="center" color="#999" style="font-size:9px;">
<p style="padding: 0; margin: 0; margin: none;"><span style="text-transform:uppercase; ">{{$lojas -> get('razao')}}</span> &eacute; respons&aacute;vel pelo conte&uacute;do deste e-mail.</p>
<p style="padding: 0; margin: 0; margin: none;">{{$lojas -> get('endereco')}}, {{$lojas -> get('numero')}} - {{$lojas -> get('complemento')}} | {{$lojas -> get('fone')}} | <a href="mailto:{{$lojas ->get('email')}}"> {{$lojas -> get('email')}}</a></p>
<p style="padding: 0; margin: 0; margin: none;">Enviado para o email {{$emailsNewsletters -> get('email')}} </p>
</font>
