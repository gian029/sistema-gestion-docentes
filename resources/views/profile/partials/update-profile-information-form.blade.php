<div class="col-12 col-lg-8">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white">
            <h5 class="mb-0"><i class="fas fa-id-card me-2 text-primary"></i>Información del Perfil</h5>
        </div>
        <div class="card-body">
            <form method="post" action="{{ route('profile.update') }}" class="row g-3">
                @csrf
                @method('patch')

                <div class="col-12">
                    <label for="name" class="form-label">
                        Nombre
                        @if ($user->esDocente())
                            <i class="fas fa-lock ms-1 text-secondary" aria-hidden="true"></i>
                        @endif
                    </label>
                    <input id="name" name="name" type="text"
                           class="form-control @if ($user->esDocente()) bg-light @endif @error('name') is-invalid @enderror"
                           value="{{ old('name', $user->name) }}" required autocomplete="name"
                           @if ($user->esDocente()) readonly aria-describedby="nameHelp" @else autofocus @endif>
                    @if ($user->esDocente())
                        <div id="nameHelp" class="form-text">
                            <i class="fas fa-lock me-1" aria-hidden="true"></i>Solo el administrador puede modificar este nombre.
                        </div>
                    @endif
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label for="email" class="form-label">Email</label>
                    <input id="email" name="email" type="email" class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email', $user->email) }}" required autocomplete="username"
                           @if ($user->esDocente()) autofocus @endif>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i>Guardar
                    </button>

                    @if (session('status') === 'profile-updated')
                        <span class="ms-2 text-success small">
                            <i class="fas fa-check-circle me-1"></i>Guardado.
                        </span>
                    @endif
                </div>
            </form>
        </div>
    </div>
</div>
