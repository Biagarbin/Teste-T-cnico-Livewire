<?php

namespace App\Livewire;

use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class CadastroForm extends Component
{
    public $nome = '';
    public $email = '';
    public $senha = '';
    public $confirmarSenha = '';
 
    protected $rules = [
        'nome' => 'required|min:3|max:100',
        'email' => 'required|email|unique:usuarios,email',
        'senha' => 'required|min:8',
        'confirmarSenha' => 'required|same:senha',
    ];

    protected $messages = [
        'nome.required' => 'O nome é obrigatório.',
        'nome.min' => 'Digite pelo menos 3 caracteres.',
        'email.required' => 'O e-mail é obrigatório.',
        'email.email' => 'Digite um e-mail válido.',
        'email.unique' => 'Este e-mail já está cadastrado.',
        'senha.required' => 'A senha é obrigatória.',
        'senha.min' => 'A senha deve ter pelo menos 8 caracteres.',
        'confirmarSenha.required' => 'Confirme sua senha.',
        'confirmarSenha.same' => 'As senhas não correspondem.',
    ];

    public function updated($property)
    {
        $this->validateOnly($property);
    }

    public function store()
    {
    
        $dados = $this->validate();

        Usuario::create([
            'nome' => $dados['nome'],
            'email' => $dados['email'],
            'senha' => Hash::make($dados['senha']),
        ]);

        $this->reset();

        session()->flash(
            'sucesso',
            'Usuário cadastrado com sucesso!'
        );
    }

    public function render()
    {
        return view('livewire.cadastro-form');
    }

}
    
