<?php
// CONFIGURAÇÕES
// -------------------------------------------------------
$chave_secreta = 'seguro-es-gluten'; // O valor que você vai colocar no &src=
$pagina_vendas = 'https://wise.com/br/currency-converter/usd-to-brl-rate?amount=83'; // Para onde vai redirecionar
// -------------------------------------------------------

// LÓGICA DO CLOAKER
// Verifica se existe o parametro 'src' na URL E se ele é igual à sua chave
if (isset($_GET['src']) && $_GET['src'] === $chave_secreta) {
    
    // Opcional: Passar os mesmos parâmetros da URL para a página de vendas (repasse de UTMs)
    $query_string = $_SERVER['QUERY_STRING'];
    
    // Redirecionamento 301 (Permanente) ou 302 (Temporário). 
    // Use 302 para evitar cache enquanto testa.
    header("Location: " . $pagina_vendas . "?" . $query_string);
    exit; // Importante: Mata o script aqui para não carregar o HTML abaixo
}

// Se a condição acima for falsa, o código continua e mostra o site abaixo
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog de Alimentação Saudável</title>
    <style>
        body { font-family: sans-serif; padding: 50px; text-align: center; }
        h1 { color: #333; }
        p { color: #666; }
    </style>
</head>
<body>

    <h1>Bem-vindo ao nosso Blog!</h1>
    <p>Aqui falamos sobre alimentação sem glúten e vida saudável.</p>
    <p>Navegue pelos nossos artigos...</p>
    
    </body>
</html>
