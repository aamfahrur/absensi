<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Kartu QR Code Siswa</title>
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
            border: 2px solid #000;
            border-radius: 0;
            padding: 20px;
            margin: 20px auto;
            width: 300px;
            height: 350px;
            position: relative;
            background: white;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-between;
        }
        
        .student-info {
            text-align: center;
            margin-bottom: 20px;
        }
        
        .student-name {
            font-size: 16px;
            font-weight: bold;
            color: #000;
            margin-bottom: 8px;
            text-transform: uppercase;
        }
        
        .student-class {
            font-size: 14px;
            color: #000;
            font-weight: normal;
            margin-bottom: 0;
        }
        
        .qrcode-section {
            text-align: center;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }
        
        .qrcode-container {
            margin: 20px 0;
        }
        
        .multiple-cards {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-around;
        }
        
        .multiple-cards .student-card {
            width: 250px;
            height: 300px;
            margin: 15px;
        }
        
        .multiple-cards .student-name {
            font-size: 14px;
        }
        
        .multiple-cards .student-class {
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="school-name">SMK NEGERI 1 JAKARTA</div>
        <div class="subtitle">KARTU QR CODE SISWA</div>
        <div style="font-size: 10px;">Tahun Ajaran 2024/2025</div>
    </div>
    
    @php
        use chillerlan\QRCode\QRCode;
        use chillerlan\QRCode\QROptions;
    @endphp
    
    @php
        function generateQrCodeBase64($data) {
            $options = new QROptions([
                'outputType' => QRCode::OUTPUT_IMAGE_PNG,
                'imageBase64' => true,
                'scale' => 5,
                'imageTransparent' => false,
            ]);
            
            $qrcode = new QRCode($options);
            return $qrcode->render($data);
        }
    @endphp
    
    @if(isset($students) && count($students) > 1)
        {{-- Multiple cards layout --}}
        <div class="multiple-cards">
            @foreach($students as $student)
                <div class="student-card">
                    <div class="student-info">
                        <div class="student-name">{{ $student->name }}</div>
                        <div class="student-class">{{ $student->class->name ?? 'N/A' }}</div>
                    </div>
                    
                    <div class="qrcode-section">
                        <div class="qrcode-container">
                            @php
                                $options = new QROptions([
                                    'outputType' => QRCode::OUTPUT_IMAGE_PNG,
                                    'imageBase64' => true,
                                    'scale' => 4,
                                    'imageTransparent' => false,
                                ]);
                                
                                $qrcode = new QRCode($options);
                                $qrCodeBase64 = $qrcode->render($student->barcode);
                            @endphp
                            <img src="{{ $qrCodeBase64 }}" alt="QR Code" style="width: 120px; height: 120px;">
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        {{-- Single card layout --}}
        @php $student = $students ?? $student @endphp
        <div class="card-container">
            <div class="student-card">
                <div class="student-info">
                    <div class="student-name">{{ $student->name }}</div>
                    <div class="student-class">{{ $student->class->name ?? 'N/A' }}</div>
                </div>
                
                <div class="qrcode-section">
                    <div class="qrcode-container">
                        <img src="{{ generateQrCodeBase64($student->barcode) }}" alt="QR Code" style="width: 150px; height: 150px;">
                    </div>
                </div>
            </div>
        </div>
        
        {{-- Instruksi penggunaan --}}
        <div style="margin-top: 30px; padding: 15px; border: 1px solid #ccc; background-color: #f9f9f9;">
            <h4 style="margin-top: 0;">Petunjuk Penggunaan:</h4>
            <ul>
                <li>Kartu ini digunakan untuk absensi dengan sistem QR Code</li>
                <li>Scan QR Code menggunakan aplikasi absensi di sekolah</li>
                <li>Pastikan QR Code dalam kondisi bersih dan tidak rusak</li>
                <li>Hubungi admin jika kartu hilang atau rusak</li>
            </ul>
        </div>
    @endif
</body>
</html>
