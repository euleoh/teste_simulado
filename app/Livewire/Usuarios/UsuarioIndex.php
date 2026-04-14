<?php

namespace App\Livewire\Usuarios;

use App\Models\Usuario;
use Livewire\Component;

class UsuarioIndex extends Component
{
    public function delete($id){
        $usuario = Usuario::findOrFail($id);
        $usuario-> delete();

        session()->flash('message', 'Excluído');
    }


    public function render()
    {
        $usuarios = Usuario::all();

        return view('livewire.usuarios.usuario-index', compact('usuarios'));
    }
}
