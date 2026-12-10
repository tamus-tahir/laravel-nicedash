<x-app>

    <x-slot:title>{{ $title }}</x-slot>

    <div class="dash-card fw-bold">
        {{ $title }}
    </div>

    <div class="dash-card">

        <a href="{{ route('user.create') }}" class="btn btn-brand mb-2">
            <i class="fa-solid fa-user-plus"></i>
            <span>Tambah</span>
        </a>

        <div class="table-responsive">
            <table id="usersTable" class="table table-bordered dash-table datatable align-middle w-100">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th class="text-center no-sort">Aksi</th>
                    </tr>
                </thead>
                <tbody>

                    @foreach ($users as $user)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->role }}</td>
                            <td class="text-center text-nowrap">
                                <div class="action-group">
                                    <a href="tambah-user.html?id=1" class="btn-action btn-action-edit" title="Ubah"
                                        aria-label="Ubah User">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <button type="button" class="btn-action btn-action-delete" title="Hapus"
                                        aria-label="Hapus User">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach

                </tbody>

            </table>
        </div>
    </div>

    @push('modals')
    @endpush

    @push('scripts')
    @endpush
</x-app>
