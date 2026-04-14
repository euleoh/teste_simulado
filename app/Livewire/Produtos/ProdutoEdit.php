<?php

namespace App\Livewire\Produtos;

use App\Models\Produto;
use Livewire\Component;

class ProdutoEdit extends Component
{
    public $nome;
    public $valor;
    public $descricao;
    public $quantidade_estoque;
    public $produtoId;

    public function mount($id){
        $produto = Produto::find($id);

        $this->produtoId = $produto->id;
        $this->nome = $produto->nome;
        $this->valor = $produto->valor;
        $this->descricao = $produto->descricao;
        $this->quantidade_estoque = $produto->quantidade_estoque;
    }

    public function update(){
        $produto = Produto::find($this->produtoIdId);

        $produto->nome = $this->nome;
        $produto->valor = $this->valor;
        $produto->descricao = $this->descricao;
        $produto->quantidade_estoque = $this->quantidade_estoque;

        $produto->save();

        session()->flash('success', 'Atualizado');
        return redirect()->route('produto.index');
    }


    public function render()
    {
        return view('livewire.produtos.produto-edit');
    }
}
