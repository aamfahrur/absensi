@extends('layouts.admin')

@section('title', 'Manajemen Kelas')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Manajemen Kelas</h1>
    <a href="{{ route('admin.classes.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>Tambah Kelas
    </a>
</div>

{{-- Statistics Cards --}}
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="card-title">{{ $totalClasses }}</h4>
                        <p class="card-text">Total Kelas</p>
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
                        <h4 class="card-title">{{ $totalTeachers }}</h4>
                        <p class="card-text">Wali Kelas</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-chalkboard-teacher fa-2x"></i>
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
                        <h4 class="card-title">{{ number_format($avgStudentsPerClass, 1) }}</h4>
                        <p class="card-text">Rata-rata Siswa/Kelas</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-chart-line fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Filters --}}
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.classes.index') }}">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Cari Kelas</label>
                    <input type="text" name="search" class="form-control" 
                           value="{{ request('search') }}" 
                           placeholder="Nama kelas...">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Tingkat</label>
                    <select name="grade" class="form-select">
                        <option value="">Semua Tingkat</option>
                        <option value="10" {{ request('grade') == '10' ? 'selected' : '' }}>Kelas 10</option>
                        <option value="11" {{ request('grade') == '11' ? 'selected' : '' }}>Kelas 11</option>
                        <option value="12" {{ request('grade') == '12' ? 'selected' : '' }}>Kelas 12</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Wali Kelas</label>
                    <select name="teacher_id" class="form-select">
                        <option value="">Semua</option>
                        @foreach($teachers as $teacher)
                            <option value="{{ $teacher->id }}" {{ request('teacher_id') == $teacher->id ? 'selected' : '' }}>
                                {{ $teacher->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">&nbsp;</label>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-outline-primary">
                            <i class="fas fa-search me-1"></i>Filter
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Classes Table --}}
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">Daftar Kelas</h5>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.classes.export') }}" class="btn btn-outline-success btn-sm">
                <i class="fas fa-file-excel me-1"></i>Export Excel
            </a>
            <button class="btn btn-outline-danger btn-sm" onclick="printTable()">
                <i class="fas fa-print me-1"></i>Print
            </button>
        </div>
    </div>
    <div class="card-body">
        @if($classes->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover" id="classesTable">
                    <thead class="table-light">
                        <tr>
                            <th width="5%">No</th>
                            <th width="15%">Nama Kelas</th>
                            <th width="10%">Tingkat</th>
                            <th width="20%">Wali Kelas</th>
                            <th width="10%">Jumlah Siswa</th>
                            <th width="15%">Tahun Ajaran</th>
                            <th width="10%">Status</th>
                            <th width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($classes as $index => $class)
                        <tr>
                            <td>{{ $classes->firstItem() + $index }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="bg-light rounded-circle p-2 me-2">
                                        <i class="fas fa-school text-primary"></i>
                                    </div>
                                    <div>
                                        <strong>{{ $class->name }}</strong>
                                        @if($class->description)
                                            <br><small class="text-muted">{{ Str::limit($class->description, 30) }}</small>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-secondary">
                                    Kelas {{ $class->grade }}
                                </span>
                            </td>
                            <td>
                                @if($class->teacher)
                                    <div class="d-flex align-items-center">
                                        <div class="bg-primary rounded-circle p-1 me-2" style="width: 30px; height: 30px;">
                                            <i class="fas fa-user text-white small"></i>
                                        </div>
                                        <div>
                                            <strong>{{ $class->teacher->name }}</strong>
                                            <br><small class="text-muted">{{ $class->teacher->email }}</small>
                                        </div>
                                    </div>
                                @else
                                    <span class="text-muted">Belum ada wali kelas</span>
                                @endif
                            </td>
                            <td>
                                <div class="text-center">
                                    <span class="badge bg-info fs-6">
                                        {{ $class->students_count }}
                                    </span>
                                    <br><small class="text-muted">siswa</small>
                                </div>
                            </td>
                            <td>{{ $class->academic_year }}</td>
                            <td>
                                @if($class->is_active)
                                    <span class="badge bg-success">Aktif</span>
                                @else
                                    <span class="badge bg-secondary">Tidak Aktif</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="{{ route('admin.classes.show', $class) }}" 
                                       class="btn btn-outline-info" title="Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.classes.edit', $class) }}" 
                                       class="btn btn-outline-warning" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button type="button" class="btn btn-outline-danger" 
                                            onclick="deleteClass({{ $class->id }})" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            {{-- Pagination --}}
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div>
                    Menampilkan {{ $classes->firstItem() }} sampai {{ $classes->lastItem() }} 
                    dari {{ $classes->total() }} hasil
                </div>
                {{ $classes->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-school fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">Belum ada data kelas</h5>
                <p class="text-muted">Klik tombol "Tambah Kelas" untuk menambah kelas baru.</p>
                <a href="{{ route('admin.classes.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Tambah Kelas Pertama
                </a>
            </div>
        @endif
    </div>
</div>

{{-- Delete Modal --}}
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus kelas ini?</p>
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Peringatan:</strong> Data kelas yang dihapus tidak dapat dikembalikan. 
                    Siswa dalam kelas ini akan kehilangan referensi kelas.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <form id="deleteForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function deleteClass(classId) {
    const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
    const form = document.getElementById('deleteForm');
    form.action = `/admin/classes/${classId}`;
    modal.show();
}

function printTable() {
    const printWindow = window.open('', '_blank');
    const table = document.getElementById('classesTable').outerHTML;
    
    printWindow.document.write(`
        <html>
        <head>
            <title>Daftar Kelas</title>
            <style>
                body { font-family: Arial, sans-serif; }
                table { width: 100%; border-collapse: collapse; }
                th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                th { background-color: #f2f2f2; }
                .btn-group { display: none; }
            </style>
        </head>
        <body>
            <h2>Daftar Kelas - {{ date('d/m/Y H:i') }}</h2>
            ${table}
        </body>
        </html>
    `);
    
    printWindow.document.close();
    printWindow.focus();
    printWindow.print();
    printWindow.close();
}

// Auto-submit form on select change
document.querySelectorAll('select[name="grade"], select[name="teacher_id"]').forEach(select => {
    select.addEventListener('change', function() {
        this.form.submit();
    });
});
</script>
@endsection
