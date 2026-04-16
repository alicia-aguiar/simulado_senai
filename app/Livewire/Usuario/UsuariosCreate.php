<?php

namespace App\Livewire\Usuario;

use App\Models\Usuario;
use Livewire\Component;

class UsuariosCreate extends Component

{
    public $nome; 
    public $email;
    public $senha;

    public function store ()
    {
        Usuario::create([
        'nome' => $this->nome,
        'email' => $this->email,
        'senha' => $this->senha,

        ]);

        session()->flash('Sucesso');
        
    }

    public function render()
    {
        return view('livewire.usuario.usuarios-create');
    }
}
