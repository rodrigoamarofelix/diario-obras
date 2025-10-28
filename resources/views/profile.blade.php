@extends('layouts.admin')

@section('title', 'Perfil')
@section('page-title', 'Perfil')

@section('breadcrumb')
<li class="breadcrumb-item active">Perfil</li>
@endsection

@section('content')
@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert" id="success-message">
        <i class="icon fas fa-check"></i>
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert" id="error-message">
        <i class="icon fas fa-ban"></i>
        {{ session('error') }}
    </div>
@endif

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-user"></i> Informações do Perfil
                </h3>
            </div>
            <div class="card-body">
                <livewire:profile.update-profile-information-form />
            </div>
        </div>
    </div>
</div>

<div class="row mt-3">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-key"></i> Atualizar Senha
                </h3>
            </div>
            <div class="card-body">
                <livewire:profile.update-password-form />
            </div>
        </div>
    </div>
</div>

<div class="row mt-3">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-exclamation-triangle"></i> Excluir Conta
                </h3>
            </div>
            <div class="card-body">
                <livewire:profile.delete-user-form />
            </div>
        </div>
    </div>
</div>

@if(Auth::user()->isMaster())
<div class="row mt-3">
    <div class="col-md-8">
        <div class="card border-warning">
            <div class="card-header bg-warning">
                <h3 class="card-title">
                    <i class="fas fa-crown"></i> Gerencie Outros Usuários (Apenas Master)
                </h3>
            </div>
            <div class="card-body">
                <p class="text-muted">Você tem permissões de master. Use os links abaixo para gerenciar usuários do sistema.</p>
                <div class="btn-group-vertical w-100" role="group">
                    <a href="{{ route('users.index') }}" class="btn btn-primary btn-block mb-2">
                        <i class="fas fa-users"></i> Ver Todos os Usuários
                    </a>
                    <a href="{{ route('user-approvals.index') }}" class="btn btn-success btn-block mb-2">
                        <i class="fas fa-user-check"></i> Aprovar Usuários Pendentes
                    </a>
                    <a href="{{ route('auditoria.index') }}" class="btn btn-info btn-block mb-2">
                        <i class="fas fa-history"></i> Visualizar Auditoria
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endif
@endsection

@section('scripts')
<script>
    // Auto-hide messages after 5 seconds
    document.addEventListener('DOMContentLoaded', function() {
        const successMessage = document.getElementById('success-message');
        const errorMessage = document.getElementById('error-message');

        if (successMessage) {
            setTimeout(function() {
                successMessage.style.transition = 'opacity 0.5s ease-out';
                successMessage.style.opacity = '0';
                setTimeout(function() {
                    successMessage.remove();
                }, 500);
            }, 5000);
        }

        if (errorMessage) {
            setTimeout(function() {
                errorMessage.style.transition = 'opacity 0.5s ease-out';
                errorMessage.style.opacity = '0';
                setTimeout(function() {
                    errorMessage.remove();
                }, 500);
            }, 5000);
        }

    });
</script>
@endsection
