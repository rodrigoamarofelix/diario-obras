@extends('layouts.admin')

@section('title', 'Notificações')
@section('page-title', 'Notificações')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
<li class="breadcrumb-item active">Notificações</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-bell"></i> Suas Notificações
                </h3>
            </div>
            <div class="card-body">
                <livewire:notificacao-component />
            </div>
        </div>
    </div>
</div>
@endsection



