<?php

namespace App\Controllers;

use App\DAO\ClienteDAO;
use App\Models\Cliente;

class ClienteController {
    public function index() {
        $dao = new ClienteDAO();
        echo json_encode($dao->listAll());
    }

    public function store() {
        $dados = $_POST;
        $cliente = new Cliente(null, $dados['nome'], $dados['email'], $dados['telefone'], $dados['status']);
        $dao = new ClienteDAO();
        $id = $dao->create($cliente);
        echo json_encode(['id' => $id]);
    }

    public function show() {
        $id = $_GET['id'] ?? null;
        if ($id) {
            $dao = new ClienteDAO();
            echo json_encode($dao->read($id));
        } else {
            echo json_encode(['erro' => 'ID não informado']);
        }
    }

    public function update() {
        $dados = $_POST;
        $cliente = new Cliente($dados['id'], $dados['nome'], $dados['email'], $dados['telefone'], $dados['status']);
        $dao = new ClienteDAO();
        $dao->update($cliente);
        echo json_encode(['status' => 'Atualizado']);
    }

    public function destroy() {
        $id = $_POST['id'];
        $dao = new ClienteDAO();
        $dao->delete($id);
        echo json_encode(['status' => 'Deletado']);
    }

    public function form() {
        include '../Views/cliente.php';
    }
}