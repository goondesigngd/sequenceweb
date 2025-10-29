<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html lang="pt">
    <head>
        <meta http-equiv="Content-Type" content="text/html;charset=UTF-8">
        <title>{{$emailsNewsletters -> get('assunto')}}</title>
    </head>

	<body>

	<center>

        @if(isset($visualizar))
            <font face="Verdana, Arial, sans-serif" size="1" align="center" color="#999" style="font-size:9px;">  <a href="{{$visualizar}}" target="_blank">ver on-line</a></font><br/>
        @endif

		<font face="Verdana, Arial, sans-serif" size="1" align="center" color="#999" style="font-size:9px;"> Insira o email <a href="mailto:{{$mailManagerVO -> getMailFrom()}}"> {{$mailManagerVO -> getMailFrom()}}</a> em seus contatos.</font><br/>
        <font face="Verdana, Arial, sans-serif" size="1" align="center" color="#999" style="font-size:9px;"> Responda para <a href="mailto:{{$emailsNewsletters -> get('emailresposta')}}" >{{$emailsNewsletters -> get('emailresposta')}}</a></font>
        <br/><br/>

    </center>

<div style="margin:0;">
