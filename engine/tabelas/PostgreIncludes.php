<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

if ($dir = opendir('SQLTabelasBancos/postgre/')) {
    while ($files = readdir($dir)) {
        if (strlen($files) > 2 and substr($files, -3, 3) == 'php') {
            include_once 'SQLTabelasBancos/postgre/' . $files;
        }
    }
} else {
    echo 'nao foi possivel ler o diretorio';
}
