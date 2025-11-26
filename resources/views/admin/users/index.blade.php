@extends('layouts.admin')

@section('title', 'Kelola Pengguna')

@section('content')

<h3 class="fw-bold mb-3">Kelola Pengguna</h3>

<a href="{{ route('admin.users.create') }}" class="btn btn-primary mb-3">+ Tambah Pengguna</a>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card p-3">
<table class="table table-bordered">
    <thead class="table-dark">
        <tr>
            <th>Nama</th>
            <th>Username</th>
            <th>Kontak</th>
            <th>Role</th>
            <th>Status</th>
            <th>Dibuat</th>
            <th width="220">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($users as $u)
        <tr>
            <td>{{ $u->name }}</td>
            <td>{{ $u->username }}</td>
            <td>{{ $u->kontak }}</td>
            <td>{{ ucfirst($u->role) }}</td>

            <!-- Status Approve -->
            <td>
                @if($u->is_approved)
                    <span class="badge bg-success">Approved</span>
                @else
                    <span class="badge bg-warning text-dark">Menunggu</span>
                @endif
            </td>

            <td>{{ $u->created_at->format('d M Y') }}</td>

            <td>
                <!-- Tombol Edit -->
                <a href="{{ route('admin.users.edit', $u->id) }}" class="btn btn-warning btn-sm">
                    Edit
                </a>

                <!-- Tombol Hapus -->
                <form action="{{ route('admin.users.destroy', $u->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button onclick="return confirm('Hapus pengguna?')" class="btn btn-danger btn-sm">
                        Hapus
                    </button>
                </form>

                <!-- Tombol Approve jika belum disetujui -->
                @if($u->role == 'member' && $u->is_approved == 0)
                    <form action="{{ route('admin.users.approve', $u->id) }}" method="POST" class="d-inline">
                        @csrf
                        <button class="btn btn-success btn-sm"
                                onclick="return confirm('Setujui pengguna ini?')">
                            Approve
                        </button>
                    </form>
                @endif
            </td>

        </tr>
        @endforeach
    </tbody>
</table>
</div>

@endsection
