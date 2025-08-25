<!-- Login User Modal -->
<div class="modal fade" id="loginUserModal" tabindex="-1" role="dialog" aria-labelledby="loginUserModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="loginUserModalLabel">Masuk Pelanggan</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ route('user.login') }}" method="POST" id="loginUserForm">
                    @csrf
                    
                    <div class="form-group mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" 
                               class="form-control" 
                               id="username" 
                               name="username" 
                               placeholder="Masukkan username"
                               required>
                    </div>
                    
                    <div class="form-group mb-4">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" 
                               class="form-control" 
                               id="password" 
                               name="password" 
                               placeholder="Masukkan password"
                               required>
                    </div>
                    
                    <div class="d-grid gap-2 mb-3">
                        <button type="submit" class="btn btn-primary btn-login">
                            <i class="icon-user me-2"></i>
                            Masuk
                        </button>
                    </div>
                    
                    <div class="text-center">
                        <small class="text-muted">
                            Belum punya akun? 
                            <a href="{{ route('register') }}" class="text-primary">
                                Daftar disini
                            </a>
                        </small>
                    </div>
                    
                    <div class="divider">
                        <span>atau</span>
                    </div>
                    
                    <div class="text-center">
                        <a href="#" data-dismiss="modal" data-toggle="modal" data-target="#adminLoginModal" class="btn btn-outline-danger btn-sm">
                            <i class="icon-gear me-2"></i>
                            Masuk sebagai Admin
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Register User Modal -->
<div class="modal fade" id="registerUserModal" tabindex="-1" role="dialog" aria-labelledby="registerUserModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="registerUserModalLabel">Daftar Pelanggan</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ route('user.register') }}" method="POST" id="registerUserForm">
                    @csrf
                    
                    <div class="form-group mb-3">
                        <label for="register_username" class="form-label">Username</label>
                        <input type="text" 
                               class="form-control" 
                               id="register_username" 
                               name="username" 
                               placeholder="Masukkan username"
                               required>
                    </div>
                    
                    <div class="form-group mb-3">
                        <label for="register_email" class="form-label">Email</label>
                        <input type="email" 
                               class="form-control" 
                               id="register_email" 
                               name="email" 
                               placeholder="Masukkan email"
                               required>
                    </div>
                    
                    <div class="form-group mb-3">
                        <label for="register_phone" class="form-label">Nomor Telepon</label>
                        <input type="text" 
                               class="form-control" 
                               id="register_phone" 
                               name="phone" 
                               placeholder="Masukkan nomor telepon">
                    </div>
                    
                    <div class="form-group mb-3">
                        <label for="register_address" class="form-label">Alamat</label>
                        <textarea class="form-control" 
                                  id="register_address" 
                                  name="address" 
                                  rows="2" 
                                  placeholder="Masukkan alamat lengkap"></textarea>
                    </div>
                    
                    <div class="form-group mb-3">
                        <label for="register_password" class="form-label">Password</label>
                        <input type="password" 
                               class="form-control" 
                               id="register_password" 
                               name="password" 
                               placeholder="Masukkan password"
                               required>
                    </div>
                    
                    <div class="form-group mb-4">
                        <label for="register_password_confirmation" class="form-label">Konfirmasi Password</label>
                        <input type="password" 
                               class="form-control" 
                               id="register_password_confirmation" 
                               name="password_confirmation" 
                               placeholder="Konfirmasi password"
                               required>
                    </div>
                    
                    <div class="d-grid gap-2 mb-3">
                        <button type="submit" class="btn btn-primary btn-register">
                            <i class="icon-user-plus me-2"></i>
                            Daftar
                        </button>
                    </div>
                    
                    <div class="text-center">
                        <small class="text-muted">
                            Sudah punya akun? 
                            <a href="#" data-dismiss="modal" data-toggle="modal" data-target="#loginUserModal" class="text-primary">
                                Masuk disini
                            </a>
                        </small>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Admin Login Modal -->
<div class="modal fade" id="adminLoginModal" tabindex="-1" role="dialog" aria-labelledby="adminLoginModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="adminLoginModalLabel">
                    <i class="icon-gear me-2"></i>
                    Login Admin
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ route('admin.login') }}" method="POST" id="adminLoginForm">
                    @csrf
                    
                    <div class="form-group mb-3">
                        <label for="admin_username" class="form-label">Username Admin</label>
                        <input type="text" 
                               class="form-control" 
                               id="admin_username" 
                               name="username" 
                               placeholder="Masukkan username admin"
                               required>
                    </div>
                    
                    <div class="form-group mb-4">
                        <label for="admin_password" class="form-label">Password Admin</label>
                        <input type="password" 
                               class="form-control" 
                               id="admin_password" 
                               name="password" 
                               placeholder="Masukkan password admin"
                               required>
                    </div>
                    
                    <div class="d-grid gap-2 mb-3">
                        <button type="submit" class="btn btn-danger btn-admin-login">
                            <i class="icon-gear me-2"></i>
                            Masuk Admin
                        </button>
                    </div>
                    
                    <div class="text-center">
                        <small class="text-muted">
                            Bukan admin? 
                            <a href="#" data-dismiss="modal" data-toggle="modal" data-target="#loginUserModal" class="text-primary">
                                Login sebagai pelanggan
                            </a>
                        </small>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>