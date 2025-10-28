<form wire:submit.prevent="updatePassword">
    @if (session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="icon fas fa-check"></i>
            {{ session('success') }}
        </div>
    @endif

    <div class="form-group">
        <label for="current_password">Senha Atual</label>
        <input type="password" class="form-control" id="current_password" wire:model="current_password" required>
        @error('current_password')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group">
        <label for="password">Nova Senha</label>
        <input type="password" class="form-control" id="password" wire:model="password" required minlength="8">
        @error('password')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group">
        <label for="password_confirmation">Confirmar Nova Senha</label>
        <input type="password" class="form-control" id="password_confirmation" wire:model="password_confirmation" required>
        @error('password_confirmation')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit" class="btn btn-primary">
        <i class="fas fa-save"></i> Atualizar Senha
    </button>
</form>
