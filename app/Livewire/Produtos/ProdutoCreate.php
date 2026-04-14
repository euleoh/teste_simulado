<?php

namespace App\Livewire\Produtos;

use App\Models\Produto;
use Livewire\Component;

class ProdutoCreate extends Component
{
    public $nome;
    public $valor;
    public $descricao;
    public $quantidade_estoque;

    public function store(){
        Produto::create([
            'nome'=> $this-> nome,
            'valor'=> $this-> valor,
            'descricao'=> $this-> descricao,
            'quantidade_estoque'=> $this-> quantidade_estoque
        ]);

        session()->flash('message', 'Registrado');
        return redirect()->route('produto.index');
    }


    public function render()
    {
        return view('livewire.produtos.produto-create');
    }
}
