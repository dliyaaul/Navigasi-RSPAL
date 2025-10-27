@extends('layouts.admin')

@section('title', 'Manajemen Ruangan')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Manajemen Ruangan</h1>
        <a href="{{ route('admin.rooms.create') }}" class="btn btn-primary"><i class="fas fa-plus me-1"></i> Tambah Ruangan</a>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Ruangan</th>
                            <th>Kategori</th>
                            <th>Link Maps</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($rooms as $index => $room)
                            <tr>
                                <td>{{ $rooms->firstItem() + $index }}</td>
                                <td>{{ $room->name }}</td>
                                <td><span
                                        class="badge bg-secondary">{{ $room->category->name ?? 'Tidak ada kategori' }}</span>
                                </td>
                                <td><a href="{{ $room->maps_url }}" target="_blank" class="text-truncate d-block"
                                        style="max-width: 200px;">{{ $room->maps_url }}</a></td>
                                <td>
                                    <a href="{{ route('admin.rooms.edit', $room) }}" class="btn btn-sm btn-warning"><i
                                            class="fas fa-edit"></i></a>
                                    <form action="{{ route('admin.rooms.destroy', $room) }}" method="POST"
                                        style="display: inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger"
                                            onclick="return confirm('Apakah Anda yakin ingin menghapus ruangan ini?')"><i
                                                class="fas fa-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">Tidak ada data ruangan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-center">
                {{ $rooms->links() }}
            </div>
        </div>
    </div>
@endsection
