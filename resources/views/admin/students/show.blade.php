@extends('layouts.admin')

@section('title', 'Detail Siswa')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Detail Siswa</h1>
    <div>
        <a href="{{ route('admin.students.edit', $student) }}" class="btn btn-warning">
            <i class="fas fa-edit me-2"></i>Edit
        </a>
        <a href="{{ route('admin.students.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Kembali
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Foto & Barcode</h5>
            </div>
            <div class="card-body text-center">
                @if($student->photo)
                    <img src="{{ asset('storage/' . $student->photo) }}" 
                         alt="{{ $student->name }}" 
                         class="img-fluid rounded mb-3" 
                         style="max-width: 200px;">
                @else
                    <div class="bg-light d-flex align-items-center justify-content-center rounded mb-3" 
                         style="width: 200px; height: 200px; margin: 0 auto;">
                        <i class="fas fa-user fa-5x text-muted"></i>
                    </div>
                @endif
                
                <div class="mb-3">
                    <div class="p-3 bg-light rounded">
                        <h6>Barcode</h6>
                        <div class="font-monospace">{{ $student->barcode }}</div>
                    </div>
                </div>
                
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.students.print-barcode', $student) }}" 
                       class="btn btn-success" target="_blank">
                        <i class="fas fa-print me-2"></i>Cetak Kartu Barcode
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Informasi Siswa</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <th width="40%">NISN</th>
                                <td>{{ $student->nisn }}</td>
                            </tr>
                            <tr>
                                <th>NIS</th>
                                <td>{{ $student->student_id }}</td>
                            </tr>
                            <tr>
                                <th>Nama Lengkap</th>
                                <td>{{ $student->name }}</td>
                            </tr>
                            <tr>
                                <th>Jenis Kelamin</th>
                                <td>
                                    <span class="badge {{ $student->gender == 'L' ? 'bg-primary' : 'bg-pink' }}">
                                        {{ $student->gender == 'L' ? 'Laki-laki' : 'Perempuan' }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th>Tanggal Lahir</th>
                                <td>{{ $student->birth_date->format('d F Y') }}</td>
                            </tr>
                            <tr>
                                <th>Kelas</th>
                                <td>
                                    <span class="badge bg-info">{{ $student->class->name }}</span>
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <th width="40%">Nomor Telepon</th>
                                <td>{{ $student->phone ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Alamat</th>
                                <td>{{ $student->address ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Nama Orang Tua</th>
                                <td>{{ $student->parent_name ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Telepon Orang Tua</th>
                                <td>{{ $student->parent_phone ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td>
                                    <span class="badge {{ $student->is_active ? 'bg-success' : 'bg-danger' }}">
                                        {{ $student->is_active ? 'Aktif' : 'Non-aktif' }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th>Terdaftar</th>
                                <td>{{ $student->created_at->format('d F Y H:i') }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Absence History -->
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="card-title mb-0">Riwayat Absensi (10 Terakhir)</h5>
            </div>
            <div class="card-body">
                @if($student->absences->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Jam Masuk</th>
                                    <th>Status</th>
                                    <th>Catatan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($student->absences->sortByDesc('date')->take(10) as $absence)
                                <tr>
                                    <td>{{ $absence->date->format('d/m/Y') }}</td>
                                    <td>{{ $absence->formatted_check_in_time }}</td>
                                    <td>
                                        <span class="badge {{ $absence->status == 'Hadir' ? 'bg-success' : 'bg-warning' }}">
                                            {{ $absence->status }}
                                        </span>
                                    </td>
                                    <td>{{ $absence->notes ?? '-' }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center text-muted py-4">
                        <i class="fas fa-calendar-times fa-3x mb-3"></i>
                        <p>Belum ada riwayat absensi</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.bg-pink {
    background-color: #e91e63 !important;
}
</style>
@endpush
