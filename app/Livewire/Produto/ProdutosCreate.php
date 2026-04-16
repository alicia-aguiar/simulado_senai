<?php

namespace App\Livewire\Produto;

use App\Models\Produto;
use Livewire\Component;

class ProdutosCreate extends Component
{
    public $nome; 
    public $descricao;
    public $tamanho;
    public $peso;
    public $quantidade;
    public $material;

    public function store ()
    {
        Produto::create([
        'nome' => $this->nome,
        'email' => $this->descricao,
        'tamanho' => $this->tamanho,
        'peso' => $this->peso,
        'quantidade' => $this->quantidade,
        'material' => $this->material,

        ]);

        session()->flash('Sucesso');
    }

    public function render()
    {
        return view('livewire.produto.produtos-create');
    }
}
