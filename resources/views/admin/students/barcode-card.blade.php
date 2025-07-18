<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Kartu Barcode Siswa</title>
    <style>
        @page {
            margin: 10mm;
            size: A4;
        }
        
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            margin: 0;
            padding: 0;
        }
        
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
        }
        
        .school-name {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .subtitle {
            font-size: 14px;
            margin-bottom: 5px;
        }
        
        .card-container {
            width: 100%;
            margin-bottom: 20px;
            page-break-inside: avoid;
        }
        
        .student-card {
            border: 2px solid #333;
            border-radius: 10px;
            padding: 15px;
            margin: 10px auto;
            width: 350px;
            height: 220px;
            position: relative;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        }
        
        .card-header {
            text-align: center;
            border-bottom: 1px solid #333;
            padding-bottom: 8px;
            margin-bottom: 10px;
        }
        
        .card-title {
            font-weight: bold;
            font-size: 14px;
            margin: 0;
        }
        
        .student-info {
            display: table;
            width: 100%;
        }
        
        .left-section {
            display: table-cell;
            width: 60%;
            vertical-align: top;
            padding-right: 10px;
        }
        
        .right-section {
            display: table-cell;
            width: 40%;
            vertical-align: top;
            text-align: center;
        }
        
        .info-row {
            margin-bottom: 4px;
        }
        
        .label {
            font-weight: bold;
            display: inline-block;
            width: 80px;
        }
        
        .photo-placeholder {
            width: 80px;
            height: 100px;
            border: 1px solid #333;
            background-color: #f0f0f0;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 10px;
            font-size: 10px;
            text-align: center;
        }
        
        .photo {
            width: 80px;
            height: 100px;
            border: 1px solid #333;
            margin: 0 auto 10px;
            object-fit: cover;
        }
        
        .barcode-section {
            text-align: center;
            margin-top: 15px;
            padding-top: 10px;
            border-top: 1px solid #333;
        }
        
        .barcode-text {
            font-family: 'Courier New', monospace;
            font-size: 14px;
            font-weight: bold;
            letter-spacing: 2px;
            margin-top: 5px;
        }
        
        .barcode-image {
            margin: 5px 0;
        }
        
        .footer {
            position: absolute;
            bottom: 10px;
            right: 15px;
            font-size: 8px;
            color: #666;
        }
        
        .multiple-cards {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-around;
        }
        
        .multiple-cards .student-card {
            width: 300px;
            height: 200px;
            margin: 10px;
            font-size: 10px;
        }
        
        .multiple-cards .photo,
        .multiple-cards .photo-placeholder {
            width: 60px;
            height: 80px;
        }
        
        .multiple-cards .card-title {
            font-size: 12px;
        }
        
        .multiple-cards .barcode-text {
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="school-name">SMK NEGERI 1 JAKARTA</div>
        <div class="subtitle">KARTU BARCODE SISWA</div>
        <div style="font-size: 10px;">Tahun Ajaran 2024/2025</div>
    </div>
    
    @if(isset($students) && count($students) > 1)
        {{-- Multiple cards layout --}}
        <div class="multiple-cards">
            @foreach($students as $student)
                <div class="student-card">
                    <div class="card-header">
                        <div class="card-title">KARTU ABSENSI SISWA</div>
                    </div>
                    
                    <div class="student-info">
                        <div class="left-section">
                            <div class="info-row">
                                <span class="label">NISN:</span>
                                <span>{{ $student->nisn }}</span>
                            </div>
                            <div class="info-row">
                                <span class="label">NIS:</span>
                                <span>{{ $student->student_id }}</span>
                            </div>
                            <div class="info-row">
                                <span class="label">Nama:</span>
                                <span>{{ $student->name }}</span>
                            </div>
                            <div class="info-row">
                                <span class="label">Kelas:</span>
                                <span>{{ $student->class->name ?? 'N/A' }}</span>
                            </div>
                            <div class="info-row">
                                <span class="label">JK:</span>
                                <span>{{ $student->gender == 'L' ? 'Laki-laki' : 'Perempuan' }}</span>
                            </div>
                        </div>
                        
                        <div class="right-section">
                            @if($student->photo)
                                <img src="{{ public_path('storage/' . $student->photo) }}" alt="Foto" class="photo">
                            @else
                                <div class="photo-placeholder">
                                    FOTO<br>SISWA
                                </div>
                            @endif
                        </div>
                    </div>
                    
                    <div class="barcode-section">
                        <div style="text-align: center;">
                            {!! DNS1D::getBarcodeHTML($student->barcode, 'C128', 1.5, 30) !!}
                        </div>
                        <div class="barcode-text">{{ $student->barcode }}</div>
                    </div>
                    
                    <div class="footer">
                        {{ date('d/m/Y H:i') }}
                    </div>
                </div>
            @endforeach
        </div>
    @else
        {{-- Single card layout --}}
        @php $student = $students ?? $student @endphp
        <div class="card-container">
            <div class="student-card">
                <div class="card-header">
                    <div class="card-title">KARTU ABSENSI SISWA</div>
                </div>
                
                <div class="student-info">
                    <div class="left-section">
                        <div class="info-row">
                            <span class="label">NISN:</span>
                            <span>{{ $student->nisn }}</span>
                        </div>
                        <div class="info-row">
                            <span class="label">NIS:</span>
                            <span>{{ $student->student_id }}</span>
                        </div>
                        <div class="info-row">
                            <span class="label">Nama:</span>
                            <span>{{ $student->name }}</span>
                        </div>
                        <div class="info-row">
                            <span class="label">Kelas:</span>
                            <span>{{ $student->class->name ?? 'N/A' }}</span>
                        </div>
                        <div class="info-row">
                            <span class="label">Jenis Kelamin:</span>
                            <span>{{ $student->gender == 'L' ? 'Laki-laki' : 'Perempuan' }}</span>
                        </div>
                        <div class="info-row">
                            <span class="label">Tanggal Lahir:</span>
                            <span>{{ $student->birth_date->format('d/m/Y') }}</span>
                        </div>
                    </div>
                    
                    <div class="right-section">
                        @if($student->photo)
                            <img src="{{ public_path('storage/' . $student->photo) }}" alt="Foto" class="photo">
                        @else
                            <div class="photo-placeholder">
                                FOTO<br>SISWA
                            </div>
                        @endif
                    </div>
                </div>
                
                <div class="barcode-section">
                    <div style="text-align: center;">
                        {!! DNS1D::getBarcodeHTML($student->barcode, 'C128', 2, 40) !!}
                    </div>
                    <div class="barcode-text">{{ $student->barcode }}</div>
                </div>
                
                <div class="footer">
                    Dicetak: {{ date('d/m/Y H:i') }}
                </div>
            </div>
        </div>
        
        {{-- Instruksi penggunaan --}}
        <div style="margin-top: 30px; padding: 15px; border: 1px solid #ccc; background-color: #f9f9f9;">
            <h4 style="margin-top: 0;">Petunjuk Penggunaan:</h4>
            <ul>
                <li>Kartu ini digunakan untuk absensi dengan sistem barcode</li>
                <li>Scan barcode menggunakan aplikasi absensi di sekolah</li>
                <li>Pastikan barcode dalam kondisi bersih dan tidak rusak</li>
                <li>Hubungi admin jika kartu hilang atau rusak</li>
            </ul>
        </div>
    @endif
</body>
</html>
