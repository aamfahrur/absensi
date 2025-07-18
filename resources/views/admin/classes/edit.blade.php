@extends('layouts.admin')

@section('title', 'Edit Kelas')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Edit Kelas: {{ $class->name }}</h1>
    <div>
        <a href="{{ route('admin.classes.show', $class) }}" class="btn btn-info">
            <i class="fas fa-eye me-2"></i>Detail
        </a>
        <a href="{{ route('admin.classes.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Kembali
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Edit Data Kelas</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.classes.update', $class) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label class="form-label">Nama Kelas <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                                       value="{{ old('name', $class->name) }}" required 
                                       placeholder="Contoh: X RPL 1, XI TKJ 2, XII MM 1">
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Tingkat <span class="text-danger">*</span></label>
                                <select name="grade" class="form-select @error('grade') is-invalid @enderror" required>
                                    <option value="">Pilih Tingkat</option>
                                    <option value="10" {{ old('grade', $class->grade) == '10' ? 'selected' : '' }}>Kelas 10</option>
                                    <option value="11" {{ old('grade', $class->grade) == '11' ? 'selected' : '' }}>Kelas 11</option>
                                    <option value="12" {{ old('grade', $class->grade) == '12' ? 'selected' : '' }}>Kelas 12</option>
                                </select>
                                @error('grade')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Wali Kelas</label>
                        <select name="teacher_id" class="form-select @error('teacher_id') is-invalid @enderror">
                            <option value="">Pilih Wali Kelas (Opsional)</option>
                            @foreach($teachers as $teacher)
                                <option value="{{ $teacher->id }}" {{ old('teacher_id', $class->teacher_id) == $teacher->id ? 'selected' : '' }}>
                                    {{ $teacher->name }} - {{ $teacher->email }}
                                </option>
                            @endforeach
                        </select>
                        @error('teacher_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        @if($class->teacher)
                            <div class="form-text text-info">
                                <i class="fas fa-info-circle me-1"></i>
                                Wali kelas saat ini: <strong>{{ $class->teacher->name }}</strong>
                            </div>
                        @endif
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="description" class="form-control @error('description') is-invalid @enderror" 
                                  rows="3" placeholder="Deskripsi singkat tentang kelas ini...">{{ old('description', $class->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Tahun Ajaran <span class="text-danger">*</span></label>
                                <select name="academic_year" class="form-select @error('academic_year') is-invalid @enderror" required>
                                    <option value="">Pilih Tahun Ajaran</option>
                                    @php
                                        $currentYear = date('Y');
                                        $nextYear = $currentYear + 1;
                                        $prevYear = $currentYear - 1;
                                    @endphp
                                    <option value="{{ $prevYear }}/{{ $currentYear }}" {{ old('academic_year', $class->academic_year) == $prevYear.'/'.$currentYear ? 'selected' : '' }}>
                                        {{ $prevYear }}/{{ $currentYear }}
                                    </option>
                                    <option value="{{ $currentYear }}/{{ $nextYear }}" {{ old('academic_year', $class->academic_year) == $currentYear.'/'.$nextYear ? 'selected' : '' }}>
                                        {{ $currentYear }}/{{ $nextYear }}
                                    </option>
                                </select>
                                @error('academic_year')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Kapasitas Maksimal</label>
                                <input type="number" name="max_capacity" class="form-control @error('max_capacity') is-invalid @enderror" 
                                       value="{{ old('max_capacity', $class->max_capacity) }}" min="1" max="50" 
                                       placeholder="Maksimal siswa per kelas">
                                @error('max_capacity')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Kosongkan jika tidak ada batasan</div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" 
                                   {{ old('is_active', $class->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label">
                                Status Aktif
                            </label>
                        </div>
                        <div class="form-text">Kelas aktif akan muncul dalam pilihan saat menambah siswa</div>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="{{ route('admin.classes.show', $class) }}" class="btn btn-outline-secondary">
                            <i class="fas fa-times me-2"></i>Batal
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Update
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Informasi Saat Ini</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless table-sm">
                    <tr>
                        <td><strong>Nama Kelas:</strong></td>
                        <td>{{ $class->name }}</td>
                    </tr>
                    <tr>
                        <td><strong>Tingkat:</strong></td>
                        <td>
                            <span class="badge bg-secondary">Kelas {{ $class->grade }}</span>
                        </td>
                    </tr>
                    <tr>
                        <td><strong>Jumlah Siswa:</strong></td>
                        <td>
                            <span class="badge bg-info">{{ $class->students->count() }} siswa</span>
                        </td>
                    </tr>
                    <tr>
                        <td><strong>Status:</strong></td>
                        <td>
                            @if($class->is_active)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-secondary">Tidak Aktif</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td><strong>Dibuat:</strong></td>
                        <td>{{ $class->created_at->format('d/m/Y') }}</td>
                    </tr>
                </table>
            </div>
        </div>
        
        @if($class->students->count() > 0)
            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="card-title mb-0">Peringatan</h5>
                </div>
                <div class="card-body">
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Perhatian!</strong>
                        <ul class="mb-0 mt-2">
                            <li>Kelas ini memiliki {{ $class->students->count() }} siswa aktif</li>
                            <li>Mengubah status menjadi "Tidak Aktif" akan mempengaruhi proses absensi</li>
                            <li>Siswa tidak akan bisa melakukan absensi jika kelas tidak aktif</li>
                        </ul>
                    </div>
                </div>
            </div>
        @endif
        
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="card-title mb-0">Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.classes.show', $class) }}" class="btn btn-outline-info btn-sm">
                        <i class="fas fa-eye me-2"></i>Lihat Detail
                    </a>
                    <a href="{{ route('admin.students.create', ['class_id' => $class->id]) }}" class="btn btn-outline-primary btn-sm">
                        <i class="fas fa-user-plus me-2"></i>Tambah Siswa
                    </a>
                    @if($class->students->count() > 0)
                        <button type="button" class="btn btn-outline-success btn-sm" onclick="exportStudents()">
                            <i class="fas fa-file-excel me-2"></i>Export Siswa
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
// Auto-generate class name based on grade selection
document.querySelector('select[name="grade"]').addEventListener('change', function() {
    const nameInput = document.querySelector('input[name="name"]');
    const currentName = nameInput.value;
    const grade = this.value;
    
    // Only suggest if current name starts with Roman numerals
    if (grade && (currentName.startsWith('X ') || currentName.startsWith('XI ') || currentName.startsWith('XII '))) {
        const suggestions = {
            '10': 'X ',
            '11': 'XI ',
            '12': 'XII '
        };
        
        // Replace the Roman numeral part
        const parts = currentName.split(' ');
        if (parts.length > 1) {
            parts[0] = suggestions[grade].trim();
            nameInput.value = parts.join(' ');
        }
    }
});

// Export students function
function exportStudents() {
    window.location.href = `/admin/classes/{{ $class->id }}/export-students`;
}

// Confirm before changing status if class has students
document.querySelector('form').addEventListener('submit', function(e) {
    const isActive = document.querySelector('input[name="is_active"]').checked;
    const hasStudents = {{ $class->students->count() }};
    
    if (!isActive && hasStudents > 0) {
        if (!confirm('Kelas ini memiliki ' + hasStudents + ' siswa. Menonaktifkan kelas akan mempengaruhi proses absensi. Lanjutkan?')) {
            e.preventDefault();
            return false;
        }
    }
});
</script>
@endsection
