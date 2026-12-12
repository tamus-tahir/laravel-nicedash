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
                                    <button type="button" class="btn-action btn-action-detail" title="Detail"
                                        aria-label="Detail User" data-bs-toggle="modal" data-bs-target="#detailModal"
                                        data-url="{{ route('user.show', $user->id) }}">
                                        <i class="fa-solid fa-eye"></i>
                                    </button>
                                    <a href="{{ route('user.edit', $user->id) }}" class="btn-action btn-action-edit"
                                        title="Ubah" aria-label="Ubah User">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <button type="button" class="btn-action btn-action-delete" title="Hapus"
                                        aria-label="Hapus User" data-bs-toggle="modal" data-bs-target="#deleteModal"
                                        data-url="{{ route('user.destroy', $user->id) }}">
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
        <div class="modal fade custom-modal" id="detailModal" tabindex="-1" aria-labelledby="detailModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold" id="detailModalLabel">Detail User</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body" id="detailContent">
                        <div class="text-center py-4 text-muted small">
                            <div class="spinner-border spinner-border-sm me-2" role="status"></div>
                            Memuat data...
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger border rounded-3 px-3"
                            data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade custom-modal" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-sm">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold text-danger" id="deleteModalLabel">Konfirmasi Hapus</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <form id="deleteForm" method="post">
                        @csrf
                        @method('DELETE')
                        <div class="modal-body">
                            <p class="mb-0 small text-secondary">
                                Apakah Anda yakin ingin menghapus data?
                            </p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light border rounded-3 px-3"
                                data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-cancel">
                                <i class="fa-solid fa-trash-can"></i>
                                <span>Hapus</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endpush

    @push('scripts')
        <script>
            $(document).on('click', '.btn-action-detail', function() {
                const url = $(this).data('url');
                $('#detailContent').html(
                    '<div class="text-center py-4 text-muted small">' +
                    '<div class="spinner-border spinner-border-sm me-2" role="status"></div>' +
                    'Memuat data...' +
                    '</div>'
                );

                $.get(url)
                    .done(function(response) {
                        $('#detailContent').html(response);
                    })
                    .fail(function() {
                        $('#detailContent').html(
                            '<div class="alert alert-danger mb-0 small">Gagal memuat detail user.</div>'
                        );
                    });
            });

            $(document).on('click', '.btn-action-delete', function() {
                $('#deleteForm').attr('action', $(this).data('url'));
            });
        </script>
    @endpush
</x-app>
