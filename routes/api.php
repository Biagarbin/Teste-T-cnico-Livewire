<?php

use App\Livewire\CadastroForm;
use App\Livewire\CadastroForm as LivewireCadastroForm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/cadastro', CadastroForm::class)->name('cadastro');

