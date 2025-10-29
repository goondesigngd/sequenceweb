<!DOCTYPE HTML>
<html>
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<title>Agendamento de newsletter</title>
	</head>
	<body>

		<table border="0" cellpadding="0" cellspacing="0" style="width: 100%">
			<tr>
				<td>
				<div style="background-color: #B9D3EE; padding: 10px;  margin: 0px; font-family: Arial, Helvetica, sans-serif; ">
					<p style="padding: 0px; margin: 0px; font-size: 20px; color: #104E8B; ">
						<strong>Início dos disparos de newsletter agendada</strong>
					</p>
					</center>
				</div></td>
			</tr>
			<tr>
				<td>
				<div style="padding: 10px; margin: 0px; border:solid 1px; border-color: #B9D3EE; font-family: Arial, Helvetica, sans-serif;">

					<br/>

					<p style="padding: 0px; margin: 0px; color: #6E7B8B;">
						Houve um agendamento para o início de disparos desta newsletter.
						<br />
						Assim que o sistema finalizar os disparos para toda a lista de destinatários, enviaremos nova notifição.
					</p>

					<br/>
					<p style="padding: 0; margin: 0; margin: none; color: #6E7B8B;">
						Autor: <strong>{{$lojas -> result[0]->razao}}</strong>
					</p>
					<p style="padding: 0px; margin: 0px; color: #6E7B8B;">
						Assunto: <strong>{{$newsletters -> result[0] -> assunto}}</strong>
					</p>
					<p style="padding: 0px; margin: 0px; color: #6E7B8B;">
						Remetente: <strong>{{$newsletters -> result[0] -> nomeremetente}}</strong>
					</p>

					<p style="padding: 0px; margin: 0px; color: #6E7B8B;">
						Email Rem: <strong>{{$newsletters -> result[0] -> emailremetente}}</strong>
					</p>
					<p style="padding: 0px; margin: 0px; color: #6E7B8B;">
						Agendamento: <strong>{{$utils->formataDatas( $newsletters -> result[0]->dataagenda)}}</strong>
					</p>

					<br/>
				</div></td>
			</tr>
			<tr>
				<td>
				<div style="background-color: #B9D3EE; padding: 10px;  margin: 0px; font-family: Arial, Helvetica, sans-serif; ">
					<p style="padding: 0px; margin: 0px; font-size: 12px; color: #104E8B;">
						Sistema de WorkFlow Sequence
						<br/>
						Goon Design e Tecnologia Ltda
					</p>

				</div></td>
			</tr>
		</table>
	</body>
</html>