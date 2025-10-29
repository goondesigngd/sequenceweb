@php($icons_social = "")

</div>

        <center>
            <br />

            {!! $store_data !!}

            @if ($icons_social == false)

                <br />
                <font face="Verdana, Arial, sans-serif" size="2" align="center" color="#999" style="font-size:9px;">
                    <p style="padding: 0; margin: 0; margin: none;">Acompanhe {{$lojas->get('razao')}} nas redes sociais.</p>

                    <p style="padding:0; margin:0; margin:none;">

                    @if (!empty($lojas->get("facebook")))
                        <a href="{{$lojas->get('facebook')}}" target="_blank"><img src="{{ asset('img/social-icon-facebook.png', $lojas->get('rotanewsletters')) }}" alt="Facebook" width="32" /></a>
                    @endif

                    @if (!empty($lojas->get("canalyoutube")))
                        <a href="{{$lojas->get('canalyoutube')}}" target="_blank"><img src="{{ asset('img/social-icon-youtube.png', $lojas->get('rotanewsletters')) }}" alt="Youtube" width="32" /></a>
                    @endif

                    @if (!empty($lojas->get("linkedin")))
                        <a href="{{$lojas->get('inkedin')}}" target="_blank"><img src="{{ asset('img/social-icon-linkedin.png', $lojas->get('rotanewsletters')) }}" alt="Linkedin" width="32" /></a>
                    @endif

                    @if (!empty($lojas->get("instagram")))
                        <a href="{{$lojas->get('instagram')}}" target="_blank"><img src="{{ asset('img/social-icon-instagram.png', $lojas->get('rotanewsletters')) }}" alt="Instagram" width="32" /></a>
                    @endif

                    @if (!empty($lojas->get("whatsapp")))
                        <a href="{{$lojas->get('whatsapp')}}" target="_blank"><img src="{{ asset('img/social-icon-whatsapp.png', $lojas->get('rotanewsletters')) }}" alt="Whatsapp" width="32" /></a>
                    @endif

                    </p>
                <br />
                </font>

            @endif

            <font face="Verdana, Arial, sans-serif" size="1" align="center" color="#999" style="font-size:9px;">
                <a href="{{$descadastre}}" target="_blank">Descadastre-se</a> para n&atilde;o receber mais e-mails.
                <br />
                <a href="{{$descadastre}}" target="_blank">Unsubscribe</a> if you no longer wish to receive these emails.
                <br />
                <a href="{{$reativar}}" target="_blank">Reativar</a> para reativar o recebimento, se anteriormente cancelado.
                <br />
                <a href="{{$reativar}}" target="_blank">Reactivate</a> if you want to reactivate the email.
            </font>

            <br />
            <br />
            <font face="Verdana, Arial, sans-serif" size="1" align="center" color="#999" style="font-size:9px;">
            <p style="padding: 0; margin: 0; margin: none;">Sistema de newsletter Goon Tecnologia Ltda | <a href="http://www.goondesign.com.br" target="_blank">www.goondesign.com.br</a> | <a href="mailto:contato@goondesign.com.br">contato@goondesign.com.br</a></p>
            </font>
            @if ($setlinkremote != false)
                <img src="{{$analize_visto}}" alt="checker" />
            @endif
        </center>

    </body>
</html>
