<x-dashboard-layout title="Manajemen Pengguna" subtitle="Kelola akun Administrator, Guru, dan Siswa dalam satu tempat">
    <!-- Stat Mini -->
    <div class="stat-grid">
        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Total Akun</span>
                <div class="stat-icon indigo">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                </div>
            </div>
            <div class="stat-value">{{ $roleStats['total'] }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Administrator</span>
                <div class="stat-icon rose">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                </div>
            </div>
            <div class="stat-value">{{ $roleStats['admin'] }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Guru</span>
                <div class="stat-icon sky">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
                </div>
            </div>
            <div class="stat-value">{{ $roleStats['guru'] }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Siswa</span>
                <div class="stat-icon emerald">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
                </div>
            </div>
            <div class="stat-value">{{ $roleStats['siswa'] }}</div>
        </div>
    </div>

    <div class="panel">
        <div class="panel-header">
            <div>
                <h3 class="panel-title">Daftar Pengguna</h3>
                <p class="panel-subtitle">Cari berdasarkan nama/email, saring role, atau ekspor ke CSV</p>
            </div>
            <div style="display:flex;gap:8px;flex-wrap:wrap;">
                <a href="{{ route('admin.users.export', request()->query()) }}" class="btn btn-outline">
                    Ekspor CSV
                </a>
                <a href="{{ route('admin.users.create') }}" class="btn btn-gold">
                    + Tambah Pengguna
                </a>
            </div>
        </div>

        <div class="panel-body" style="padding-bottom:10px;">
            <form method="GET" action="{{ route('admin.users.index') }}" class="filter-bar">
                <input type="text" name="search" class="form-control" style="max-width:280px;" placeholder="Cari nama atau email..." value="{{ request('search') }}">

                <select name="role" class="form-select" style="max-width:180px;">
                    <option value="">Semua Role</option>
                    <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Administrator</option>
                    <option value="guru" {{ request('role') === 'guru' ? 'selected' : '' }}>Guru</option>
                    <option value="siswa" {{ request('role') === 'siswa' ? 'selected' : '' }}>Siswa</option>
                </select>

                <button type="submit" class="btn btn-primary">Terapkan Filter</button>

                @if(request()->filled('search') || request()->filled('role'))
                    <a href="{{ route('admin.users.index') }}" class="btn btn-outline">Reset</a>
                @endif
            </form>
        </div>

        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Bergabung</th>
                        <th style="text-align:center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        @php
                            $roleClass = match($user->role) {
                                'admin' => 'badge-rose',
                                'guru' => 'badge-indigo',
                                default => 'badge-emerald',
                            };
                        @endphp
                        <tr>
                            <td>{{ $users->firstItem() + $loop->index }}</td>
                            <td style="font-weight:600;">{{ $user->name }}</td>
                            <td style="color:var(--text-secondary);">{{ $user->email }}</td>
                            <td><span class="badge {{ $roleClass }}">{{ ucfirst($user->role) }}</span></td>
                            <td style="color:var(--text-muted);font-size:12.5px;">{{ $user->created_at?->format('d M Y') ?? '-' }}</td>
                            <td>
                                <div style="display:flex;justify-content:center;gap:6px;">
                                    <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-warning btn-sm">Edit</a>

                                    <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus pengguna ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="empty-state">
                                    <h3>Tidak Ada Pengguna Ditemukan</h3>
                                    <p>Coba ubah kata kunci pencarian atau tambahkan pengguna baru.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($users->hasPages())
            <div class="panel-body pagination-wrap" style="border-top:1px solid var(--border);">
                {{ $users->links() }}
            </div>
        @endif
    </div>
</x-dashboard-layout>
