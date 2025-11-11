<!--
  Project : Pemilu.ID Ganti TPS Form Page
  Description : Simple mobile landing screen (Sign In & Register)
  Created by : Kayla Putri Maharani
  NRP : 5026231158
  Date : 3/11/2025
-->

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Pemilu.ID</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="maps.css">
</head>

<body class="home-body d-flex align-items-center justify-content-center vh-100">

    <div class="card-form">
        <form action="{{ url('/terima-kasih') }}" method="GET">

            <!-- Lokasi Awal -->
            <label class="fw-semibold mb-2">Lokasi Awal</label>
            <input type="text" class="form-control form-input mb-3" placeholder="Tebet, Jakarta Selatan">

            <!-- Lokasi Tujuan -->
            <label class="fw-semibold mb-2">Lokasi Tujuan</label>
            <div class="position-relative mb-3">
                <input type="text" class="form-control form-input" placeholder="Bungurasih, Sidoarjo">
                <i class="bi bi-search search-icon"></i>
            </div>

            <!-- Alasan -->
            <label class="fw-semibold mb-2">Alasan</label>
            <textarea class="form-control textarea-input mb-3" rows="4"></textarea>

            <!-- Dokumen -->
            <label class="fw-semibold mb-2">Dokumen</label>
            <div class="file-box mb-4 text-center" onclick="document.getElementById('file-input').click()">
                <i class="bi bi-upload"></i>
                Add file
            </div>
            <input type="file" id="file-input" hidden>

            <button type="submit" class="btn btn-kirim float-end">Kirim</button>
        </form>
    </div>

</body>
</html>
