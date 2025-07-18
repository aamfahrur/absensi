@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0">Dashboard Admin</h1>
            <div class="text-muted">
                <i class="fas fa-calendar-alt me-2"></i>
                {{ date('l, d F Y') }}
            </div>
        </div>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-lg-3 col-md-6 mb-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="rounded-circle bg-primary bg-opacity-10 p-3">
                            <i class="fas fa-user-graduate text-primary fa-2x"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <div class="text-muted small">Total Siswa</div>
                        <div class="h4 mb-0">{{ number_format($totalStudents) }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-3 col-md-6 mb-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="rounded-circle bg-success bg-opacity-10 p-3">
                            <i class="fas fa-chalkboard-teacher text-success fa-2x"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <div class="text-muted small">Total Guru</div>
                        <div class="h4 mb-0">{{ number_format($totalTeachers) }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-3 col-md-6 mb-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="rounded-circle bg-info bg-opacity-10 p-3">
                            <i class="fas fa-school text-info fa-2x"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <div class="text-muted small">Total Kelas</div>
                        <div class="h4 mb-0">{{ number_format($totalClasses) }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-3 col-md-6 mb-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="rounded-circle bg-warning bg-opacity-10 p-3">
                            <i class="fas fa-percentage text-warning fa-2x"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <div class="text-muted small">Kehadiran Hari Ini</div>
                        <div class="h4 mb-0">{{ $attendancePercentage }}%</div>
                        <div class="small text-muted">{{ $todayAttendance }}/{{ $totalStudents }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Today's Attendance Summary -->
<div class="row mb-4">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <h5 class="card-title mb-0">Grafik Kehadiran Mingguan</h5>
            </div>
            <div class="card-body">
                <canvas id="attendanceChart" height="80"></canvas>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <h5 class="card-title mb-0">Ringkasan Hari Ini</h5>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="text-muted">Hadir</span>
                    <span class="badge bg-success">{{ $todayPresent }}</span>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="text-muted">Terlambat</span>
                    <span class="badge bg-warning">{{ $todayLate }}</span>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="text-muted">Belum Absen</span>
                    <span class="badge bg-secondary">{{ $totalStudents - $todayAttendance }}</span>
                </div>
                <hr>
                <div class="d-flex justify-content-between align-items-center">
                    <strong>Total Absen</strong>
                    <strong class="text-primary">{{ $todayAttendance }}</strong>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Class Attendance Summary -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <h5 class="card-title mb-0">Kehadiran Per Kelas Hari Ini</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Kelas</th>
                                <th>Total Siswa</th>
                                <th>Hadir</th>
                                <th>Tidak Hadir</th>
                                <th>Persentase</th>
                                <th>Progress</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($classAttendance as $class)
                            <tr>
                                <td>
                                    <strong>{{ $class['class_name'] }}</strong>
                                </td>
                                <td>{{ $class['total_students'] }}</td>
                                <td>
                                    <span class="badge bg-success">{{ $class['present_students'] }}</span>
                                </td>
                                <td>
                                    <span class="badge bg-danger">{{ $class['absent_students'] }}</span>
                                </td>
                                <td>{{ $class['percentage'] }}%</td>
                                <td>
                                    <div class="progress" style="height: 20px;">
                                        <div class="progress-bar" 
                                             role="progressbar" 
                                             style="width: {{ $class['percentage'] }}%"
                                             aria-valuenow="{{ $class['percentage'] }}" 
                                             aria-valuemin="0" 
                                             aria-valuemax="100">
                                            {{ $class['percentage'] }}%
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Absences -->
<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <h5 class="card-title mb-0">Absensi Terbaru</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Waktu</th>
                                <th>Siswa</th>
                                <th>Kelas</th>
                                <th>Status</th>
                                <th>Jam Masuk</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentAbsences as $absence)
                            <tr>
                                <td>
                                    <small class="text-muted">
                                        {{ $absence->created_at->diffForHumans() }}
                                    </small>
                                </td>
                                <td>
                                    <div>
                                        <strong>{{ $absence->student->name }}</strong>
                                        <br>
                                        <small class="text-muted">{{ $absence->student->student_id }}</small>
                                    </div>
                                </td>
                                <td>{{ $absence->student->class->name }}</td>
                                <td>
                                    <span class="badge {{ $absence->status == 'Hadir' ? 'bg-success' : 'bg-warning' }}">
                                        {{ $absence->status }}
                                    </span>
                                </td>
                                <td>{{ $absence->formatted_check_in_time }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">Belum ada absensi hari ini</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Attendance Chart
    const ctx = document.getElementById('attendanceChart').getContext('2d');
    const attendanceChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json(array_column($weeklyData, 'date')),
            datasets: [{
                label: 'Kehadiran',
                data: @json(array_column($weeklyData, 'count')),
                borderColor: 'rgb(75, 192, 192)',
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                tension: 0.1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true
                }
            },
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });
</script>
@endpush
