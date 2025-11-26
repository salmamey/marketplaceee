<h3>User Pending Approval</h3>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Username</th>
            <th>Nama</th>
            <th>Kontak</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($users as $user)
        <tr>
            <td>{{ $user->username }}</td>
            <td>{{ $user->name }}</td>
            <td>{{ $user->kontak }}</td>
            <td>
                <form action="{{ route('admin.users.approve', $user->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-success btn-sm">Approve</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
