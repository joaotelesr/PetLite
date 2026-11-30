<?php
// admin/excluir-tutores.php
require_once 'verificar.php';           // só usuários logados podem excluir
require_once '../funcoes/banco-tutores.php';

// 1) recebe o id pela URL e converte para número inteiro
$id = (int) ($_GET['id_tutor'] ?? 0);

// 2) só exclui se veio um id válido
if ($id > 0) {
    excluirTutor($conexao, $id);
}

// 3) volta para a listagem
header('Location: tutores.php');
exit;
