@extends('layouts.admin')

@section('title', 'Tambah Kelas')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Tambah Kelas Baru</h1>
    <a href="{{ route('admin.classes.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-2"></i>Kembali
    </a>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Form Tambah Kelas</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.classes.store') }}" method="POST">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label class="form-label">Nama Kelas <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                                       value="{{ old('name') }}" required 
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
                                    <option value="10" {{ old('grade') == '10' ? 'selected' : '' }}>Kelas 10</option>
                                    <option value="11" {{ old('grade') == '11' ? 'selected' : '' }}>Kelas 11</option>
                                    <option value="12" {{ old('grade') == '12' ? 'selected' : '' }}>Kelas 12</option>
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
                                <option value="{{ $teacher->id }}" {{ old('teacher_id') == $teacher->id ? 'selected' : '' }}>
                                    {{ $teacher->name }} - {{ $teacher->email }}
                                </option>
                            @endforeach
                        </select>
                        @error('teacher_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Wali kelas dapat ditambahkan atau diubah setelah kelas dibuat</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="description" class="form-control @error('description') is-invalid @enderror" 
                                  rows="3" placeholder="Deskripsi singkat tentang kelas ini...">{{ old('description') }}</textarea>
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
                                    <option value="{{ $prevYear }}/{{ $currentYear }}" {{ old('academic_year') == $prevYear.'/'.$currentYear ? 'selected' : '' }}>
                                        {{ $prevYear }}/{{ $currentYear }}
                                    </option>
                                    <option value="{{ $currentYear }}/{{ $nextYear }}" {{ old('academic_year') == $currentYear.'/'.$nextYear ? 'selected' : '' }} selected>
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
                                       value="{{ old('max_capacity', 36) }}" min="1" max="50" 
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
                                   {{ old('is_active', true) ? 'checked' : '' }}>
                            <label class="form-check-label">
                                Status Aktif
                            </label>
                        </div>
                        <div class="form-text">Kelas aktif akan muncul dalam pilihan saat menambah siswa</div>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="{{ route('admin.classes.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-times me-2"></i>Batal
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Panduan</h5>
            </div>
            <div class="card-body">
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Tips Penamaan Kelas:</strong>
                    <ul class="mb-0 mt-2">
                        <li>Gunakan format: [Tingkat] [Jurusan] [Nomor]</li>
                        <li>Contoh: X RPL 1, XI TKJ 2, XII MM 1</li>
                        <li>Singkatan jurusan yang umum:</li>
                        <ul>
                            <li>RPL = Rekayasa Perangkat Lunak</li>
                            <li>TKJ = Teknik Komputer Jaringan</li>
                            <li>MM = Multimedia</li>
                            <li>OTKP = Otomatisasi Tata Kelola Perkantoran</li>
                        </ul>
                    </ul>
                </div>
                
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Catatan:</strong>
                    <ul class="mb-0 mt-2">
                        <li>Nama kelas harus unik</li>
                        <li>Wali kelas dapat ditambahkan kemudian</li>
                        <li>Siswa dapat dipindahkan antar kelas</li>
                    </ul>
                </div>
            </div>
        </div>
        
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="card-title mb-0">Statistik Saat Ini</h5>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6">
                        <div class="border-end">
                            <div class="h4 text-primary mb-0">{{ $totalClasses }}</div>
                            <small class="text-muted">Total Kelas</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="h4 text-success mb-0">{{ $availableTeachers }}</div>
                        <small class="text-muted">Guru Tersedia</small>
                    </div>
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
    const grade = this.value;
    
    if (grade && !nameInput.value) {
        const suggestions = {
            '10': 'X ',
            '11': 'XI ',
            '12': 'XII '
        };
        
        nameInput.value = suggestions[grade] || '';
        nameInput.focus();
    }
});

// Validate form before submit
document.querySelector('form').addEventListener('submit', function(e) {
    const name = document.querySelector('input[name="name"]').value.trim();
    const grade = document.querySelector('select[name="grade"]').value;
    
    if (!name || !grade) {
        e.preventDefault();
        alert('Nama kelas dan tingkat harus diisi!');
        return false;
    }
});
</script>
@endsection
