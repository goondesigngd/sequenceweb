<?php
class GeraXmlDanfe {
	
	private $faturamentoVO;
	private $diretorioBase;
	
	public function __construct(FaturamentosVO $faturamentosVO) {
		$obQuery = new QueryManager ();
		$this->faturamentoVO = $faturamentosVO;
		
		if ($this->faturamentoVO->chaveacessonfe == null) {
			die ( "Chave de acesso nao foi informada" );
		}
		//files/loja_padrao_foca/loja_interna_banco_loja/xml_nfe/mes_ano/chave.xml
		$this->diretorioBase = DIRFILES;
		$this->diretorioBase = $this->diretorioBase . "loja_matriz_" . ConexaoPadrao::getCodigoLojaUso () . "/";
		$this->criaDiretorio ( $this->diretorioBase );
		$this->diretorioBase .= "loja_" . $this->faturamentoVO->codloja . "/";
		$this->criaDiretorio ( $this->diretorioBase );
		$this->diretorioBase .= "xml_nfe/";
		$this->criaDiretorio ( $this->diretorioBase );
		$this->diretorioBase .= @date ( "m_Y" ) . "/";
		$this->criaDiretorio ( $this->diretorioBase );
	}
	
	public function criaCabecalhoEnvio() {
	
	}
	
	public function criaXmlEnvio() {
		
		$faturamentos = new Faturamentos ();
		$produtosFaturamentos = new ProdutosFaturamentos ();
		
		$arryDadosNfe = new ArrayObject ( $faturamentos->getDadosFaturamentoNfe ( $this->faturamentoVO ) );
		
		$arryDadosNfe [0]->cnpj = TrataCaracteres::returnOnlyNumber ( $arryDadosNfe [0]->cnpj );
		$arryDadosNfe [0]->cnpjtransportadora = TrataCaracteres::returnOnlyNumber ( $arryDadosNfe [0]->cnpjtransportadora );
		
		// AJUSTE DE CARACTERES ESPECIAIS PARA PROGRAMA EM DELPH
		$arryDadosNfe [0]->informfisco = TrataCaracteres::caracteresEspeciaisNota ( $arryDadosNfe [0]->informfisco );
		$arryDadosNfe [0]->dadosadicionais = TrataCaracteres::caracteresEspeciaisNota ( $arryDadosNfe [0]->dadosadicionais );
		$arryDadosNfe [0]->naturezaoperacao = TrataCaracteres::caracteresEspeciaisNota ( $arryDadosNfe [0]->naturezaoperacao );
		$arryDadosNfe [0]->razao = TrataCaracteres::caracteresEspeciaisNota ( $arryDadosNfe [0]->razao );
		$arryDadosNfe [0]->fantasia = TrataCaracteres::caracteresEspeciaisNota ( $arryDadosNfe [0]->fantasia );
		$arryDadosNfe [0]->cliente = TrataCaracteres::caracteresEspeciaisNota ( $arryDadosNfe [0]->cliente );
		$arryDadosNfe [0]->enderecoloja = TrataCaracteres::caracteresEspeciaisNota ( $arryDadosNfe [0]->enderecoloja );
		$arryDadosNfe [0]->bairroloja = TrataCaracteres::caracteresEspeciaisNota ( $arryDadosNfe [0]->bairroloja );
		$arryDadosNfe [0]->cidadecliente = TrataCaracteres::caracteresEspeciaisNota ( $arryDadosNfe [0]->cidadecliente );
		$arryDadosNfe [0]->cidadecliente = TrataCaracteres::caracteresEspeciaisNota ( $arryDadosNfe [0]->cidadecliente );
		$arryDadosNfe [0]->informfisco = TrataCaracteres::caracteresEspeciaisNota ( $arryDadosNfe [0]->informfisco );
		
		$arryDadosNfe [0]->tiponota = TrataPropriedadesNFE::trataValorZero ( $arryDadosNfe [0]->tiponota );
		$arryDadosNfe [0]->tipofrete = TrataPropriedadesNFE::trataValorZero ( $arryDadosNfe [0]->tipofrete );
		
		$produtosFaturamentosVO = new ProdutosFaturamentosVO ();
		$produtosFaturamentosVO->codfaturamento = $this->faturamentoVO->codfaturamento;
		$arryDadosProdutosDanfe = new ArrayObject ( $produtosFaturamentos->carregaProdutosDanfe ( $produtosFaturamentosVO ) );
		
		$contasReceber = new ContasReceber ();
		$contasReceberVO = new ContasReceberVO ();
		$contasReceberVO->codloja = $this->faturamentoVO->codloja;
		
		/**	LISTA OS TITULOS DA NOTA.. A REGRA �
		 * SE ESTA FOR ORIGINADA DE UMA PROJETO E UM CONTRATO, ENT�O J� EXISTE PARCELAS NO FINANCEIRO.
		 * NESTE CASO N�O SE PERMITE ALTERA��O DOS TITULOS NA NOTA, E A PEQUISA PELO TITULO � FEITA
		 * PELO NUMERO DO CONTRATO E A ORIGEM = 2
		 *
		 * MAS SE FOR NOTA AVULSA SEM CONTRATO, ENT�O O USU�RIO TEM PERMISS�O DE ATERAR OS TITULOS DA NOTA
		 * E A PESQUISA PELOS TITULOS SERA PELO CAMPO DOCUMENTO DO CONTAS A RECEBER E A ORIGEM = 3.
		 */
		if ($this->faturamentoVO->codcontrato == 0) {
			$contasReceberVO->documento = $this->faturamentoVO->numeronf;
			$contasReceberVO->origem = 3;
		} else {
			$contasReceberVO->codcontrato = $this->faturamentoVO->codcontrato;
			$contasReceberVO->origem = 2;
		}
		
		$arryDadosTitulosDanfe = array ();
		$arryDadosTitulosDanfe = $contasReceber->listaTitulosNotasBoletos ( $contasReceberVO );
		
		$xmlNfe = "<?xml version=\"1.0\" encoding=\"UTF-8\" ?>";
		$xmlNfe .= "<nfeProc versao=\"2.00\" xmlns=\"http://www.portalfiscal.inf.br/nfe\">
					<NFe xmlns=\"http://www.portalfiscal.inf.br/nfe\">
						<infNFe versao=\"2.00\" Id=\"NFe{$arryDadosNfe[0]->chaveacessonfe}\">
							<ide>
								<cUF>
								{$arryDadosNfe[0]->codigoufloja}
								</cUF>
								<cNF>
								{$arryDadosNfe[0]->numeronf}
								</cNF>
								<natOp>
								{$arryDadosNfe[0]->naturezaoperacao}
								</natOp>
								<indPag>
								1
								</indPag>
								<mod>
								{$arryDadosNfe[0]->modelo}
								</mod>
								<serie>
								{$arryDadosNfe[0]->serie}
								</serie>
								<nNF>
								{$arryDadosNfe[0]->numeronf}
								</nNF>
								<dEmi>
								{$arryDadosNfe[0]->dataemissao}
								</dEmi>
								<dSaiEnt>
								{$arryDadosNfe[0]->datasaida}
								</dSaiEnt>
								<hSaiEnt>
								{$arryDadosNfe[0]->horasaida}
								</hSaiEnt>
								<tpNF>
								{$arryDadosNfe[0]->tiponota}
								</tpNF>
								<cMunFG>
								{$arryDadosNfe[0]->ibgeloja}
								</cMunFG>
								<tpImp>
								1
								</tpImp>
								<tpEmis>
								1
								</tpEmis>
								<cDV>
								{$arryDadosNfe[0]->digitoverificadornfe}
								</cDV>
								<tpAmb>
								{$arryDadosNfe[0]->ambientenfe}
								</tpAmb>
								<finNFe>
								1
								</finNFe>
								<procEmi>
								0
								</procEmi>
								<verProc>
								1.0.0.0
								</verProc>
							</ide>
							<emit>
								<CNPJ>
								{$arryDadosNfe[0]->cnpj}
								</CNPJ>
								<xNome>
								{$arryDadosNfe[0]->razao}
								</xNome>
								<xFant>
								{$arryDadosNfe[0]->fantasia}
								</xFant>
								<enderEmit>
									<xLgr>
									{$arryDadosNfe[0]->enderecoloja}
									</xLgr>
									<nro>
									{$arryDadosNfe[0]->fantasia}
									</nro>
									<xCpl>
									{$arryDadosNfe[0]->complementoloja}
									</xCpl>
									<xBairro>
									{$arryDadosNfe[0]->bairroloja}
									</xBairro>
									<cMun>
									{$arryDadosNfe[0]->ibgeloja}
									</cMun>
									<xMun>
									{$arryDadosNfe[0]->cidadeloja}
									</xMun>
									<UF>
									{$arryDadosNfe[0]->siglaloja}
									</UF>
									<CEP>
									{$arryDadosNfe[0]->ceploja}
									</CEP>
									<cPais>
									{$arryDadosNfe[0]->bacenloja}
									</cPais>
									<xPais>
									{$arryDadosNfe[0]->paisloja}
									</xPais>
									<fone>
									{$arryDadosNfe[0]->foneloja}
									</fone>
								</enderEmit>
								<IE>
								{$arryDadosNfe[0]->ie}
								</IE>
								<CRT>
								1
								</CRT>
							</emit>
							<dest>
								<CNPJ>
								{$arryDadosNfe[0]->cpfcliente}
								</CNPJ>
								<xNome>
								{$arryDadosNfe[0]->cliente}
								</xNome>
								<enderDest>
									<xLgr>
									{$arryDadosNfe[0]->enderecocliente}
									</xLgr>
									<nro>
									{$arryDadosNfe[0]->numerocliente}
									</nro>
									<xBairro>
									{$arryDadosNfe[0]->bairrocliente}
									</xBairro>
									<cMun>
									{$arryDadosNfe[0]->ibgecliente}
									</cMun>
									<xMun>
									{$arryDadosNfe[0]->cidadecliente}
									</xMun>
									<UF>
									{$arryDadosNfe[0]->siglacliente}
									</UF>
									<CEP>
									{$arryDadosNfe[0]->cepcliente}
									</CEP>
									<cPais>
									{$arryDadosNfe[0]->bacencliente}
									</cPais>
									<xPais>
									{$arryDadosNfe[0]->paiscliente}
									</xPais>
								</enderDest>
								<IE>
								{$arryDadosNfe[0]->rgcliente}
								</IE>
							</dest>";
		
		for($i = 0; $i < count ( $arryDadosProdutosDanfe ); $i ++) {
			$arryDadosProdutosDanfe [$i]->indice = ($i + 1);
			
			$arryDadosProdutosDanfe [$i]->descproduto = TrataCaracteres::caracteresEspeciaisNota ( $arryDadosProdutosDanfe [$i]->descproduto );
			$arryDadosProdutosDanfe [$i]->baseicms = 0; // retirar
			//			
			$xmlNfe .= "	<det nItem=\"{$arryDadosProdutosDanfe[$i]->indice}\">
								<prod>
									<cProd>
									{$arryDadosProdutosDanfe[$i]->codproduto}
									</cProd>
									<cEAN/>
									<xProd>
									{$arryDadosProdutosDanfe[$i]->descproduto}
									</xProd>
									<NCM>
									{$arryDadosProdutosDanfe[$i]->ncm}
									</NCM>
									<CFOP>
									{$arryDadosProdutosDanfe[$i]->cfop}
									</CFOP>
									<uCom>
									UN
									</uCom>
									<qCom>
									{$arryDadosProdutosDanfe[$i]->quantidade}
									</qCom>
									<vUnCom>
									{$arryDadosProdutosDanfe[$i]->valorunitario}
									</vUnCom>
									<vProd>
									{$arryDadosProdutosDanfe[$i]->valortotal}
									</vProd>
									<cEANTrib/>
									<uTrib>UN</uTrib>
									<qTrib>
									{$arryDadosProdutosDanfe[$i]->quantidade}
									</qTrib>
									<vUnTrib>
									{$arryDadosProdutosDanfe[$i]->valorunitario}
									</vUnTrib>
									<indTot>1</indTot>									
								</prod>
								<imposto>
									<ICMS>
										<ICMSSN{$arryDadosProdutosDanfe[$i]->cst}>
											<orig>{$arryDadosProdutosDanfe[$i]->origem}</orig>
											<CSOSN>{$arryDadosProdutosDanfe[$i]->cst}</CSOSN>
											<modBC>0</modBC>
											<vBC>{$arryDadosProdutosDanfe[$i]->baseicms}</vBC>
											<pICMS>{$arryDadosProdutosDanfe[$i]->percicms}</pICMS>
											<vICMS>{$arryDadosProdutosDanfe[$i]->valoricms}</vICMS>
											<vCredICMSSN>0.00</vCredICMSSN>																																	
										</ICMSSN{$arryDadosProdutosDanfe[$i]->cst}>
									</ICMS>
									<PIS>
										<PISAliq>
											<CST>0</CST>
											<vBC>0.00</vBC>
											<pPIS>0.00</pPIS>
											<vPIS>0.00</vPIS>
										</PISAliq>
									</PIS>
									<COFINS>
										<COFINSAliq>
											<CST>0</CST>
											<vBC>0.00</vBC>
											<pCOFINS>0.00</pCOFINS>
											<vCOFINS>0.00</vCOFINS>
										</COFINSAliq>
									</COFINS>
								</imposto>
							</det>";
		}
		
		$arryDadosNfe [0]->valorbasecalculoicms = 0;
		$arryDadosNfe [0]->valoricms = 0;
		$xmlNfe .= " <total>
								<ICMSTot>
									<vBC>
									{$arryDadosNfe[0]->valorbasecalculoicms}
									</vBC>
									<vICMS>
									{$arryDadosNfe[0]->valoricms}
									</vICMS>
									<vBCST>
									{$arryDadosNfe[0]->valorbasecalculoicmssub}
									</vBCST>
									<vST>
									{$arryDadosNfe[0]->valoricmssub}
									</vST>
									<vProd>
									{$arryDadosNfe[0]->valortotalproduto}
									</vProd>
									<vFrete>
									{$arryDadosNfe[0]->valorfrete}
									</vFrete>
									<vSeg>
									{$arryDadosNfe[0]->valorseguro}
									</vSeg>
									<vDesc>
									{$arryDadosNfe[0]->valordesconto}
									</vDesc>
									<vII>
									0.00
									</vII>
									<vIPI>
									0.00
									</vIPI>
									<vPIS>
									0.00
									</vPIS>
									<vCOFINS>
									0.00
									</vCOFINS>
									<vOutro>
									{$arryDadosNfe[0]->valordespesa}
									</vOutro>
									<vNF>
									{$arryDadosNfe[0]->valortotalnota}
									</vNF>
								</ICMSTot>
							</total>
							<transp>
								<modFrete>{$arryDadosNfe[0]->tipofrete}</modFrete>
								<transporta>
									<CNPJ>{$arryDadosNfe[0]->cnpjtransportadora}</CNPJ>
									<xNome>{$arryDadosNfe[0]->razaotrans}</xNome>
									<IE>{$arryDadosNfe[0]->ietransportadora}</IE>
									<xEnder>{$arryDadosNfe[0]->enderecotransportadora}</xEnder>										
									<xMun>{$arryDadosNfe[0]->cidadetrans}</xMun>
									<UF>{$arryDadosNfe[0]->siglaesttrans}</UF>
								</transporta>	
								<veicTransp>
									<placa>{$arryDadosNfe[0]->placatransporte}</placa>
									<UF>{$arryDadosNfe[0]->siglaestplaca}</UF>									
								</veicTransp>
								<vol>
									<qVol>{$arryDadosNfe[0]->volumemercadoria}</qVol>
									<esp>{$arryDadosNfe[0]->especiemercadoria}</esp>
									<marca>{$arryDadosNfe[0]->marcamercadoria}</marca>
									<nVol>{$arryDadosNfe[0]->numeromercadoria}</nVol>
									<pesoL>{$arryDadosNfe[0]->pesoliquidomercadoria}</pesoL>
									<pesoB>{$arryDadosNfe[0]->pesobrutomercadoria}</pesoB>
								</vol>				
							</transp>
							
							<cobr> 
								<fat>
									<nFat>{$arryDadosNfe[0]->numeronf}</nFat>
									<vOrig>{$arryDadosNfe[0]->valortotalproduto}</vOrig>
									<vLiq>{$arryDadosNfe[0]->valortotalnota}</vLiq>
								</fat> ";
		for($i = 0; $i < count ( $arryDadosTitulosDanfe ); $i ++) {
			
			// montagens das faturas de cobranca
			$xmlNfe .= "
								<dup>
									<nDup>{$arryDadosTitulosDanfe[$i]->documento}/{$arryDadosTitulosDanfe[$i]->parcela}</nDup>
									<dVenc>{$arryDadosTitulosDanfe[$i]->vencimento}</dVenc>
									<vDup>{$arryDadosTitulosDanfe[$i]->valorsaldo}</vDup>
								</dup> ";
		}
		
		$xmlNfe .= " 	</cobr>
							<infAdic>
								<infAdFisco>{$arryDadosNfe[0]->informfisco}</infAdFisco>
								<infCpl>{$arryDadosNfe[0]->dadosadicionais}</infCpl>
							</infAdic>
						</infNFe>
					</NFe>
					
				</nfeProc> ";
		
		//<RNTC>{$arryDadosNfe[0]->tipofrete}</RNTC> - aplicar no frete
		

		/*
 * 
 * <Signature xmlns=\"http://www.w3.org/2000/09/xmldsig#\">
							<SignedInfo>
								<CanonicalizationMethod Algorithm=\"http://www.w3.org/TR/2001/REC-xml-c14n-20010315\"/>
								<SignatureMethod Algorithm=\"http://www.w3.org/2000/09/xmldsig#rsa-sha1\"/>
								<Reference URI=\"#NFe{$arryDadosNfe[0]->chaveacessonfe}\">
									<Transforms>
										<Transform Algorithm=\"http://www.w3.org/2000/09/xmldsig#enveloped-signature\"/>
										<Transform Algorithm=\"http://www.w3.org/TR/2001/REC-xml-c14n-20010315\"/>
									</Transforms>
									<DigestMethod Algorithm=\"http://www.w3.org/2000/09/xmldsig#sha1\"/>
									<DigestValue></DigestValue>
								</Reference>
							</SignedInfo>
							<SignatureValue></SignatureValue>
							<KeyInfo>
								<X509Data>
									<X509Certificate></X509Certificate>
								</X509Data>
							</KeyInfo>
						</Signature>
 <protNFe versao=\"2.00\">
						<infProt>
							<tpAmb>2</tpAmb>
							<verAplic>RS20111101170722</verAplic>
							<chNFe>{$arryDadosNfe[0]->chaveacessonfe}</chNFe>
							<dhRecbto></dhRecbto>
							<nProt></nProt>
							<digVal>I2JOXvXOaPjiYMV4ufThLLdftGY=</digVal>
							<cStat>100</cStat>
							<xMotivo>Autorizado o uso da NF-e</xMotivo>
						</infProt>
					</protNFe>
 */
		
		if ($this->gravaArquivoXml ( $this->diretorioBase . $this->faturamentoVO->chaveacessonfe . "-nfe.xml", $xmlNfe )) {
			$this->faturamentoVO->linkxml = $this->diretorioBase . $this->faturamentoVO->chaveacessonfe . "-nfe.xml";
			$faturamentos->atualizarLinkXmlDanfe ( $this->faturamentoVO );
		}
	}
	
	public function getLinkaXmlDanfe() {
		return $this->faturamentoVO;
	}
	
	private function gravaArquivoXml($file, $conteudoXml) {
		
		$recFile = fopen ( $file, "w" );
		
		if (! fwrite ( $recFile, $conteudoXml )) {
			exit ();
		}
		
		fclose ( $recFile );
		
		return true;
	}
	
	private function criaDiretorio($dir) {
		if (! is_dir ( $dir )) {
			mkdir ( $dir, 0777 );
		}
	}

}