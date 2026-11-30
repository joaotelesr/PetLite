<?php
// admin/excluir-consultas.php
require_once 'verificar.php';           // só usuários logados podem excluir
require_once '../funcoes/banco-consultas.php';

// 1) recebe o id pela URL e converte para número inteiro
$id = (int) ($_GET['id_consulta'] ?? 0);

// 2) só exclui se veio um id válido
if ($id > 0) {
    ExcluirConsultas($conexao, $id);
}

// 3) volta para a listagem
header('Location: consultas.php');
exit;
