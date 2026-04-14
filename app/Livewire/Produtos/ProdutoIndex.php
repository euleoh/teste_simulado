<?php

namespace App\Livewire\Produtos;

use App\Models\Produto;
use Livewire\Component;

class ProdutoIndex extends Component
{
     public function delete($id){
        $produto = Produto::findOrFail($id);
        $produto-> delete();

        session()->flash('message', 'Excluído');
    }


    public function render()
    {
        $produtos = Produto::all();

        return view('livewire.produtos.produto-index', compact('produtos'));
    }
}
