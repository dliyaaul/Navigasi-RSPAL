<div class="card">
    <div class="card-header">
        <h5 class="mb-0">{{ isset($room) ? 'Edit Ruangan' : 'Tambah Ruangan Baru' }}</h5>
    </div>
    <div class="card-body">
        <form action="{{ isset($room) ? route('admin.rooms.update', $room) : route('admin.rooms.store') }}"
            method="POST">
            @csrf
            @if (isset($room))
                @method('PUT')
            @endif

            <div class="mb-3">
                <label for="name" class="form-label">Nama Ruangan</label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name"
                    name="name" value="{{ old('name', $room->name ?? '') }}" required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="category_id" class="form-label">Kategori</label>
                <select class="form-select @error('category_id') is-invalid @enderror" id="category_id"
                    name="category_id" required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach ($categories as $id => $name)
                        <option value="{{ $id }}"
                            {{ old('category_id', $room->category_id ?? '') == $id ? 'selected' : '' }}>
                            {{ $name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="address" class="form-label">Alamat</label>
                <textarea class="form-control @error('address') is-invalid @enderror" id="address" name="address" rows="2">{{ old('address', $room->address ?? '') }}</textarea>
                @error('address')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="maps_url" class="form-label">Link Google Maps</label>
                <input type="url" class="form-control @error('maps_url') is-invalid @enderror" id="maps_url"
                    name="maps_url" value="{{ old('maps_url', $room->maps_url ?? '') }}" required>
                @error('maps_url')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save me-1"></i> Simpan
            </button>
        </form>
    </div>
</div>
