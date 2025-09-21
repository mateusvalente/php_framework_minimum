<?php 

namespace App\Models;

class Cliente {
    public $id, $nome, $email, $telefone, $status;

    public function __construct($id = null, $nome = '', $email = '', $telefone = '', $status = 1) {
        
        $this->id = $id;
        $this->nome = $nome;
        $this->email = $email;
        $this->telefone = $telefone;
        $this->status = $status;
    }
}

?>