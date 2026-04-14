<?php

namespace App\Livewire\Usuarios;

use App\Models\Usuario;
use Livewire\Component;

class UsuarioCreate extends Component
{
    public $nome;
    public $email;
    public $cpf;

    public function store(){
        Usuario::create([
            'nome'=> $this-> nome,
            'email'=> $this-> email,
            'cpf'=> $this-> cpf
        ]);

        session()->flash('message', 'Cadastrado');
        return redirect()->route('usuario.index');
    }

    public function render()
    {
        return view('livewire.usuarios.usuario-create');
    }
}
