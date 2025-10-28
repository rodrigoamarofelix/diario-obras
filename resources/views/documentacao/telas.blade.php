@extends('layouts.admin')

@section('title', 'Documentação - Telas do Sistema')

@section('page-title', '📖 Documentação - Telas do Sistema')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
<li class="breadcrumb-item"><a href="#">Documentação</a></li>
<li class="breadcrumb-item active">Telas do Sistema</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-book"></i> Documentação Completa das Telas do Sistema
                    </h3>
                </div>
                <div class="card-body p-0">
                    <iframe src="{{ asset('documentacao_com_prints.html') }}"
                            style="width: 100%; height: calc(100vh - 200px); border: none; min-height: 800px;">
                    </iframe>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


