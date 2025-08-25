@extends('admin.layouts.app')
@section('title', 'Edit Apoteker')
@section('content')
<div class="card-header mb-3">
        <h5>Edit Data Apoteker</h5>
        </div>
        <div class="card tbl-card p-3">
            <form action="{{ route('admin.apoteker.update', $apoteker->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row">
                    <!-- Nama Apoteker -->
                    <div class="col-md-6 mb-3">
                        <label for="name" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" 
                               id="name" name="name" value="{{ old('name', $apoteker->name) }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Username -->
                    <div class="col-md-6 mb-3">
                        <label for="username" class="form-label">Username <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('username') is-invalid @enderror" 
                               id="username" name="username" value="{{ old('username', $apoteker->username) }}" required>
                        @error('username')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div class="col-md-6 mb-3">
                        <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" 
                               id="email" name="email" value="{{ old('email', $apoteker->email) }}" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Phone -->
                    <div class="col-md-6 mb-3">
                        <label for="phone" class="form-label">Nomor Telepon</label>
                        <input type="text" class="form-control @error('phone') is-invalid @enderror" 
                               id="phone" name="phone" value="{{ old('phone', $apoteker->phone) }}" 
                               placeholder="Contoh: 081234567890">
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>


                    <!-- Password -->
                    <div class="col-md-6 mb-3">
                        <label for="password" class="form-label">Password Baru</label>
                        <div class="input-group">
                            <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                   id="password" name="password" minlength="8">
                            <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                <i class="ti ti-eye" id="passwordIcon"></i>
                            </button>
                        </div>
                        <small class="form-text text-muted">Kosongkan jika tidak ingin mengubah password. Minimal 8 karakter jika diisi.</small>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Confirm Password -->
                    <div class="col-md-6 mb-3">
                        <label for="password_confirmation" class="form-label">Konfirmasi Password Baru</label>
                        <div class="input-group">
                            <input type="password" class="form-control @error('password_confirmation') is-invalid @enderror" 
                                   id="password_confirmation" name="password_confirmation" minlength="8">
                            <button class="btn btn-outline-secondary" type="button" id="togglePasswordConfirm">
                                <i class="ti ti-eye" id="passwordConfirmIcon"></i>
                            </button>
                        </div>
                        @error('password_confirmation')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Address -->
                    <div class="col-12 mb-3">
                        <label for="address" class="form-label">Alamat Lengkap</label>
                        <textarea class="form-control @error('address') is-invalid @enderror" 
                                  id="address" name="address" rows="4" 
                                  placeholder="Masukkan alamat lengkap apoteker">{{ old('address', $apoteker->address) }}</textarea>
                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('admin.apoteker.index') }}" class="btn btn-secondary">
                        <i class="feather icon-arrow-left"></i> Kembali
                    </a>
                    <div>
                        <a href="{{ route('admin.apoteker.show', $apoteker->id) }}" class="btn btn-outline-info me-2">
                            <i class="feather icon-eye"></i> Lihat Detail
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="feather icon-save"></i> Update Data Apoteker
                        </button>
                    </div>
                </div>
            </form>
        </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Toggle password visibility
    const togglePassword = document.getElementById('togglePassword');
    const password = document.getElementById('password');
    const passwordIcon = document.getElementById('passwordIcon');

    togglePassword.addEventListener('click', function() {
        const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
        password.setAttribute('type', type);
        
        if (type === 'password') {
            passwordIcon.classList.remove('ti-eye-off');
            passwordIcon.classList.add('ti-eye');
        } else {
            passwordIcon.classList.remove('ti-eye');
            passwordIcon.classList.add('ti-eye-off');
        }
    });

    // Toggle password confirmation visibility
    const togglePasswordConfirm = document.getElementById('togglePasswordConfirm');
    const passwordConfirm = document.getElementById('password_confirmation');
    const passwordConfirmIcon = document.getElementById('passwordConfirmIcon');

    togglePasswordConfirm.addEventListener('click', function() {
        const type = passwordConfirm.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordConfirm.setAttribute('type', type);
        
        if (type === 'password') {
            passwordConfirmIcon.classList.remove('ti-eye-off');
            passwordConfirmIcon.classList.add('ti-eye');
        } else {
            passwordConfirmIcon.classList.remove('ti-eye');
            passwordConfirmIcon.classList.add('ti-eye-off');
        }
    });

    // Password confirmation validation
    passwordConfirm.addEventListener('input', function() {
        if (password.value !== passwordConfirm.value) {
            passwordConfirm.setCustomValidity('Password tidak cocok');
        } else {
            passwordConfirm.setCustomValidity('');
        }
    });

    // Format phone number
    const phoneInput = document.getElementById('phone');
    phoneInput.addEventListener('input', function() {
        // Remove non-numeric characters
        let value = this.value.replace(/\D/g, '');
        
        // Limit to 15 digits
        if (value.length > 15) {
            value = value.slice(0, 15);
        }
        
        this.value = value;
    });

});
</script>
@endpush