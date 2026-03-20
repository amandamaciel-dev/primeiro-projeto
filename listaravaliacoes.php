<?php
require "conexao.php";

$sql = "SELECT a.estrela, a.comentario, a.data_avaliacao, u.nome 
        FROM avaliacoes a 
        LEFT JOIN usuarios u ON u.id = a.usuario_id
        ORDER BY a.id DESC";

$resultado = $conexao->query($sql);

while ($linha = $resultado->fetch_assoc()) {
    $dataFormatada = date("d/m/Y H:i", strtotime($linha['data_avaliacao']));
    echo "<div class='avaliacao-item'>";
    echo "<em>({$dataFormatada})</em> <strong>{$linha['nome']}</strong> - {$linha['estrela']} ★ <br>";
    echo "<p>{$linha['comentario']}</p>";
    echo "<hr>";
    echo "</div>";
}
?>

