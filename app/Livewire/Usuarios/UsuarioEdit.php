<?php

namespace App\Livewire\Usuarios;

use App\Models\Usuario;
use Livewire\Component;

class UsuarioEdit extends Component
{
    public $nome;
    public $email;
    public $cpf;
    public $usuarioId;

    public function mount($id){
        $usuario = Usuario::find($id);

        $this->usuarioId = $usuario->id;
        $this->nome = $usuario->nome;
        $this->email = $usuario->email;
        $this->cpf = $usuario->cpf;
    }

    public function update(){
        $usuario = Usuario::find($this->usuarioId);

        $usuario->nome = $this->nome;
        $usuario->email = $this->email;
        $usuario->cpf = $this->cpf;

        $usuario->save();

        session()->flash('success', 'Atualizado');
        return redirect()->route('usuario.index');
    }

    public function render()
    {
        return view('livewire.usuarios.usuario-edit');
    }
}
