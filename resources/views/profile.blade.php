<!--
  Project     : Pemilu.ID User Profile Page
  Description : Profil pengguna dengan layout dua layer (biru + putih)
  Created by  : Kayla Putri Maharani | NRP 5026231158
  Date        : 9/11/2025
-->

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile | Pemilu.ID</title>

    <!-- Bootstrap & Fonts -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="profile.css">
</head>

<body class="home-body">

    <!-- Navbar -->
    <nav class="navbar navbar-light bg-white shadow-sm px-3 py-2 d-flex justify-content-between align-items-center position-relative"
        style="z-index:10;">
        <a href="{{ url('/home') }}" class="text-dark fs-5"><i class="bi bi-arrow-left"></i></a>
        <div class="d-flex align-items-center gap-3">
            <a href="{{ url('/inbox') }}" class="position-relative text-dark fs-5">
                <i class="bi bi-envelope-fill"></i>
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                    style="font-size:0.6rem;">1</span>
            </a>
            <a href="{{ url('/profile') }}" class="text-dark fs-5"><i class="bi bi-person-circle"></i></a>
        </div>
    </nav>

    <!-- Header Biru (Foto + Nama) -->
    <div class="profile-header">
        <div class="profile-pic">
            <i class="bi bi-person-fill"></i>
        </div>
        <h5 class="fw-bold text-black">John F A C</h5>
    </div>

    <!-- Layer Putih (Data dan Tombol) -->
    <section class="profile-section">
        <div class="info-card text-start mb-3">Nama : John Felix Anthony Cena</div>
        <div class="info-card text-start mb-3">Email : johnc@yahoo.com</div>
        <div class="info-card text-start mb-4">NIK : 35181XXXXXXXXXX</div>

        <a href="{{ url('/edit-profile') }}" class="btn btn-yellow mb-3" style="font-weight: 400;">Edit Profile</a>
        <a href="{{ url('/') }}" class="btn btn-red" style="font-weight: 300;">Logout</a>

    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>