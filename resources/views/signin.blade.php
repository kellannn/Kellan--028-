<!-- 
  Project     : Pemilu.ID Sign In Page
  Description : Simple mobile login screen (NIK, Email, Password form)
  Created by  : Kayla Putri Maharani
  NRP         : 5026231158
  Date        : 3/11/2025
-->

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk | Pemilu.ID</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body class="home-body d-flex align-items-center justify-content-center vh-100">

    <div class="login-card p-4 rounded-4 shadow-lg text-start">
        <h5 class="fw-bold mb-3">Masuk</h5>

        <form>
            <div class="mb-3">
                <input type="text" class="form-control form-input" placeholder="NIK">
            </div>
            <div class="mb-3">
                <input type="email" class="form-control form-input" placeholder="Email">
            </div>
            <div class="mb-3">
                <input type="password" class="form-control form-input" placeholder="Password">
            </div>
            <p class="fw-bold small mb-3">Lupa Password</p>
            <a href="{{ url('/home') }}" class="btn btn-lanjut rounded-pill w-100 py-2 text-center">
                Lanjut
            </a>
        </form>
    </div>

</body>

</html>