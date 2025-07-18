@extends('layouts.admin')

@section('title', 'Rekap Absensi - Dashboard Guru')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0">Rekap Absensi</h1>
        <p class="text-muted">Laporan absensi siswa dalam kelas yang Anda ampu</p>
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
                        <h4 class="card-title">{{ $stats['total'] }}</h4>
                        <p class="card-text">Total Record</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-clipboard-list fa-2x"></i>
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
                        <h4 class="card-title">{{ $stats['hadir'] }}</h4>
                        <p class="card-text">Hadir</p>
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
                        <h4 class="card-title">{{ $stats['terlambat'] }}</h4>
                        <p class="card-text">Terlambat</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-clock fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-danger text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="card-title">{{ $stats['alpha'] }}</h4>
                        <p class="card-text">Alpha</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-times-circle fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Filters --}}
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('teacher.absences') }}">
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Tanggal</label>
                    <input type="date" name="date" class="form-control" 
                           value="{{ request('date') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Kelas</label>
                    <select name="class_id" class="form-select">
                        <option value="">Semua Kelas</option>
                        @foreach($myClasses as $class)
                            <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>
                                {{ $class->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="Hadir" {{ request('status') == 'Hadir' ? 'selected' : '' }}>Hadir</option>
                        <option value="Terlambat" {{ request('status') == 'Terlambat' ? 'selected' : '' }}>Terlambat</option>
                        <option value="Alpha" {{ request('status') == 'Alpha' ? 'selected' : '' }}>Alpha</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">&nbsp;</label>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search me-1"></i>Filter
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Absences Table --}}
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">Data Absensi</h5>
        <div class="d-flex gap-2">
            <a href="{{ route('teacher.students') }}" class="btn btn-outline-info btn-sm">
                <i class="fas fa-users me-1"></i>Lihat Siswa
            </a>
        </div>
    </div>
    <div class="card-body">
        @if($absences->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th width="5%">No</th>
                            <th width="15%">Tanggal</th>
                            <th width="10%">Jam</th>
                            <th width="20%">Nama Siswa</th>
                            <th width="15%">Kelas</th>
                            <th width="10%">Status</th>
                            <th width="15%">Catatan</th>
                            <th width="10%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($absences as $index => $absence)
                        <tr>
                            <td>{{ $absences->firstItem() + $index }}</td>
                            <td>{{ $absence->created_at->format('d/m/Y') }}</td>
                            <td>{{ $absence->created_at->format('H:i') }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    @if($absence->student->photo)
                                        <img src="{{ asset('storage/' . $absence->student->photo) }}" 
                                             alt="{{ $absence->student->name }}" 
                                             class="rounded-circle me-2" 
                                             style="width: 30px; height: 30px; object-fit: cover;">
                                    @else
                                        <div class="bg-secondary rounded-circle me-2 d-flex align-items-center justify-content-center" 
                                             style="width: 30px; height: 30px;">
                                            <i class="fas fa-user text-white small"></i>
                                        </div>
                                    @endif
                                    <div>
                                        <strong>{{ $absence->student->name }}</strong>
                                        <br><small class="text-muted">{{ $absence->student->student_id }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-primary">{{ $absence->student->class->name }}</span>
                            </td>
                            <td>
                                @if($absence->status == 'Hadir')
                                    <span class="badge bg-success">
                                        <i class="fas fa-check me-1"></i>Hadir
                                    </span>
                                @elseif($absence->status == 'Terlambat')
                                    <span class="badge bg-warning">
                                        <i class="fas fa-clock me-1"></i>Terlambat
                                    </span>
                                @else
                                    <span class="badge bg-danger">
                                        <i class="fas fa-times me-1"></i>Alpha
                                    </span>
                                @endif
                            </td>
                            <td>
                                @if($absence->note)
                                    <small class="text-muted">{{ Str::limit($absence->note, 30) }}</small>
                                @else
                                    <small class="text-muted">-</small>
                                @endif
                            </td>
                            <td>
                                <button type="button" class="btn btn-outline-primary btn-sm" 
                                        onclick="addNote({{ $absence->id }})" 
                                        title="Tambah/Edit Catatan">
                                    <i class="fas fa-sticky-note"></i>
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            {{-- Pagination --}}
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div>
                    Menampilkan {{ $absences->firstItem() }} sampai {{ $absences->lastItem() }} 
                    dari {{ $absences->total() }} record
                </div>
                {{ $absences->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-clipboard-list fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">Tidak ada data absensi</h5>
                <p class="text-muted">
                    @if(request('date') || request('class_id') || request('status'))
                        Coba ubah filter untuk melihat data absensi lainnya.
                    @else
                        Belum ada data absensi untuk kelas yang Anda ampu.
                    @endif
                </p>
            </div>
        @endif
    </div>
</div>

{{-- Add Note Modal --}}
<div class="modal fade" id="noteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah/Edit Catatan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="noteForm">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Catatan</label>
                        <textarea id="noteText" class="form-control" rows="3" 
                                  placeholder="Masukkan catatan untuk absensi ini..." 
                                  maxlength="500"></textarea>
                        <div class="form-text">Maksimal 500 karakter</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
let currentAbsenceId = null;

// Add note function
function addNote(absenceId) {
    currentAbsenceId = absenceId;
    const modal = new bootstrap.Modal(document.getElementById('noteModal'));
    
    // Clear previous note
    document.getElementById('noteText').value = '';
    
    // Get current note if exists
    const currentNote = document.querySelector(`tr:nth-child(${absenceId}) td:nth-child(7)`).textContent.trim();
    if (currentNote !== '-') {
        document.getElementById('noteText').value = currentNote;
    }
    
    modal.show();
}

// Handle note form submission
document.getElementById('noteForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const note = document.getElementById('noteText').value.trim();
    if (!note) {
        alert('Catatan tidak boleh kosong!');
        return;
    }
    
    // Send AJAX request
    fetch(`/teacher/absences/${currentAbsenceId}/note`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            note: note,
            _token: document.querySelector('[name="csrf-token"]').getAttribute('content')
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Close modal
            bootstrap.Modal.getInstance(document.getElementById('noteModal')).hide();
            
            // Show success message
            alert('Catatan berhasil disimpan!');
            
            // Refresh page to show updated note
            location.reload();
        } else {
            alert('Gagal menyimpan catatan!');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Terjadi kesalahan!');
    });
});

// Auto-submit form on select change
document.querySelectorAll('select[name="class_id"], select[name="status"], input[name="date"]').forEach(element => {
    element.addEventListener('change', function() {
        this.form.submit();
    });
});
</script>
@endsection
