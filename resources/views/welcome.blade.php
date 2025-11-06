<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tugas P2 - Frame Layout Lengkap</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #fafafa;
        }
        .frame {
            border: 1px solid #fff;
            padding: 15px;
            text-align: center;
            background-color: #FFE4D6; /* peach muda */
            min-height: 150px;
            border-radius: 8px;
        }
        .header-frame {
            background-color: #F97316; /* oranye terang */
            color: white;
            font-weight: bold;
            border-radius: 8px;
        }
        /* Animasi teks berkedip */
        .blink {
            animation: blink 1s infinite;
        }
        @keyframes blink {
            0% { opacity: 1; }
            50% { opacity: 0; }
            100% { opacity: 1; }
        }
    </style>
</head>
<body class="p-4">

<div class="container text-center">

    {{-- Baris 1: Header --}}
    <div class="row mb-3">
        <div class="col-12 frame header-frame">
            First Frame: Name and address <br>
            <strong>Nama:</strong> Muhammad Rachel Rafliola<br>
            <strong>Alamat:</strong> Universitas Mercu Buana
        </div>
    </div>

    {{-- Baris 2 --}}
    <div class="row g-3 mb-3">
        <div class="col-md-6">
            <div class="frame h-100">
                <strong>Second frame</strong>
                <hr>
                <ul class="text-start d-inline-block mb-0">
                    <li>HTML, CSS, JavaScript</li>
                    <li>Bootstrap Framework</li>
                    <li>Laravel & PHP</li>
                    <li>Database MySQL</li>
                </ul>
            </div>
        </div>

        <div class="col-md-6">
            <div class="frame h-100">
                <strong>Third frame</strong>
                <hr>
                <p class="mb-2">Links to favourite sites:</p>
                <div class="d-flex flex-wrap justify-content-center gap-2">
                    <a href="https://www.google.com" target="_blank" class="btn btn-outline-primary btn-sm">🌐 Google</a>
                    <a href="https://www.github.com" target="_blank" class="btn btn-outline-dark btn-sm">💻 GitHub</a>
                    <a href="https://getbootstrap.com" target="_blank" class="btn btn-outline-info btn-sm">🎨 Bootstrap</a>
                    <a href="https://laravel.com" target="_blank" class="btn btn-outline-danger btn-sm">🔥 Laravel</a>
                </div>
            </div>
        </div>
    </div>

    {{-- Baris 3 --}}
    <div class="row g-3">
        <div class="col-md-4">
            <div class="frame h-100 d-flex flex-column justify-content-center align-items-center">
                <strong class="mb-2">Fourth frame</strong>
                <marquee behavior="scroll" direction="left" scrollamount="4" width="90%">
                    Selamat datang di halaman latihan Bootstrap & Blade Laravel! 🚀
                </marquee>
            </div>
        </div>

        <div class="col-md-4">
            <div class="frame h-100 d-flex flex-column justify-content-center align-items-center">
                <strong class="mb-2">Fifth frame</strong>
                <p class="blink text-danger fw-bold text-center mb-0">
                    ⚠ Jangan lupa submit tugas tepat waktu! <br>
                    Konsistensi adalah kunci keberhasilan 💪
                </p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="frame h-100 d-flex flex-column justify-content-center align-items-center">
                <strong class="mb-3">Sixth frame</strong>
                <img src="{{ asset('image/hehe.png') }}" 
                     alt="Image" 
                     class="img-fluid rounded shadow-sm" 
                     style="max-height: 180px; object-fit: cover;">
            </div>
        </div>
    </div>

    {{-- Tombol ke Tugas Berikutnya --}}
    <div class="mt-4">
        <a href="{{ url('/p3') }}" class="btn btn-primary btn-lg rounded-pill px-4">
            Lanjut ke Tugas P3 →
        </a>
    </div>

</div>

</body>
</html>
