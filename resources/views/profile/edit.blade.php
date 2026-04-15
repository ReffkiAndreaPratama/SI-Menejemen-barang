@extends('layouts.app')

@section('title', 'Profil Pengguna')

@section('content')

<style>
.profile-card {
    background: #ffffff;
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.05);
}

.profile-avatar {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 48px;
    margin: auto;
    border: 3px solid #e5e7eb;
    object-fit: cover;
    overflow: hidden;
}

.profile-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.photo-upload-section {
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
    color: white;
    border-radius: 12px;
    padding: 16px;
    margin-top: 16px;
    text-align: center;
}

.section-card {
    background: #ffffff;
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.05);
}

.section-title {
    font-weight: 600;
    margin-bottom: 15px;
}

.upload-input-hidden {
    display: none;
}

.btn-upload-photo {
    background: white;
    border: none;
    color: #2563eb;
    padding: 8px 16px;
    border-radius: 6px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    font-size: 14px;
}

.btn-upload-photo:hover {
    background: #f3f4f6;
    transform: scale(1.05);
}

.btn-delete-photo {
    background: #ef4444;
    border: none;
    color: white;
    padding: 6px 12px;
    border-radius: 6px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    font-size: 12px;
}

.btn-delete-photo:hover {
    background: #dc2626;
}

.form-control:focus,
.form-select:focus {
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.form-label {
    color: #374151;
    font-weight: 600;
}
</style>

<div class="container-fluid">

    <h4 class="fw-bold mb-1">Profil Pengguna & Keamanan</h4>
    <p class="text-muted mb-4">
        Kelola informasi akun dan pengaturan keamanan kata sandi Anda.
    </p>

    <div class="row g-4">

        <!-- LEFT PROFILE CARD -->
        <div class="col-md-4">

            <div class="profile-card text-center">

                <div class="profile-avatar mb-3" id="avatarDisplay">
                    @if(auth()->user()->foto_profil && file_exists(public_path('foto_profil/' . auth()->user()->foto_profil)))
                        <img src="{{ asset('foto_profil/' . auth()->user()->foto_profil) }}" alt="{{ auth()->user()->name }}">
                    @else
                        <img src="{{ auth()->user()->getAvatarDefault() }}" alt="Avatar Default">
                    @endif
                </div>

                <h5 class="fw-bold mb-1">{{ auth()->user()->name }}</h5>
                <small class="text-muted">
                    ID User: {{ auth()->user()->id }}
                </small>

                <div class="mt-2">
                    <span class="badge bg-primary text-capitalize">
                        {{ auth()->user()->role }}
                    </span>
                </div>

                <hr>

                <div class="text-start small">
                    <p class="mb-1"><strong>Email:</strong><br>
                        {{ auth()->user()->email }}
                    </p>

                    <p class="mb-1"><strong>Terdaftar:</strong><br>
                        {{ auth()->user()->created_at->format('d M Y') }}
                    </p>
                </div>

                <!-- PHOTO UPLOAD SECTION -->
                <div class="photo-upload-section">
                    <div style="font-size: 12px; margin-bottom: 8px;">
                        <i class="fas fa-cloud-upload-alt"></i> Kelola Foto Profil
                    </div>
                    <div class="d-flex gap-2 justify-content-center">
                        <button type="button" 
                                class="btn-upload-photo"
                                onclick="document.getElementById('fotoProfilInput').click()">
                            <i class="fas fa-camera"></i> Upload
                        </button>
                        @if(auth()->user()->foto_profil && file_exists(public_path('foto_profil/' . auth()->user()->foto_profil)))
                            <form action="{{ route('profile.deletePhoto') }}" method="POST" style="display: inline;" onsubmit="return confirm('Hapus foto profil?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-delete-photo">
                                    <i class="fas fa-trash"></i> Hapus
                                </button>
                            </form>
                        @endif
                    </div>
                    <small style="display: block; margin-top: 8px; opacity: 0.9;">
                        Format: JPG, PNG (Max 2MB)
                    </small>
                </div>

                <!-- Hidden file input -->
                <input type="file" id="fotoProfilInput" class="upload-input-hidden" accept="image/*">

            </div>

        </div>

        <!-- RIGHT CONTENT -->
        <div class="col-md-8">

            <!-- INFORMASI DASAR -->
            <div class="section-card mb-4">
                <div class="section-title">Informasi Dasar</div>

                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('PATCH')

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text"
                                   name="name"
                                   value="{{ old('name', auth()->user()->name) }}"
                                   class="form-control"
                                   required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email Utama</label>
                            <input type="email"
                                   name="email"
                                   value="{{ old('email', auth()->user()->email) }}"
                                   class="form-control"
                                   required>
                        </div>

                    </div>

                    <button class="btn btn-primary btn-sm">
                        Simpan Perubahan
                    </button>
                </form>

            </div>

            <!-- UBAH PASSWORD -->
            <div class="section-card">
                <div class="section-title">Ubah Kata Sandi</div>

                <form method="POST" action="{{ route('password.update') }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Kata Sandi Saat Ini</label>
                        <input type="password"
                               name="current_password"
                               class="form-control"
                               required>
                    </div>

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Kata Sandi Baru</label>
                            <input type="password"
                                   name="password"
                                   class="form-control"
                                   required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Konfirmasi Kata Sandi</label>
                            <input type="password"
                                   name="password_confirmation"
                                   class="form-control"
                                   required>
                        </div>

                    </div>

                    <button class="btn btn-dark btn-sm">
                        Perbarui Kata Sandi
                    </button>

                </form>
            </div>

        </div>

    </div>

</div>

<script>
    // Handle file input change untuk upload foto profil
    document.getElementById('fotoProfilInput').addEventListener('change', function(e) {
        if (e.target.files && e.target.files[0]) {
            const file = e.target.files[0];
            
            // Validasi ukuran file
            if (file.size > 2048000) {
                alert('Ukuran file terlalu besar (max 2MB)');
                return;
            }
            
            // Validasi tipe file
            const allowed = ['image/jpeg', 'image/png', 'image/jpg'];
            if (!allowed.includes(file.type)) {
                alert('Format file harus JPG atau PNG');
                return;
            }

            // Create FormData
            const formData = new FormData();
            formData.append('foto_profil', file);

            // Show loading
            const btn = document.querySelector('.btn-upload-photo');
            const originalHtml = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Uploading...';
            btn.disabled = true;

            // Upload via AJAX
            fetch('{{ route("profile.uploadPhoto") }}', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                }
            })
            .then(response => {
                console.log('Response status:', response.status);
                console.log('Response headers:', response.headers);
                
                if (response.status === 200 || response.status === 302) {
                    // Sukses - reload halaman
                    setTimeout(() => {
                        location.reload();
                    }, 800);
                    return;
                }
                
                if (!response.ok) {
                    return response.json().then(data => {
                        const errorMsg = data.message || 'Upload gagal';
                        throw new Error(errorMsg);
                    }).catch(() => {
                        throw new Error('Upload gagal. Status: ' + response.status);
                    });
                }
                return response.json();
            })
            .then(data => {
                if (data && data.message) {
                    console.log('Success:', data.message);
                    setTimeout(() => {
                        location.reload();
                    }, 800);
                }
            })
            .catch(error => {
                console.error('Upload error:', error);
                alert('Error: ' + error.message);
                btn.innerHTML = originalHtml;
                btn.disabled = false;
            });
        }
    });
</script>

@endsection
