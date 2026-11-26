
<div class="container mt-5">

    <h2>Cadastro de Usuário</h2>

    @if (session()->has('sucesso'))
        <div class="alert alert-success">
            {{ session('sucesso') }}
        </div>
    @endif

    <form wire:submit="cadastrar">

        <div class="mb-3">
            <label>Nome completo</label>

            <input
                type="text"
                class="form-control"
                wire:model.live="nome"
                placeholder="Digite seu nome"
            >

            @error('nome')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-3">
            <label>E-mail</label>

            <input
                type="email"
                class="form-control"
                wire:model.live="email"
                placeholder="Digite seu e-mail"
            >

            @error('email')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-3">
            <label>Senha</label>

            <input
                type="password"
                class="form-control"
                wire:model.live="senha"
                placeholder="Digite sua senha"
            >

            @error('senha')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-3">
            <label>Confirmar senha</label>

            <input
                type="password"
                class="form-control"
                wire:model.live="confirmarSenha"
                placeholder="Confirme sua senha"
            >

            @error('confirmarSenha')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <button
            type="submit"
            class="btn btn-primary"
            wire:loading.attr="disabled"
        >

            <span wire:loading>
                Cadastrando...
            </span>

            <span wire:loading.remove>
                Cadastrar
            </span>

        </button>

    </form>

</div>
