@extends('layouts.app')

@section('title', 'Edit User')

@section('content')

<style>
    .form-header-blue {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        color: white;
        padding: 28px 32px;
        border-radius: 12px;
        margin-bottom: 28px;
        box-shadow: 0 8px 24px rgba(59, 130, 246, 0.2);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .form-header-blue h2 {
        font-size: 24px;
        font-weight: 700;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }

    .form-label {
        color: #374151;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .btn-submit-blue {
        background: linear-gradient(135deg, #3b82f6, #2563eb);
        border: none;
        color: white;
        padding: 10px 24px;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
    }

    .btn-submit-blue:hover {
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(59, 130, 246, 0.4);
        color: white;
    }

    .btn-back {
        background: white;
        border: 1px solid #d1d5db;
        color: #6b7280;
        padding: 10px 20px;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-back:hover {
        background: #f3f4f6;
        border-color: #9ca3af;
        transform: translateX(-2px);
    }

    .avatar-preview {
        width: 120px;
        height: 120px;
        border-radius: 8px;
        object-fit: cover;
        border: 2px solid #d1d5db;
    }

    .preview-container {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 12px;
    }

    .btn-delete-foto {
        background: #ef4444;
        border: none;
        color: white;
        padding: 6px 12px;
        border-radius: 6px;
        font-weight: 600;
        font-size: 12px;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .btn-delete-foto:hover {
        background: #dc2626;
    }
</style>

<div class="container-fluid">
    <!-- HEADER -->
    <div class="form-header-blue">
        <div>
            <h2>
                <i class="fas fa-edit"></i>
                Edit User
            </h2>
        </div>
        <a href="{{ route('users.index') }}" class="btn-back">
            <i class="fas fa-arrow-left" style="margin-right: 6px;"></i>Kembali
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0" role="alert">
            <i class="fas fa-exclamation-circle" style="margin-right: 8px;"></i>
            <strong>Error!</strong>
            <ul class="mb-0" style="margin-top: 8px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-lg border-0" style="border-radius: 12px;">
        <div class="card-body p-4">

            <form method="POST" action="{{ route('users.update', $user->id) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row">
                    <!-- Foto Profil Column -->
                    <div class="col-md-4 mb-4 d-flex flex-column align-items-center" style="border-right: 1px solid #e5e7eb;">
                        <div class="preview-container">
                            <label class="form-label d-block" style="margin-bottom: 0;">
                                <i class="fas fa-portrait" style="color: #3b82f6; margin-right: 6px;"></i>
                                Foto Profil
                            </label>
                            <img id="avatarPreview" 
                                 src="{{ $user->foto_profil && file_exists(public_path('foto_profil/' . $user->foto_profil)) ? asset('foto_profil/' . $user->foto_profil) : $user->getAvatarDefault() }}"
                                 class="avatar-preview">
                            <input type="file"
                                   name="foto_profil"
                                   id="foto_profil"
                                   class="form-control"
                                   accept="image/*"
                                   style="border-radius: 8px; border: 1px solid #d1d5db;">
                            <small class="text-muted text-center">Format: JPG, PNG<br>(Max 2MB)</small>
                            @if($user->foto_profil && file_exists(public_path('foto_profil/' . $user->foto_profil)))
                                <div class="d-flex gap-2 mt-2">
                                    <button type="button" class="btn-delete-foto" onclick="confirmDeleteFoto()">
                                        <i class="fas fa-trash" style="margin-right: 4px;"></i>Hapus Foto
                                    </button>
                                </div>
                                <input type="hidden" name="delete_foto" value="0" id="delete_foto_input">
                            @endif
                        </div>
                    </div>

                    <!-- Form Fields Column -->
                    <div class="col-md-8 mb-4">
                        <div class="row">
                            <div class="col-md-12 mb-4">
                                <label class="form-label">
                                    <i class="fas fa-user" style="color: #3b82f6; margin-right: 6px;"></i>
                                    Nama <span style="color: #ef4444;">*</span>
                                </label>
                                <input type="text"
                                       name="name"
                                       value="{{ old('name', $user->name) }}"
                                       class="form-control @error('name') is-invalid @enderror"
                                       style="border-radius: 8px; padding: 8px 12px; border: 1px solid #d1d5db;"
                                       required>
                                @error('name')
                                    <div class="invalid-feedback d-block" style="color: #ef4444;">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="col-md-12 mb-4">
                                <label class="form-label">
                                    <i class="fas fa-envelope" style="color: #3b82f6; margin-right: 6px;"></i>
                                    Email <span style="color: #ef4444;">*</span>
                                </label>
                                <input type="email"
                                       name="email"
                                       value="{{ old('email', $user->email) }}"
                                       class="form-control @error('email') is-invalid @enderror"
                                       style="border-radius: 8px; padding: 8px 12px; border: 1px solid #d1d5db;"
                                       required>
                                @error('email')
                                    <div class="invalid-feedback d-block" style="color: #ef4444;">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-4">
                                <label class="form-label">
                                    <i class="fas fa-lock" style="color: #3b82f6; margin-right: 6px;"></i>
                                    Password
                                    <small class="text-muted">(Kosongkan jika tidak diubah)</small>
                                </label>
                                <input type="password"
                                       name="password"
                                       class="form-control @error('password') is-invalid @enderror"
                                       style="border-radius: 8px; padding: 8px 12px; border: 1px solid #d1d5db;">
                                @error('password')
                                    <div class="invalid-feedback d-block" style="color: #ef4444;">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-4">
                                <label class="form-label">
                                    <i class="fas fa-shield-alt" style="color: #3b82f6; margin-right: 6px;"></i>
                                    Role <span style="color: #ef4444;">*</span>
                                </label>
                                <select name="role" 
                                        class="form-select @error('role') is-invalid @enderror"
                                        style="border-radius: 8px; border: 1px solid #d1d5db; padding: 8px 12px;"
                                        required>
                                    <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                                    <option value="staff" {{ old('role', $user->role) == 'staff' ? 'selected' : '' }}>Staff</option>
                                </select>
                                @error('role')
                                    <div class="invalid-feedback d-block" style="color: #ef4444;">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-submit-blue">
                        <i class="fas fa-save" style="margin-right: 6px;"></i>Update User
                    </button>
                    <a href="{{ route('users.index') }}"
                       class="btn btn-outline-secondary"
                       style="border-radius: 8px; padding: 10px 20px; font-weight: 600;">
                        <i class="fas fa-times" style="margin-right: 6px;"></i>Batal
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>

<script>
    // Preview foto sebelum upload
    document.getElementById('foto_profil').addEventListener('change', function(e) {
        if (e.target.files && e.target.files[0]) {
            const reader = new FileReader();
            reader.onload = function(event) {
                document.getElementById('avatarPreview').src = event.target.result;
            };
            reader.readAsDataURL(e.target.files[0]);
        }
    });

    function confirmDeleteFoto() {
        if (confirm('Apakah Anda yakin ingin menghapus foto profil?')) {
            document.getElementById('delete_foto_input').value = '1';
        }
    }
</script>

@endsection
