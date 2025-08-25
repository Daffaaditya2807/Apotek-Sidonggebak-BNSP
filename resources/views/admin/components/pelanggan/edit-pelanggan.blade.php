@extends('admin.layouts.app')
@section('title', 'Edit Pelanggan')
@section('content')
<div class="card-header mb-3">
        <h5>Edit Data Pelanggan</h5>
        </div>
        <div class="card tbl-card p-3">
            <form action="{{ route('admin.pelanggan.update', $pelanggan->id_pelanggan) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row">
                    <!-- Nama Pelanggan -->
                    <div class="col-md-6 mb-3">
                        <label for="nama" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('nama') is-invalid @enderror" 
                               id="nama" name="nama" value="{{ old('nama', $pelanggan->nama) }}" required>
                        @error('nama')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Username -->
                    <div class="col-md-6 mb-3">
                        <label for="username" class="form-label">Username <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('username') is-invalid @enderror" 
                               id="username" name="username" value="{{ old('username', $pelanggan->username) }}" required>
                        <small class="form-text text-muted">Username harus unik dan akan digunakan untuk login</small>
                        @error('username')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Telepon -->
                    <div class="col-md-6 mb-3">
                        <label for="telepon" class="form-label">Nomor Telepon <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('telepon') is-invalid @enderror" 
                               id="telepon" name="telepon" value="{{ old('telepon', $pelanggan->telepon) }}" required
                               placeholder="Contoh: 081234567890">
                        @error('telepon')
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
                        <small class="form-text text-muted">Kosongkan jika tidak ingin mengubah password</small>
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

                    <!-- Placeholder for alignment -->
                    <div class="col-md-6 mb-3"></div>

                    <!-- Alamat -->
                    <div class="col-12 mb-3">
                        <label for="alamat" class="form-label">Alamat Lengkap <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('alamat') is-invalid @enderror" 
                                  id="alamat" name="alamat" rows="4" required
                                  placeholder="Masukkan alamat lengkap pelanggan">{{ old('alamat', $pelanggan->alamat) }}</textarea>
                        @error('alamat')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('admin.pelanggan') }}" class="btn btn-secondary">
                        <i class="feather icon-arrow-left"></i> Kembali
                    </a>
                    <div>
                        <a href="{{ route('admin.pelanggan.show', $pelanggan->id_pelanggan) }}" class="btn btn-outline-info me-2">
                            <i class="feather icon-eye"></i> Lihat Detail
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="feather icon-save"></i> Update Data Pelanggan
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

    if (togglePassword) {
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
    }

    // Toggle password confirmation visibility
    const togglePasswordConfirm = document.getElementById('togglePasswordConfirm');
    const passwordConfirm = document.getElementById('password_confirmation');
    const passwordConfirmIcon = document.getElementById('passwordConfirmIcon');

    if (togglePasswordConfirm) {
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
    }

    // Password confirmation validation
    if (passwordConfirm) {
        passwordConfirm.addEventListener('input', function() {
            if (password.value !== passwordConfirm.value) {
                passwordConfirm.setCustomValidity('Password tidak cocok');
            } else {
                passwordConfirm.setCustomValidity('');
            }
        });
    }

    // Format phone number
    const phoneInput = document.getElementById('telepon');
    if (phoneInput) {
        phoneInput.addEventListener('input', function() {
            // Allow numbers, spaces, dashes, parentheses, and plus signs
            let value = this.value.replace(/[^\d\s\-\(\)\+]/g, '');
            
            // Limit to 20 characters
            if (value.length > 20) {
                value = value.slice(0, 20);
            }
            
            this.value = value;
        });
    }

    // Username validation (no spaces, special characters)
    const usernameInput = document.getElementById('username');
    if (usernameInput) {
        usernameInput.addEventListener('input', function() {
            // Remove spaces and convert to lowercase
            let value = this.value.replace(/\s/g, '').toLowerCase();
            
            // Remove special characters except underscore and numbers
            value = value.replace(/[^a-z0-9_]/g, '');
            
            // Limit to 255 characters
            if (value.length > 255) {
                value = value.slice(0, 255);
            }
            
            this.value = value;
        });
    }

    // Capitalize first letter of customer name
    const namaInput = document.getElementById('nama');
    if (namaInput) {
        namaInput.addEventListener('input', function() {
            let words = this.value.split(' ');
            words = words.map(word => {
                if (word.length > 0) {
                    return word.charAt(0).toUpperCase() + word.slice(1).toLowerCase();
                }
                return word;
            });
            this.value = words.join(' ');
        });
    }

    // Character counter for alamat
    const alamatInput = document.getElementById('alamat');
    if (alamatInput) {
        const maxLength = 500;
        
        // Create character counter
        const counterDiv = document.createElement('div');
        counterDiv.className = 'form-text text-muted';
        counterDiv.innerHTML = `<span id="alamatCounter">${alamatInput.value.length}</span>/${maxLength} karakter`;
        alamatInput.parentNode.appendChild(counterDiv);
        
        alamatInput.addEventListener('input', function() {
            const currentLength = this.value.length;
            const counter = document.getElementById('alamatCounter');
            counter.textContent = currentLength;
            
            if (currentLength > maxLength * 0.9) {
                counter.parentNode.className = 'form-text text-warning';
            } else if (currentLength >= maxLength) {
                counter.parentNode.className = 'form-text text-danger';
            } else {
                counter.parentNode.className = 'form-text text-muted';
            }
        });
    }

    // Form validation enhancement
    const form = document.querySelector('form');
    if (form) {
        form.addEventListener('submit', function(e) {
            const nama = document.getElementById('nama').value.trim();
            const username = document.getElementById('username').value.trim();
            const telepon = document.getElementById('telepon').value.trim();
            const alamat = document.getElementById('alamat').value.trim();
            const password = document.getElementById('password').value;
            const passwordConfirm = document.getElementById('password_confirmation').value;
            
            let isValid = true;
            let errorMessage = '';
            
            if (nama.length < 3) {
                isValid = false;
                errorMessage += 'Nama pelanggan minimal 3 karakter.\n';
            }
            
            if (username.length < 3) {
                isValid = false;
                errorMessage += 'Username minimal 3 karakter.\n';
            }
            
            if (telepon.length < 8) {
                isValid = false;
                errorMessage += 'Nomor telepon minimal 8 karakter.\n';
            }
            
            if (alamat.length < 10) {
                isValid = false;
                errorMessage += 'Alamat minimal 10 karakter.\n';
            }
            
            // Only validate password if it's provided
            if (password.length > 0 && password.length < 8) {
                isValid = false;
                errorMessage += 'Password minimal 8 karakter.\n';
            }
            
            if (password !== passwordConfirm) {
                isValid = false;
                errorMessage += 'Konfirmasi password tidak cocok.\n';
            }
            
            if (!isValid) {
                e.preventDefault();
                alert('Validasi gagal:\n\n' + errorMessage);
            }
        });
    }
});
</script>
@endpush