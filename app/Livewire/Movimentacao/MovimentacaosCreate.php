<?php

namespace App\Livewire\Movimentacao;

use App\Models\Movimentacao;
use Livewire\Component;

class MovimentacaosCreate extends Component
{
    
    public $data_operacao; 
    public $valor_minimo;

    public function store ()
    {
        Movimentacao::create([
        'data_operacao' => $this->data_operacao,
        'valor_minimo' => $this->valor_minimo,
        

        ]);

        session()->flash('Sucesso');
        
    }
    public function render()
    {
        return view('livewire.movimentacao.movimentacaos-create');
    }
}
