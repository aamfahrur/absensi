@extends('layouts.admin')

@section('title', 'Siswa - Dashboard Guru')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0">Daftar Siswa</h1>
        <p class="text-muted">Kelola siswa dalam kelas yang Anda ampu</p>
    </div>
    <a href="{{ route('teacher.dashboard') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-2"></i>Kembali ke Dashboard
    </a>
</div>

{{-- Statistics Cards --}}
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="card-title">{{ $students->total() }}</h4>
                        <p class="card-text">Total Siswa</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-user-graduate fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="card-title">{{ $students->where('is_active', true)->count() }}</h4>
                        <p class="card-text">Siswa Aktif</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-check-circle fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="card-title">{{ $myClasses->count() }}</h4>
                        <p class="card-text">Kelas Diampu</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-school fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        @php
                            $todayPresent = $students->filter(function($student) {
                                return $student->absences()->whereDate('created_at', today())->where('status', 'Hadir')->exists();
                            })->count();
                        @endphp
                        <h4 class="card-title">{{ $todayPresent }}</h4>
                        <p class="card-text">Hadir Hari Ini</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-calendar-check fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Filters --}}
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('teacher.students') }}">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Cari Siswa</label>
                    <input type="text" name="search" class="form-control" 
                           value="{{ request('search') }}" 
                           placeholder="Nama, NISN, atau NIS...">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Pilih Kelas</label>
                    <select name="class_id" class="form-select">
                        <option value="">Semua Kelas</option>
                        @foreach($myClasses as $class)
                            <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>
                                {{ $class->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">&nbsp;</label>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search me-1"></i>Cari
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Students Table --}}
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">Daftar Siswa</h5>
        <div class="d-flex gap-2">
            <a href="{{ route('teacher.absences') }}" class="btn btn-outline-info btn-sm">
                <i class="fas fa-clipboard-list me-1"></i>Lihat Absensi
            </a>
        </div>
    </div>
    <div class="card-body">
        @if($students->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th width="5%">No</th>
                            <th width="15%">Foto</th>
                            <th width="20%">Nama Siswa</th>
                            <th width="12%">NISN</th>
                            <th width="12%">NIS</th>
                            <th width="15%">Kelas</th>
                            <th width="10%">Status</th>
                            <th width="11%">Absensi Hari Ini</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($students as $index => $student)
                        <tr>
                            <td>{{ $students->firstItem() + $index }}</td>
                            <td>
                                @if($student->photo)
                                    <img src="{{ asset('storage/' . $student->photo) }}" 
                                         alt="{{ $student->name }}" 
                                         class="rounded-circle" 
                                         style="width: 50px; height: 50px; object-fit: cover;">
                                @else
                                    <div class="bg-secondary rounded-circle d-flex align-items-center justify-content-center" 
                                         style="width: 50px; height: 50px;">
                                        <i class="fas fa-user text-white"></i>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <div>
                                    <strong>{{ $student->name }}</strong>
                                    <br><small class="text-muted">{{ $student->gender == 'L' ? 'Laki-laki' : 'Perempuan' }}</small>
                                </div>
                            </td>
                            <td>
                                <span class="font-monospace">{{ $student->nisn }}</span>
                            </td>
                            <td>
                                <span class="font-monospace">{{ $student->student_id }}</span>
                            </td>
                            <td>
                                <span class="badge bg-primary">{{ $student->class->name }}</span>
                            </td>
                            <td>
                                @if($student->is_active)
                                    <span class="badge bg-success">Aktif</span>
                                @else
                                    <span class="badge bg-secondary">Tidak Aktif</span>
                                @endif
                            </td>
                            <td>
                                @php
                                    $todayAbsence = $student->absences()->whereDate('created_at', today())->first();
                                @endphp
                                @if($todayAbsence)
                                    @if($todayAbsence->status == 'Hadir')
                                        <span class="badge bg-success">
                                            <i class="fas fa-check me-1"></i>Hadir
                                        </span>
                                        <br><small class="text-muted">{{ $todayAbsence->created_at->format('H:i') }}</small>
                                    @elseif($todayAbsence->status == 'Terlambat')
                                        <span class="badge bg-warning">
                                            <i class="fas fa-clock me-1"></i>Terlambat
                                        </span>
                                        <br><small class="text-muted">{{ $todayAbsence->created_at->format('H:i') }}</small>
                                    @else
                                        <span class="badge bg-danger">
                                            <i class="fas fa-times me-1"></i>Alpha
                                        </span>
                                    @endif
                                @else
                                    <span class="badge bg-secondary">
                                        <i class="fas fa-minus me-1"></i>Belum Absen
                                    </span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            {{-- Pagination --}}
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div>
                    Menampilkan {{ $students->firstItem() }} sampai {{ $students->lastItem() }} 
                    dari {{ $students->total() }} siswa
                </div>
                {{ $students->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-user-graduate fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">Tidak ada siswa ditemukan</h5>
                <p class="text-muted">
                    @if(request('search') || request('class_id'))
                        Coba ubah filter pencarian atau pilih kelas lain.
                    @else
                        Anda belum memiliki siswa dalam kelas yang diampu.
                    @endif
                </p>
            </div>
        @endif
    </div>
</div>

{{-- Quick Stats by Class --}}
@if($myClasses->count() > 0)
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Statistik per Kelas</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    @foreach($myClasses as $class)
                        <div class="col-md-6 col-lg-4 mb-3">
                            <div class="card border-start border-primary border-3">
                                <div class="card-body">
                                    <h6 class="card-title">{{ $class->name }}</h6>
                                    <div class="row text-center">
                                        <div class="col-6">
                                            <div class="border-end">
                                                <div class="h5 text-primary mb-0">{{ $class->students->count() }}</div>
                                                <small class="text-muted">Total Siswa</small>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            @php
                                                $presentToday = $class->students->filter(function($student) {
                                                    return $student->absences()->whereDate('created_at', today())->whereIn('status', ['Hadir', 'Terlambat'])->exists();
                                                })->count();
                                            @endphp
                                            <div class="h5 text-success mb-0">{{ $presentToday }}</div>
                                            <small class="text-muted">Hadir Hari Ini</small>
                                        </div>
                                    </div>
                                    <div class="mt-2">
                                        <a href="{{ route('teacher.students', ['class_id' => $class->id]) }}" class="btn btn-outline-primary btn-sm">
                                            <i class="fas fa-users me-1"></i>Lihat Siswa
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endif
@endsection

@section('scripts')
<script>
// Auto-submit form on select change
document.querySelector('select[name="class_id"]').addEventListener('change', function() {
    this.form.submit();
});
</script>
@endsection
