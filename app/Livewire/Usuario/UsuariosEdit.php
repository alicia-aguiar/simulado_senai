<?php

namespace App\Livewire\Usuario;

use App\Models\Usuario;
use Livewire\Component;

class UsuariosEdit extends Component
{

    public $nome; 
    public $email;
    public $senha;

    public function mount ()
    {

        $this->nome = Usuario::user()->nome;
        $this->email = Usuario::user()->email;
        $this->senha = Usuario::user()->senha;

        session()->flash('Sucesso');
        
    } 
    public function render()
    {
        return view('livewire.usuario.usuarios-edit');
    }
}
