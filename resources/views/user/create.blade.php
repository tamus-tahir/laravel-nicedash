<x-app>

    <x-slot:title>{{ $title }}</x-slot>

    <div class="dash-card fw-bold">
        {{ $title }}
    </div>

    <div class="dash-card">
        <form id="userPageForm" class="form dash-form" action="{{ route('user.store') }}" method="post"
            enctype="multipart/form-data">

            @csrf

            <div class="row g-3">
                <!-- Nama Lengkap -->
                <div class="col-md-6">
                    <label for="inputNama" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                    <input value="{{ old('name') }}" type="text"
                        class="form-control @error('name') is-invalid @enderror" id="inputNama" name="name"
                        placeholder="Masukkan nama lengkap" required
                        data-parsley-required-message="Nama lengkap wajib diisi." />

                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Email -->
                <div class="col-md-6">
                    <label value="{{ old('email') }}" for="inputEmail" class="form-label">Email <span
                            class="text-danger">*</span></label>
                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="inputEmail"
                        name="email" placeholder="nama@nicedash.io" required data-parsley-type="email"
                        data-parsley-required-message="Email wajib diisi."
                        data-parsley-type-message="Format email tidak valid." />
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Kata Sandi -->
                <div class="col-md-6">
                    <label for="inputPassword" class="form-label">
                        Kata Sandi <span class="text-danger" id="passwordRequiredMark">*</span>
                    </label>
                    <div class="auth-input-wrap">
                        <input type="password" class="form-control pe-5 @error('password') is-invalid @enderror"
                            id="inputPassword" name="password" placeholder="Minimal 6 karakter" required
                            data-parsley-minlength="6" data-parsley-required-message="Kata sandi wajib diisi."
                            data-parsley-minlength-message="Kata sandi minimal 6 karakter."
                            data-parsley-errors-container="#passwordError" />
                        <button type="button" class="password-toggle-btn" data-toggle-password="inputPassword"
                            aria-label="Tampilkan atau sembunyikan kata sandi" title="Tampilkan kata sandi">
                            <i class="fa-regular fa-eye"></i>
                        </button>
                    </div>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Konfirmasi Kata Sandi -->
                <div class="col-md-6">
                    <label for="inputConfirmPassword" class="form-label">
                        Konfirmasi Kata Sandi <span class="text-danger" id="confirmRequiredMark">*</span>
                    </label>
                    <div class="auth-input-wrap">
                        <input type="password"
                            class="form-control pe-5 @error('password_confirmation') is-invalid @enderror"
                            id="inputConfirmPassword" name="password_confirmation" placeholder="Ulangi kata sandi"
                            required data-parsley-equalto="#inputPassword"
                            data-parsley-required-message="Konfirmasi kata sandi wajib diisi."
                            data-parsley-equalto-message="Konfirmasi kata sandi tidak cocok."
                            data-parsley-errors-container="#confirmPasswordError" />
                        <button type="button" class="password-toggle-btn" data-toggle-password="inputConfirmPassword"
                            aria-label="Tampilkan atau sembunyikan konfirmasi kata sandi" title="Tampilkan kata sandi">
                            <i class="fa-regular fa-eye"></i>
                        </button>
                    </div>
                    @error('password_confirmation')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Role -->
                <div class="col-md-4">
                    <label for="inputRole" class="form-label">Role <span class="text-danger">*</span></label>
                    <select class="form-select @error('role') is-invalid @enderror" id="inputRole" name="role"
                        required data-parsley-required-message="Role wajib dipilih.">
                        <option value="">-- Pilih Role --</option>
                        <option value="Superadmin">Superadmin</option>
                        <option value="Admin">Admin</option>
                    </select>
                    @error('role')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <!-- Form Actions -->
            <div class="dash-form-actions">
                <a href="{{ route('user.index') }}" class="btn btn-cancel">
                    <i class="fa-solid fa-xmark"></i>
                    <span>Batal</span>
                </a>
                <button type="submit" class="btn btn-brand" id="saveUserBtn">
                    <i class="fa-solid fa-floppy-disk"></i>
                    <span>Simpan</span>
                </button>
            </div>
        </form>
    </div>

    @push('modals')
    @endpush

    @push('scripts')
    @endpush
</x-app>
