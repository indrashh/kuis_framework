<form action="{{ $food ? route('admin-food.update', ['admin_food' => $food->id]) : route('admin-food.store') }}" method="POST" enctype="multipart/form-data">
    @csrf @if ($food) @method('PUT') @endif
    @if ($food)
        <div class="mb-3"><label class="form-label">ID</label><input type="text" value="{{ $food->id }}" class="form-control" readonly></div>
    @endif
    <div class="mb-3"><label class="form-label">Gambar Menu</label>
        @if ($food?->gambar)
            <div class="mb-2"><img src="{{ asset('food-images/' . $food->gambar) }}" alt="{{ $food->nama }}" width="140" class="rounded"></div>
        @endif
        <input name="gambar" type="file" accept="image/*" class="form-control @error('gambar') is-invalid @enderror" {{ $food ? '' : 'required' }}>
        <small class="text-muted">Format JPG, PNG, WEBP. Maksimal 2 MB.</small>
        @error('gambar')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="mb-3"><label class="form-label">Nama</label>
        <input name="nama" type="text" value="{{ old('nama', $food?->nama) }}" class="form-control @error('nama') is-invalid @enderror" required>
        @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="mb-3"><label class="form-label">Kategori</label>
        <select name="kategori" class="form-select @error('kategori') is-invalid @enderror" required>
            @foreach (['popcorn' => 'Popcorn', 'bakery' => 'Bakery', 'drink' => 'Drink'] as $value => $label)
                <option value="{{ $value }}" @selected(old('kategori', $food?->kategori) === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('kategori')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    @foreach (['harga' => 'Harga', 'stok' => 'Stok'] as $field => $label)
        <div class="mb-3"><label class="form-label">{{ $label }}</label>
            <input name="{{ $field }}" type="{{ in_array($field, ['harga', 'stok']) ? 'number' : 'text' }}" min="{{ in_array($field, ['harga', 'stok']) ? '0' : '' }}" value="{{ old($field, $food?->{$field}) }}" class="form-control @error($field) is-invalid @enderror" required>
            @error($field)<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    @endforeach
    <button class="btn btn-primary">{{ $submit }}</button>
    <a href="{{ route('admin-food.index') }}" class="btn btn-secondary">Batal</a>
</form>
