<?php
require_once 'db.php';

try {
    $database = new Database(); 
    $db = $database->getConnection();

    if ($db) {
        echo "✅ Conexão estabelecida com sucesso!<br><br>";
        echo "<b>Listagem de Livros:</b><br>";

       
         $stmt = $db->query("SELECT * FROM Livros");

    $listaLivros = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) { 
          $listaLivros[] = $row;

        }
        echo json_encode([
            "status" => "success",
            "message" => "Consulta realizada com sucesso",
            "data" => $listaLivros
        ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);//Impede que o PHP transforme acentos em códigos estranhos
        //  e Adiciona espaços e quebras de linha
    
    }
} catch (Exception $e) {
    
    echo "❌ Erro: " . $e->getMessage();
}
?>