@extends('layouts.app')

@section('title', 'Log Aktivitas')

@section('content')
<div class="card border-0 shadow-sm" style="border-radius: 16px;">
    <div class="card-header bg-white border-0 pt-4 pb-3">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="fw-bold mb-0"><i class="fas fa-clipboard-list me-2 text-secondary"></i>Log Aktivitas User</h5>
        </div>
    </div>
    <div class="card-body">
        <!-- Filter -->
        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <input type="text" class="form-control" placeholder="Cari aktivitas..." name="search" value="{{ request('search') }}">
            </div>
            <div class="col-md-2">
                <select class="form-select" name="module">
                    <option value="">Semua Modul</option>
                    @foreach($modules as $m)
                        <option value="{{ $m }}" {{ request('module') == $m ? 'selected' : '' }}>{{ $m }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select class="form-select" name="user_id">
                    <option value="">Semua User</option>
                    @foreach($users as $u)
                        <option value="{{ $u->id }}" {{ request('user_id') == $u->id ? 'selected' : '' }}>{{ $u->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">Filter</button>
            </div>
            <div class="col-md-3 text-end">
                <a href="{{ route('audit-log.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-redo"></i> Reset
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-3">Waktu</th>
                        <th>User</th>
                        <th>Aktivitas</th>
                        <th>Modul</th>
                        <th>Deskripsi</th>
                        <th>IP Address</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                        <tr>
                            <td class="ps-3">
                                <small class="text-muted">{{ $log->created_at->format('d/m/Y H:i:s') }}</small>
                            </td>
                            <td>
                                @if($log->user)
                                    <span class="badge bg-primary">{{ $log->user->name }}</span>
                                @else
                                    <span class="badge bg-secondary">System</span>
                                @endif
                            </td>
                            <td>
                                @php
                                    $badgeClass = match($log->activity) {
                                        'Login' => 'success',
                                        'Logout' => 'warning',
                                        'Create' => 'info',
                                        'Update' => 'primary',
                                        'Delete' => 'danger',
                                        default => 'secondary'
                                    };
                                @endphp
                                <span class="badge bg-{{ $badgeClass }}">{{ $log->activity }}</span>
                            </td>
                            <td><small>{{ $log->module ?? '-' }}</small></td>
                            <td><small>{{ $log->description }}</small></td>
                            <td><small class="text-muted">{{ $log->ip_address ?? '-' }}</small></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                <i class="fas fa-inbox fs-4 d-block mb-2"></i>
                                Belum ada aktivitas
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-center">
            {{ $logs->links() }}
        </div>
    </div>
</div>
@endsection