<?php

use App\Livewire\Produtos\ProdutoCreate;
use App\Livewire\Produtos\ProdutoEdit;
use App\Livewire\Produtos\ProdutoIndex;
use App\Livewire\Usuarios\UsuarioCreate;
use App\Livewire\Usuarios\UsuarioEdit;
use App\Livewire\Usuarios\UsuarioIndex;
use Illuminate\Support\Facades\Route;

Route::get('usuario/create', UsuarioCreate::class)->name('usuario.create');

Route::get('usuario/edit/{id}', UsuarioEdit::class)->name('usuario.edit');

Route::get('usuario/index', UsuarioIndex::class)->name('usuario.index');

Route::get('produto/create', ProdutoCreate::class)->name('produto.create');

Route::get('produto/edit/{id}', ProdutoEdit::class)->name('produto.edit');

Route::get('produto/index', ProdutoIndex::class)->name('produto.index');
