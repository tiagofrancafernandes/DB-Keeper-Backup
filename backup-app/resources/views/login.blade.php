@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto mt-10">
    <div class="bg-bg-primary border border-light rounded-xl p-6 shadow-sm">
        <h1 class="text-xl font-bold text-text-primary mb-6">Acesso ao Painel</h1>
        
        <form method="POST" action="{{ route('login.post') }}">
            @csrf
            
            <div class="mb-4">
                <label class="block text-sm font-medium text-text-secondary mb-1">E-mail</label>
                <input type="email" name="email" class="w-full bg-bg-primary border border-medium rounded-lg px-3 py-2 text-sm text-text-primary focus:outline-none focus:border-primary-main focus:ring-2 focus:ring-primary-light" required>
            </div>
            
            <div class="mb-6">
                <label class="block text-sm font-medium text-text-secondary mb-1">Senha</label>
                <input type="password" name="password" class="w-full bg-bg-primary border border-medium rounded-lg px-3 py-2 text-sm text-text-primary focus:outline-none focus:border-primary-main focus:ring-2 focus:ring-primary-light" required>
            </div>
            
            <button type="submit" class="w-full bg-primary-main hover:bg-primary-hover text-text-inverse font-medium rounded-lg py-2 text-sm transition-colors">
                Entrar
            </button>
        </form>
    </div>
</div>
@endsection
