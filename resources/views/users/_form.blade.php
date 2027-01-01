@php $user ??= null; @endphp
{{-- Row 1 --}}
<div class="row">
    <div class="col-md-6">
        <div class="mb-4">
            <label class="form-label fw-bold" for="last_name">Nom</label>
            <input 
                class="form-control @error('last_name') is-invalid @enderror"
                value="{{ old('last_name', $user?->last_name) }}" 
                type="text" name="last_name" id="last_name" placeholder="Saisissez le nom ici">
            @error('last_name')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-4">
            <label class="form-label fw-bold" for="first_name">Prénom</label>
            <input 
                class="form-control @error('first_name') is-invalid @enderror"
                value="{{ old('first_name', $user?->first_name) }}"
                type="text" name="first_name" id="first_name" placeholder="Saisissez le prénom ici">
            @error('first_name')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>
</div>
{{-- Row 2 --}}
<div class="row">
    <div class="col-md-6">
        <div class="mb-4">
            <label class="form-label fw-bold" for="birth_date">Date de naissance</label>
            <input
                class="form-control @error('birth_date') is-invalid @enderror"
                value="{{ old('birth_date', $user?->birth_date?->format('Y-m-d')) }}" 
                type="date" name="birth_date" id="birth_date">
            @error('birth_date')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-4">
            <label class="form-label fw-bold" for="sex">Sexe</label>
            <select
                class="form-select @error('sex') is-invalid @enderror"
                name="sex" id="sex">
                @foreach (App\Enums\UserSex::cases() as $sex)
                    <option value="{{ $sex->value }}" @selected(old('sex', $user?->sex?->value) === $sex->value)>
                        {{ $sex->label() }}
                    </option>
                @endforeach
            </select>
            @error('sex')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>
</div>
{{-- Row 3 --}}
<div class="row">
    <div class="col-md-6">
        <div class="mb-4">
            <label class="form-label fw-bold" for="email">Email</label>
            <input 
                class="form-control @error('email') is-invalid @enderror"
                value="{{ old('email', $user?->email) }}"
                type="email" name="email" id="email" placeholder="Saisissez l'email ici">
            @error('email')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-4">
            <label class="form-label fw-bold" for="phone">Numéro de téléphone</label>
            <input 
                class="form-control @error('phone') is-invalid @enderror"
                value="{{ old('phone', $user?->phone) }}"
                type="text" name="phone" id="phone" placeholder="Saisissez le numéro de téléphone ici">
            @error('phone')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>
</div>
{{-- Row 4 --}}
<div class="row">
    <div class="col-md-6">
        <div class="mb-4">
            <label class="form-label fw-bold" for="role">Rôle</label>
            <select
                class="form-select @error('role') is-invalid @enderror"
                name="role" id="role">
                <option value="">Choisissez un rôle</option>
                @foreach (App\Enums\UserRole::cases() as $role)
                    <option value="{{ $role->value }}" @selected(old('role', $user?->role?->value) === $role->value)>
                        {{ $role->label() }}
                    </option>
                @endforeach
            </select>
            @error('role')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-4">
            <label class="form-label fw-bold" for="is_active">Statut du compte</label>
            @php $isActive = (string) old('is_active', (int) $user?->is_active); @endphp
            <select
                class="form-select @error('is_active') is-invalid @enderror"
                name="is_active" id="is_active">
                <option value="1" @selected($isActive === '1')>Actif</option>
                <option value="0" @selected($isActive === '0')>Inactif</option>
            </select>
            @error('is_active')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>
</div>
