<!--
  Project     : Pemilu.ID Maps Page
  Description : Tampilan lokasi TPS dengan detail
  Created by  : Kayla Putri Maharani
  NRP         : 5026231158
  Date        : 10/11/2025
-->

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peta Lokasi | Pemilu.ID</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Google Fonts & CSS Reuse -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body class="home-body" style="font-family: 'Outfit', sans-serif;">

    <!-- ===== Navbar ===== -->
    <nav class="navbar navbar-light bg-white shadow-sm px-3 py-2 d-flex justify-content-between align-items-center position-relative"
        style="z-index:10;">
        <a href="{{ url('/home') }}" class="text-dark fs-5"><i class="bi bi-arrow-left"></i></a>
        <div class="d-flex align-items-center gap-3">
            <a href="{{ url('/inbox') }}" class="position-relative text-dark fs-5">
                <i class="bi bi-envelope-fill"></i>
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                    style="font-size:0.6rem;">1</span>
            </a>
            <a href="/profile" class="text-dark fs-5"><i class="bi bi-person-circle"></i></a>
        </div>
    </nav>

    <!-- ===== Maps Section ===== -->
    <div class="position-relative w-100" style="height: 100vh; overflow: hidden;">
        <iframe src="https://www.google.com/maps?q=-7.2574719,112.7520883&hl=id&z=15&output=embed"
            class="w-100 h-100 border-0" allowfullscreen="" loading="lazy">
        </iframe>

        <!-- Search bar -->
        <div class="position-absolute top-0 start-50 translate-middle-x mt-4 w-100 px-4" style="z-index:20;">
            <div class="input-group shadow-sm rounded-pill overflow-hidden">
                <input type="text" id="searchInput" class="form-control border-0 ps-3" placeholder="Telusuri"
                    aria-label="Telusuri">
                <button class="btn btn-light border-0" id="searchBtn"><i class="bi bi-search"></i></button>
            </div>
        </div>

        <!-- Detail TPS Card -->
        <div class="position-absolute bottom-0 start-0 end-0 bg-white rounded-top-4 shadow-lg p-0" id="tpsDetailCard"
            style="transform: translateY(100%); transition: transform 0.3s ease; z-index:30; touch-action: pan-y;">
            <div class="tps-detail-header p-3" id="tpsDetailHeader" style="cursor: grab; user-select: none;">
                <div class="d-flex flex-column align-items-center mb-2">
                    <div class="bg-secondary rounded-pill" style="width: 40px; height: 4px; opacity: 0.4;"></div>
                </div>
                <h2 class="h5 mb-0 text-left">TPS Bungurasih</h2>
            </div>

            <div class="p-3 overflow-auto d-flex gap-2 flex-nowrap"
                style="-ms-overflow-style: none; scrollbar-width: none; overflow-x: auto; overflow-y: hidden;">
                <div class="flex-shrink-0">
                    <img src="{{ asset('img/tps1.png') }}" class="rounded-3 img-fluid"
                        style="width:180px; height:180px; object-fit:cover;" alt="TPS Foto 1">
                </div>
                <div class="flex-shrink-0">
                    <img src="{{ asset('img/tps2.png') }}" class="rounded-3 img-fluid"
                        style="width:180px; height:180px; object-fit:cover;" alt="TPS Foto 2">
                </div>
                <div class="flex-shrink-0">
                    <img src="{{ asset('img/tps2.png') }}" class="rounded-3 img-fluid"
                        style="width:180px; height:180px; object-fit:cover;" alt="TPS Foto 2">
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-start gap-3 p-3">
                <div class="small text-muted flex-grow-1">
                    Jalan Bungurasih Timur No. 18, Bungurasih, Kec. Waru, Sidoarjo, Jawa Timur, 65122
                </div>
                <a href="{{ url('/ganti-tps') }}" class="btn btn-warning fw-medium rounded-pill px-4 shadow-sm text-dark text-decoration-none">Pindah</a>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
    const card = document.getElementById('tpsDetailCard');
    const header = document.getElementById('tpsDetailHeader');
    let startY = 0;
    let currentY = 0;
    let isDragging = false;

    function showTPSDetail() {
        card.style.transform = 'translateY(0)';
    }

    function hideTPSDetail() {
        card.style.transform = 'translateY(100%)';
    }

    document.getElementById('searchBtn').addEventListener('click', function() {
        const searchValue = document.getElementById('searchInput').value.trim();
        if (searchValue) showTPSDetail();
    });

    document.getElementById('searchInput').addEventListener('keypress', function(e) {
        if (e.key === 'Enter' && this.value.trim()) showTPSDetail();
    });

    function handleStart(e) {
        isDragging = true;
        startY = e.type === 'touchstart' ? e.touches[0].clientY : e.clientY;
        card.style.transition = 'none';
    }

    function handleMove(e) {
        if (!isDragging) return;
        currentY = e.type === 'touchmove' ? e.touches[0].clientY : e.clientY;
        const deltaY = currentY - startY;
        if (deltaY > 0) card.style.transform = `translateY(${deltaY}px)`;
    }

    function handleEnd() {
        if (!isDragging) return;
        isDragging = false;
        card.style.transition = 'transform 0.3s ease';
        const deltaY = currentY - startY;
        if (deltaY > 100) hideTPSDetail();
        else card.style.transform = 'translateY(0)';
        startY = 0;
        currentY = 0;
    }

    header.addEventListener('touchstart', handleStart, {
        passive: true
    });
    header.addEventListener('touchmove', handleMove, {
        passive: true
    });
    header.addEventListener('touchend', handleEnd);

    header.addEventListener('mousedown', handleStart);
    document.addEventListener('mousemove', handleMove);
    document.addEventListener('mouseup', handleEnd);

    document.addEventListener('click', function(e) {
        const searchBar = document.querySelector('.input-group');
        if (!card.contains(e.target) && !searchBar.contains(e.target)) hideTPSDetail();
    });
    </script>
</body>

</html>