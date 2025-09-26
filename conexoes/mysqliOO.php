<?php
if (!defined('DB_HOST'))
define('DB_HOST', 'localhost');
if (!defined('DB_PORT'))
define('DB_PORT', '3306');
if (!defined('DB_USER'))
define('DB_USER', 'root');
if (!defined('DB_PASS'))
define('DB_PASS', '');
if (!defined('DB_NAME'))
define('DB_NAME', 'mineprojeto');

$conexao = new mysqli(DB_HOST, DB_USER, DB_PASS,DB_NAME, DB_PORT);
if ($conexao->connect_error) {
die("Erro na conexão: " . $conexao->connect_error);}
echo "Conectado com sucesso!";

