@extends('layouts.admin')

@section('title', 'Dashboard Guru')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0">Dashboard Guru</h1>
        <p class="text-muted">Selamat datang, {{ auth()->user()->name }}</p>
    </div>
    <div class="text-end">
        <small class="text-muted">{{ now()->isoFormat('dddd, D MMMM Y') }}</small>
    </div>
</div>

{{-- Quick Stats --}}
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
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
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="card-title">{{ $totalStudents }}</h4>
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
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="card-title">{{ $todayAttendance }}</h4>
                        <p class="card-text">Hadir Hari Ini</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-check-circle fa-2x"></i>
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
                        <h4 class="card-title">{{ $lateToday }}</h4>
                        <p class="card-text">Terlambat Hari Ini</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-clock fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    {{-- My Classes --}}
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Kelas yang Diampu</h5>
                <a href="{{ route('teacher.students') }}" class="btn btn-outline-primary btn-sm">
                    <i class="fas fa-users me-1"></i>Lihat Semua Siswa
                </a>
            </div>
            <div class="card-body">
                @if($myClasses->count() > 0)
                    <div class="row">
                        @foreach($myClasses as $class)
                            <div class="col-md-6 mb-3">
                                <div class="card border-start border-primary border-3">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <h6 class="card-title">{{ $class->name }}</h6>
                                                <p class="text-muted small mb-2">Kelas {{ $class->grade }} - {{ $class->academic_year }}</p>
                                                <div class="d-flex gap-3">
                                                    <span class="badge bg-info">{{ $class->students->count() }} siswa</span>
                                                    <span class="badge bg-success">{{ $class->students->where('is_active', true)->count() }} aktif</span>
                                                </div>
                                            </div>
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                                    <i class="fas fa-ellipsis-v"></i>
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li><a class="dropdown-item" href="{{ route('teacher.students', ['class_id' => $class->id]) }}">
                                                        <i class="fas fa-users me-2"></i>Lihat Siswa
                                                    </a></li>
                                                    <li><a class="dropdown-item" href="{{ route('teacher.absences', ['class_id' => $class->id]) }}">
                                                        <i class="fas fa-clipboard-list me-2"></i>Rekap Absensi
                                                    </a></li>
                                                </ul>
                                            </div>
                                        </div>
                                        
                                        {{-- Attendance Today --}}
                                        @php
                                            $classAttendanceToday = $class->students()
                                                ->whereHas('absences', function($query) {
                                                    $query->whereDate('created_at', today());
                                                })->count();
                                        @endphp
                                        <div class="mt-2">
                                            <small class="text-muted">Absensi hari ini:</small>
                                            <div class="progress" style="height: 8px;">
                                                <div class="progress-bar bg-success" style="width: {{ $class->students->count() > 0 ? ($classAttendanceToday / $class->students->count()) * 100 : 0 }}%"></div>
                                            </div>
                                            <small class="text-muted">{{ $classAttendanceToday }}/{{ $class->students->count() }} siswa</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-school fa-3x text-muted mb-3"></i>
                        <h6 class="text-muted">Belum Ada Kelas</h6>
                        <p class="text-muted">Anda belum ditugaskan sebagai wali kelas.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
    
    {{-- Recent Activities --}}
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Aktivitas Terbaru</h5>
            </div>
            <div class="card-body" style="max-height: 400px; overflow-y: auto;">
                @if($recentAbsences->count() > 0)
                    @foreach($recentAbsences as $absence)
                        <div class="d-flex align-items-center mb-3">
                            <div class="flex-shrink-0">
                                @if($absence->status == 'Hadir')
                                    <div class="bg-success rounded-circle p-2">
                                        <i class="fas fa-check text-white small"></i>
                                    </div>
                                @elseif($absence->status == 'Terlambat')
                                    <div class="bg-warning rounded-circle p-2">
                                        <i class="fas fa-clock text-white small"></i>
                                    </div>
                                @else
                                    <div class="bg-danger rounded-circle p-2">
                                        <i class="fas fa-times text-white small"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="mb-1">{{ $absence->student->name }}</h6>
                                <p class="text-muted small mb-0">
                                    {{ $absence->student->class->name }} - {{ $absence->status }}
                                </p>
                                <small class="text-muted">{{ $absence->created_at->diffForHumans() }}</small>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="text-center py-3">
                        <i class="fas fa-clipboard-list fa-2x text-muted mb-2"></i>
                        <p class="text-muted small">Belum ada aktivitas</p>
                    </div>
                @endif
            </div>
        </div>
        
        {{-- Quick Actions --}}
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="card-title mb-0">Aksi Cepat</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('teacher.students') }}" class="btn btn-outline-primary btn-sm">
                        <i class="fas fa-users me-2"></i>Lihat Semua Siswa
                    </a>
                    <a href="{{ route('teacher.absences') }}" class="btn btn-outline-info btn-sm">
                        <i class="fas fa-clipboard-list me-2"></i>Rekap Absensi
                    </a>
                    <a href="{{ route('scan.index') }}" class="btn btn-outline-success btn-sm" target="_blank">
                        <i class="fas fa-qrcode me-2"></i>Halaman Scan Barcode
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Attendance Chart --}}
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Grafik Absensi 7 Hari Terakhir</h5>
            </div>
            <div class="card-body">
                <canvas id="attendanceChart" style="height: 300px;"></canvas>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Attendance Chart
const ctx = document.getElementById('attendanceChart').getContext('2d');
const attendanceChart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: {!! json_encode($chartDates) !!},
        datasets: [{
            label: 'Hadir',
            data: {!! json_encode($chartAttendance) !!},
            borderColor: '#198754',
            backgroundColor: '#198754',
            tension: 0.4
        }, {
            label: 'Terlambat',
            data: {!! json_encode($chartLate) !!},
            borderColor: '#ffc107',
            backgroundColor: '#ffc107',
            tension: 0.4
        }, {
            label: 'Alpha',
            data: {!! json_encode($chartAbsent) !!},
            borderColor: '#dc3545',
            backgroundColor: '#dc3545',
            tension: 0.4
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'top',
            },
            title: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    stepSize: 1
                }
            }
        }
    }
});
</script>
@endsection
