 
<?php

echo '<footer class="footer">';
        $usuario_logado = "João";
        $data_acesso = date("d/m/Y");
        $pagina_atual = "Início";
 
        echo "<div class='info'>";
        echo "Usuário logado: $usuario_logado<br>";
        echo "Data de Acesso: $data_acesso <br>";
        echo "Você está na página: $pagina_atual";
        echo "</div>";
        echo '</footer>';
   
echo '</body>';
echo '</html>';
?>