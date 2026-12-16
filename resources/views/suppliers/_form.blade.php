<form action="{{ $supplier->exists ? route('suppliers.update', $supplier) : route('suppliers.store') }}"
      method="POST" class="col-md-8 col-lg-6">
    @csrf
    @if($supplier->exists)
        @method('PUT')
    @endif

    <div class="mb-3">
        <label for="name" class="form-label">Nom *</label>
        <input type="text" id="name" name="name" value="{{ old('name', $supplier->name) }}"
               class="form-control @error('name') is-invalid @enderror">
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email', $supplier->email) }}"
               class="form-control @error('email') is-invalid @enderror">
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="phone" class="form-label">Téléphone</label>
        <input type="text" id="phone" name="phone" value="{{ old('phone', $supplier->phone) }}"
               class="form-control @error('phone') is-invalid @enderror">
        @error('phone')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="address" class="form-label">Adresse</label>
        <input type="text" id="address" name="address" value="{{ old('address', $supplier->address) }}"
               class="form-control @error('address') is-invalid @enderror">
        @error('address')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit" class="btn btn-primary">Enregistrer</button>
    <a href="{{ route('suppliers.index') }}" class="btn btn-outline-secondary">Annuler</a>
</form>