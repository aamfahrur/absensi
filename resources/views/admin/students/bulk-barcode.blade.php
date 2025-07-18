@extends('layouts.admin')

@section('title', 'Generate Barcode Massal')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Generate Barcode Massal</h1>
    <a href="{{ route('admin.students.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-2"></i>Kembali
    </a>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Pilih Siswa untuk Generate Barcode</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.students.generate-bulk-barcode') }}" method="POST" id="bulkBarcodeForm">
                    @csrf
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Filter Kelas</label>
                            <select id="classFilter" class="form-select">
                                <option value="">Semua Kelas</option>
                                @foreach($classes as $class)
                                    <option value="{{ $class->id }}">{{ $class->name }} ({{ $class->students->count() }} siswa)</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Ukuran Kartu</label>
                            <select name="card_size" class="form-select" required>
                                <option value="single">Kartu Besar (1 per halaman)</option>
                                <option value="multiple" selected>Kartu Kecil (Multiple per halaman)</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <label class="form-label">Daftar Siswa</label>
                            <div>
                                <button type="button" class="btn btn-outline-primary btn-sm" onclick="selectAll()">
                                    <i class="fas fa-check-square me-1"></i>Pilih Semua
                                </button>
                                <button type="button" class="btn btn-outline-secondary btn-sm" onclick="deselectAll()">
                                    <i class="fas fa-square me-1"></i>Batal Pilih
                                </button>
                            </div>
                        </div>
                        
                        <div class="mt-2 mb-3">
                            <input type="text" id="searchStudent" class="form-control" 
                                   placeholder="Cari siswa berdasarkan nama, NISN, atau NIS...">
                        </div>
                        
                        <div style="max-height: 400px; overflow-y: auto;" class="border rounded p-3">
                            @foreach($classes as $class)
                                <div class="class-group" data-class-id="{{ $class->id }}">
                                    <h6 class="text-primary mb-2">
                                        <i class="fas fa-school me-2"></i>{{ $class->name }}
                                        <span class="badge bg-info">{{ $class->students->count() }} siswa</span>
                                    </h6>
                                    
                                    @if($class->students->count() > 0)
                                        <div class="row">
                                            @foreach($class->students as $student)
                                                <div class="col-md-6 mb-2 student-item" 
                                                     data-class-id="{{ $class->id }}"
                                                     data-search="{{ strtolower($student->name . ' ' . $student->nisn . ' ' . $student->student_id) }}">
                                                    <div class="form-check">
                                                        <input class="form-check-input student-checkbox" 
                                                               type="checkbox" 
                                                               name="students[]" 
                                                               value="{{ $student->id }}" 
                                                               id="student_{{ $student->id }}">
                                                        <label class="form-check-label" for="student_{{ $student->id }}">
                                                            <div class="d-flex align-items-center">
                                                                @if($student->photo)
                                                                    <img src="{{ asset('storage/' . $student->photo) }}" 
                                                                         alt="{{ $student->name }}" 
                                                                         class="rounded-circle me-2" 
                                                                         style="width: 25px; height: 25px; object-fit: cover;">
                                                                @else
                                                                    <div class="bg-secondary rounded-circle me-2 d-flex align-items-center justify-content-center" 
                                                                         style="width: 25px; height: 25px;">
                                                                        <i class="fas fa-user text-white small"></i>
                                                                    </div>
                                                                @endif
                                                                <div>
                                                                    <strong>{{ $student->name }}</strong>
                                                                    <br><small class="text-muted">{{ $student->nisn }} - {{ $student->student_id }}</small>
                                                                </div>
                                                            </div>
                                                        </label>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <p class="text-muted small">Tidak ada siswa di kelas ini</p>
                                    @endif
                                    <hr class="my-3">
                                </div>
                            @endforeach
                        </div>
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="{{ route('admin.students.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-times me-2"></i>Batal
                        </a>
                        <button type="submit" class="btn btn-primary" id="generateBtn" disabled>
                            <i class="fas fa-qrcode me-2"></i>Generate Barcode (<span id="selectedCount">0</span> siswa)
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
                    <strong>Cara Penggunaan:</strong>
                    <ol class="mb-0 mt-2">
                        <li>Pilih kelas atau siswa tertentu</li>
                        <li>Gunakan pencarian untuk filter siswa</li>
                        <li>Pilih ukuran kartu yang diinginkan</li>
                        <li>Klik "Generate Barcode" untuk membuat PDF</li>
                    </ol>
                </div>
                
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Catatan:</strong>
                    <ul class="mb-0 mt-2">
                        <li>Kartu besar: 1 kartu per halaman (detail lengkap)</li>
                        <li>Kartu kecil: Multiple kartu per halaman (compact)</li>
                        <li>PDF akan diunduh otomatis setelah generate</li>
                    </ul>
                </div>
            </div>
        </div>
        
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="card-title mb-0">Statistik</h5>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6">
                        <div class="border-end">
                            <div class="h4 text-primary mb-0">{{ $classes->sum(function($class) { return $class->students->count(); }) }}</div>
                            <small class="text-muted">Total Siswa</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="h4 text-success mb-0">{{ $classes->count() }}</div>
                        <small class="text-muted">Total Kelas</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
// Class filter functionality
document.getElementById('classFilter').addEventListener('change', function() {
    const selectedClassId = this.value;
    const classGroups = document.querySelectorAll('.class-group');
    
    classGroups.forEach(group => {
        if (selectedClassId === '' || group.dataset.classId === selectedClassId) {
            group.style.display = 'block';
        } else {
            group.style.display = 'none';
        }
    });
    
    updateSelectedCount();
});

// Search functionality
document.getElementById('searchStudent').addEventListener('keyup', function() {
    const searchTerm = this.value.toLowerCase();
    const studentItems = document.querySelectorAll('.student-item');
    
    studentItems.forEach(item => {
        const searchText = item.dataset.search;
        if (searchText.includes(searchTerm)) {
            item.style.display = 'block';
        } else {
            item.style.display = 'none';
        }
    });
});

// Select all functionality
function selectAll() {
    const visibleCheckboxes = document.querySelectorAll('.student-item:not([style*="display: none"]) .student-checkbox');
    visibleCheckboxes.forEach(checkbox => {
        checkbox.checked = true;
    });
    updateSelectedCount();
}

function deselectAll() {
    const checkboxes = document.querySelectorAll('.student-checkbox');
    checkboxes.forEach(checkbox => {
        checkbox.checked = false;
    });
    updateSelectedCount();
}

// Update selected count
function updateSelectedCount() {
    const checkedBoxes = document.querySelectorAll('.student-checkbox:checked');
    const count = checkedBoxes.length;
    const generateBtn = document.getElementById('generateBtn');
    const selectedCount = document.getElementById('selectedCount');
    
    selectedCount.textContent = count;
    generateBtn.disabled = count === 0;
}

// Add event listeners to checkboxes
document.addEventListener('DOMContentLoaded', function() {
    const checkboxes = document.querySelectorAll('.student-checkbox');
    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', updateSelectedCount);
    });
});

// Form validation
document.getElementById('bulkBarcodeForm').addEventListener('submit', function(e) {
    const checkedBoxes = document.querySelectorAll('.student-checkbox:checked');
    
    if (checkedBoxes.length === 0) {
        e.preventDefault();
        alert('Pilih minimal 1 siswa untuk generate barcode!');
        return false;
    }
    
    // Show loading state
    const generateBtn = document.getElementById('generateBtn');
    generateBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Generating...';
    generateBtn.disabled = true;
});
</script>
@endsection
