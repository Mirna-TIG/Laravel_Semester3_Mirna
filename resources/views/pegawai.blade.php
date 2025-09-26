<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil Pegawai</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <!-- Google Fonts: Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        /* [--- Gaya Profesional ---] */

        body {
            /* Menggunakan font Poppins yang lebih modern dan latar belakang abu-abu lembut */
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
        }

        .profile-card {
            border: none; /* Menghilangkan border default */
            border-radius: 15px;
            /* Bayangan yang lebih halus dan berlapis untuk efek 'mengambang' */
            box-shadow: 0 10px 30px rgba(0,0,0,0.07);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .profile-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.1);
        }

        .profile-header {
            /* Gradient yang lebih modern dan tidak terlalu mencolok */
            background: linear-gradient(135deg, #0d6efd, #3c10f2);
            color: white;
            border-top-left-radius: 15px;
            border-top-right-radius: 15px;
            padding: 40px 20px;
            text-align: center;
            position: relative;
        }

        /* Menambahkan Avatar/Foto Profil */
        .profile-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            border: 4px solid white;
            margin: -75px auto 20px; /* Trik untuk menempatkan avatar di tengah */
            display: block;
            background-color: #e9ecef;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .profile-header h2 {
            margin: 0;
            font-weight: 600; /* Sedikit lebih tipis dari 'bold' agar lebih elegan */
        }

        .profile-header p {
            margin: 5px 0 0;
            font-size: 0.95rem;
            opacity: 0.9; /* Membuat teks sub-header sedikit transparan */
        }

        .card-body {
            padding: 40px !important; /* Menambah ruang di dalam card */
        }

        .info-title {
            font-weight: 600;
            color: #6c757d; /* Warna abu-abu untuk judul info */
            font-size: 0.9rem;
            margin-bottom: 5px; /* Jarak antara judul dan data */
            display: flex;
            align-items: center;
        }

        .info-title i {
            margin-right: 8px; /* Jarak ikon dari teks */
            color: #0d6efd;
        }

        .info-data {
            font-weight: 500;
            color: #343a40; /* Warna data lebih gelap agar mudah dibaca */
            font-size: 1.1rem;
        }

        .info-item {
            margin-bottom: 25px; /* Jarak antar item info lebih besar */
        }

        /* Gaya untuk badge keahlian */
        .skills .badge {
            padding: 8px 15px;
            border-radius: 20px; /* Badge berbentuk pil */
            font-weight: 500;
            font-size: 0.85rem;
            margin-right: 8px;
            margin-bottom: 8px;
            transition: all 0.2s ease;
        }

        .skills .badge:hover {
            transform: scale(1.05); /* Sedikit membesar saat disentuh mouse */
        }

        .status-box {
            border-left: 5px solid #17a2b8; /* Mengganti warna border agar berbeda */
            padding: 15px 20px;
            border-radius: 8px;
            background-color: #e7f7f9;
            font-weight: 500;
            color: #0c5460;
            font-style: italic;
        }

    </style>
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10">
            <div class="card profile-card">
                <div class="profile-header">
                    <!-- FOTO PROFIL DITEMPATKAN DI SINI (SEBELUM NAMA) -->
                    <!-- Gunakan inisial nama sebagai placeholder jika tidak ada foto -->
                    <img src="https://placehold.co/100x100/FFFFFF/333333?text={{ substr($employee_name, 0, 1) }}" alt="Avatar" class="profile-avatar">

                    <h2>{{ $employee_name }}</h2>
                    <p><i class="bi bi-briefcase-fill"></i> {{ $position }} | <i class="bi bi-calendar3"></i> Bergabung sejak {{ $join_date }}</p>
                </div>
                <div class="card-body p-4">
                    <div class="row">
                        <div class="col-md-6 info-item">
                            <p class="info-title"><i class="bi bi-person-badge"></i> Usia</p>
                            <p class="info-data">{{ $age }} Tahun</p>
                        </div>
                        <div class="col-md-6 info-item">
                            <p class="info-title"><i class="bi bi-cash-stack"></i> Gaji Bulanan</p>
                            <p class="info-data">{{ $salary }}</p>
                        </div>
                    </div>
                    <div class="info-item">
                        <p class="info-title"><i class="bi bi-tools"></i> Keahlian</p>
                        <div class="skills">
                            @foreach($skills as $skill)
                                <span class="badge text-bg-primary">{{ $skill }}</span>
                            @endforeach
                        </div>
                    </div>
                    <div class="info-item">
                        <p class="info-title"><i class="bi bi-clock-history"></i> Lama Bekerja</p>
                        <p class="info-data">{{ $working_duration }} Hari</p>
                    </div>
                    <div class="info-item">
                        <p class="info-title"><i class="bi bi-patch-check-fill"></i> Status</p>
                        <div class="status-box">
                            {{ $status_message }}
                        </div>
                    </div>
                    <div class="info-item mb-0"> <!-- Hapus margin bottom untuk item terakhir -->
                        <p class="info-title"><i class="bi bi-rocket-takeoff-fill"></i> Cita-cita Karir</p>
                        <p class="info-data">{{ $career_goal }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
