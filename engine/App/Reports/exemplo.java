public class RelatoriosGerais {

//    public void getRelatorioSolicitacoes(
//            HttpServletRequest request,
//            HttpServletResponse response) {
//
//        StringBuilder sql = new StringBuilder("SELECT ");
//        sql.append(" (SELECT descricao ");
//        sql.append(" FROM foca.status_solicitacoes ");
//        sql.append(" WHERE status_id = (select status_id ");
//        sql.append(" FROM foca.historico_solicitacoes ");
//        sql.append(" WHERE historico_id = (SELECT max(historico_id) ");
//        sql.append(" FROM foca.historico_solicitacoes WHERE sol_id = sol.sol_id))) as status, ");
//        sql.append(" (SELECT status_id ");
//        sql.append(" FROM foca.status_solicitacoes ");
//        sql.append(" WHERE status_id = (select status_id ");
//        sql.append(" FROM foca.historico_solicitacoes ");
//        sql.append(" WHERE historico_id = (SELECT max(historico_id) ");
//        sql.append(" FROM foca.historico_solicitacoes WHERE sol_id = sol.sol_id))) as status_id, ");
//        sql.append(" cli.razao_social, ");
//        sql.append(" COALESCE(sol.prioridade_web,1) AS prioridade, ");
//        sql.append(" sol.* ");
//        sql.append(" FROM foca.solicitacoes sol ");
//        sql.append(" LEFT JOIN foca.clientes cli ON cli.clientes_id = sol.clientes_id ");
//        sql.append(" WHERE 1=1 ");
//
//        if (request.getParameter("clientes_id") != null) {
//            sql.append(" AND sol.clientes_id = ");
//            sql.append(request.getParameter("clientes_id"));
//        }
//
//        if ((request.getParameter("status_id") != null) && (!request.getParameter("status_id").equals("0"))) {
//            sql.append(" AND sol.sol_id IN ((SELECT  sol_id ");
//            sql.append(" FROM foca.historico_solicitacoes ");
//            sql.append(" WHERE historico_id IN (SELECT max(historico_id) ");
//            sql.append(" FROM foca.historico_solicitacoes  ");
//            sql.append(" WHERE sol_id = sol.sol_id)  ");
//            sql.append(" AND status_id = ");
//            sql.append(request.getParameter("status_id"));
//            sql.append("))");
//        }
//
//        int tipCon = Integer.parseInt(request.getParameter("tipcon"));
//
//        if (tipCon == ConexaoBD.TIPO_LOCAL) {
//            tipCon = ConexaoBD.TIPO_LOCAL;
//        } else {
//            tipCon = ConexaoBD.TIPO_REMOTA;
//        }
//
//        sql.append(" ORDER BY sol.sol_id ASC ");
//        sql.append("");
//
//        OutputStream out = null;
//
//        InputStream inputStream = getClass().getResourceAsStream(TiposRelatorios.getTipoRelatorio(request.getParameter("jasper")));
//        Map<String, Object> parametros = new HashMap<String, Object>();
//
//        try {
//            ConexaoBD ConBD = new ConexaoBD(tipCon);
//            Connection con = ConBD.getConection();
//
//            Statement stm = con.createStatement();
//            ResultSet rs = stm.executeQuery(sql.toString());
//
//            out = ReportUtils.creatPDFReport(inputStream, parametros, new JRResultSetDataSource(rs), response);
//
//        } catch (JRException ee) {
//            ee.getMessage();
//        } catch (SQLException ee) {
//            try {
//                response.getWriter().print(sql);
//                response.getWriter().print("<br/>");
//                response.getWriter().print(ee.getMessage());
//            } catch (IOException e) {
//            }
//        } catch (IOException ee) {
//        } finally {
//            try {
//                if (out != null) {
//                    out.close();
//                }
//            } catch (IOException ee) {
//            }
//        }
//    }
     
}