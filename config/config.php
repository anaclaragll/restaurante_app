<?php

// Configurações do Banco de Dados
define('DB_SERVER', '127.0.0.1'); // Usar o IP costuma ser mais estável que 'localhost'
define('DB_PORT', '3307');        // Sua porta personalizada
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');        // Se você definiu uma senha no XAMPP, coloque-a aqui
define('DB_NAME', 'restaurante');

// Tentativa de conexão incluindo a porta
$link = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME, DB_PORT);

// Verifica a conexão
if($link === false){
    die("ERRO: Não foi possível conectar. " . mysqli_connect_error());
}

?>
