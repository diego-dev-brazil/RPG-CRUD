<?php
    require_once __DIR__ . '/controller/PersonagemController.php';

    $controller = new PersonagemController();
    $action = isset($_GET['action']) ? $_GET['action'] : 'listar';

    switch ($action) {
        case 'criar':
            $controller->criar();
            break;
        case 'editar':
            $controller->editar();
            break;
        case 'excluir':
            $controller->excluir();
            break;
        case 'rolarDados':
            $controller->rolarDados();
            break;
        case 'listar':
        default:
            $controller->listar();
            break;
    }
?>