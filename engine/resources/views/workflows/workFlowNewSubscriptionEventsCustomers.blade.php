<!DOCTYPE HTML>
<html>
	<head>
		<title></title>
	</head>
	<body>
		<center style="background: #EEE; margin: 0px; padding: 0px !important; font-size:12px;">
			<div style="background-color:#f5f7fa">
				<table align="center" style="border-collapse:collapse;table-layout:fixed;color:#b9b9b9;font-family:&quot;Open Sans&quot;,sans-serif">
					<tbody>
						<tr>
							<td style="padding:10px 0 5px 0;vertical-align:top" width="300">&nbsp;</td>
							<td style="text-align:right;padding:10px 0 5px 0;vertical-align:top" width="300">&nbsp;</td>
						</tr>
					</tbody>
				</table>

				<table align="center" style="border-collapse:collapse;table-layout:fixed;Margin-left:auto;Margin-right:auto;word-wrap:break-word;word-break:break-word;background-color:#ffffff;background-position:0px 0px;background-repeat:no-repeat">
					<tbody>
						<tr>
							<td style="font-size: 14px; line-height: 21px; padding: 0px; text-align: center; vertical-align: middle; color: rgb(95, 99, 101); font-family: &quot;Open Sans&quot;, sans-serif; height: 100px; border-color: rgb(169, 207, 84);" width="600">
							<div style="Margin-left:0px;Margin-right:0px;Margin-bottom:0px;">
								<div style="line-height:0px;font-size:1px"><img alt="Sistema de Gestão Sequence" src="{{get_logo(get_from_array($result_evento,'codloja'))}}" style="margin: 0px; padding: 0px; border: none; width: 200px;" width="200" />
								</div>
							</div></td>
						</tr>
					</tbody>
				</table>

				<table align="center" style="border-collapse:collapse;table-layout:fixed;Margin-left:auto;Margin-right:auto;word-wrap:break-word;word-break:break-word;background-color:#ffffff">
					<tbody>
						<tr>
							<td style="font-size:14px;line-height:21px;padding:0;text-align:left;vertical-align:top;color:#5F6365;font-family:&quot;Open Sans&quot;,sans-serif" width="600">
							<div style="Margin-left:20px;Margin-right:20px;Margin-top:24px">
								<div style="line-height:10px;font-size:1px">
									&nbsp;
								</div>
							</div>
							<div style="Margin-left:20px;Margin-right:20px;Margin-bottom:24px">
								<h2 style="Margin-top:0;Margin-bottom:0;font-style:normal;font-weight:normal;font-size:20px;line-height:32px;color:#666666;text-align:left;"><strong>Ol&aacute; {{$arr_values[$nome_participante]}},</strong></h2>

								<p style="Margin-top:16px;Margin-bottom:0;font-size:14px;line-height:24px;text-align:left; text-align: justify; word-wrap:break-word;">
									<span style="font-size:14px;">Obrigado por se cadastrar no evento <strong>{{get_from_array($result_evento,'titulo')}}</strong>.
										<br>
										<br>
										Recebemos sua inscri&ccedil;&atilde;o, mas agora &eacute; importante aguardar nosso retorno confirmando seus dados informados no formul&aacute;rio.</span>
								</p>

								<p style="Margin-top:16px;Margin-bottom:0;font-size:14px;line-height:24px;text-align:left; text-align: justify; word-wrap:break-word;">
									<span style="font-size:14px;">
										Número de Inscrição: <strong>{{$arr_values['autotoken']}}</strong></h2>
								</span>
								</p>

								<p style="Margin-top:16px;Margin-bottom:0;font-size:14px;line-height:24px;text-align:left; text-align: justify; word-wrap:break-word;">
									<span style="font-size:14px;">Desde j&aacute; agradecemos sua inscri&ccedil;&atilde;o em nosso evento.</span>
								</p>

								<p style="Margin-top:16px;Margin-bottom:0;font-size:14px;line-height:24px;text-align:left; text-align: justify; word-wrap:break-word;">
									<span style="font-size:14px;">Att,
									<br>
									Equipe <strong>{{get_from_array($result_lojas,'fantasia')}}</strong>.
								</span>
								</p>

							</div></td>
						</tr>
					</tbody>
				</table>

				<table align="center" style="border-collapse:collapse;table-layout:fixed;Margin-left:auto;Margin-right:auto;word-wrap:break-word;word-break:break-word;background-color:#ffffff">
					<tbody>
						<tr>
							<td style="font-size: 14px; line-height: 21px; padding: 0px; text-align: left; vertical-align: top; color: rgb(95, 99, 101); font-family: &quot;Open Sans&quot;, sans-serif; background-color: rgb(169, 207, 84);" width="600">
							<div style="Margin-left:20px;Margin-right:20px;Margin-bottom:24px">
								<div style="text-align:center">
									<p style="margin-top: 16px; margin-bottom: 0px; font-size: 14px; line-height: 24px; word-wrap: break-word;">
										<span style="color:#FFFFFF;"><span style="font-size:11px;">Para saber mais sobre o evento acesse: {{get_from_array($result_lojas,'site')}}
												<br />
												Evento organizado por: {{get_from_array($result_lojas,'razao')}}
												<br />
												{{get_from_array($result_lojas,'cidade')}} - {{get_from_array($result_lojas,'sigla')}}
												<br />
												E-mail: {{get_from_array($result_lojas,'email')}} </span></span>
									</p>
								</div>
							</div></td>
						</tr>
					</tbody>
				</table>
				<table align="center" style="border-collapse:collapse;table-layout:fixed;color:#b9b9b9;font-family:&quot;Open Sans&quot;,sans-serif">
					<tbody>
						<tr>
							<td style="padding:10px 0 5px 0;vertical-align:top" width="300">&nbsp;</td>
							<td style="text-align:right;padding:10px 0 5px 0;vertical-align:top" width="300">&nbsp;</td>
						</tr>
					</tbody>
				</table>
				<div style="font-size:40px;line-height:40px">
					&nbsp;
				</div>
			</div>
		</center>
	</body>
</html>
