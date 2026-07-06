<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edukasi Repo Sampah</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            background: #f0fdf4;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .header-section {
            background: linear-gradient(135deg, #2ecc71, #27ae60);
            color: white;
            padding: 30px 20px;
            border-radius: 0 0 30px 30px;
            margin-bottom: 30px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .card-edu {
            border: none;
            border-radius: 20px;
            overflow: hidden;
            transition: all 0.3s ease;
            margin-bottom: 20px;
        }

        .card-edu:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.08);
        }

        .accordion-button:not(.collapsed) {
            background-color: #f0fdf4;
            color: #198754;
            box-shadow: none;
        }

        .icon-box {
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 15px;
            margin-right: 15px;
            font-size: 1.2rem;
        }

        .bg-soft-green { background: #dcfce7; color: #166534; }
        .bg-soft-blue { background: #dbeafe; color: #1e40af; }
        .bg-soft-orange { background: #ffedd5; color: #9a3412; }

        .btn-kembali {
            border-radius: 50px;
            background: white;
            color: #27ae60;
            font-weight: bold;
            border: none;
        }
    </style>
</head>

<body>

<div class="header-section text-center position-relative">
    <button onclick="history.back()" class="btn btn-kembali shadow-sm position-absolute start-0 ms-3 top-50 translate-middle-y">
        <i class="fa-solid fa-arrow-left"></i>
    </button>
    <h3 class="fw-bold mb-1">Edukasi Lingkungan</h3>
    <p class="mb-0 opacity-75">Jadi Pahlawan Bumi Hari Ini</p>
</div>

<div class="container pb-5">

    <div class="card card-edu shadow-sm">
        <div class="accordion" id="accEdukasi">
            <div class="accordion-item border-0">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed py-4" type="button" data-bs-toggle="collapse" data-bs-target="#detail1">
                        <div class="icon-box bg-soft-green">
                            <i class="fa-solid fa-recycle"></i>
                        </div>
                        <span class="fw-bold">1. Cara Memilah Sampah</span>
                    </button>
                </h2>
                <div id="detail1" class="accordion-collapse collapse" data-bs-parent="#accEdukasi">
                    <div class="accordion-body border-top">
                        <div class="row text-center">
                            <div class="col-6 mb-3">
                                <div class="p-3 border rounded-4 bg-light">
                                    <h6 class="fw-bold text-success">Organik</h6>
                                    <small class="text-muted">Sisa makanan, daun, kulit buah.</small>
                                </div>
                            </div>
                            <div class="col-6 mb-3">
                                <div class="p-3 border rounded-4 bg-light">
                                    <h6 class="fw-bold text-primary">Anorganik</h6>
                                    <small class="text-muted">Plastik, kertas, logam, kaca.</small>
                                </div>
                            </div>
                        </div>
                        <p class="mt-2 mb-0 small text-secondary">
                            Memilah sampah memudahkan proses daur ulang dan mencegah bau tidak sedap di rumah!
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card card-edu shadow-sm">
        <div class="accordion">
            <div class="accordion-item border-0">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed py-4" type="button" data-bs-toggle="collapse" data-bs-target="#detail2">
                        <div class="icon-box bg-soft-blue">
                            <i class="fa-solid fa-leaf"></i>
                        </div>
                        <span class="fw-bold">2. Manfaat Daur Ulang</span>
                    </button>
                </h2>
                <div id="detail2" class="accordion-collapse collapse" data-bs-parent="#accEdukasi">
                    <div class="accordion-body border-top">
                        <ul class="list-group list-group-flush small">
                            <li class="list-group-item border-0 px-0">🌱 <strong>Lingkungan Bersih:</strong> Mengurangi tumpukan sampah di TPA.</li>
                            <li class="list-group-item border-0 px-0">🌍 <strong>Lestarikan Alam:</strong> Mengurangi penebangan pohon untuk kertas.</li>
                            <li class="list-group-item border-0 px-0">⚡ <strong>Hemat Energi:</strong> Produksi dari bahan bekas jauh lebih irit listrik.</li>
                            <li class="list-group-item border-0 px-0">💰 <strong>Cuan Tambahan:</strong> Sampah plastikmu bernilai uang di Repo Sampah!</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card card-edu shadow-sm">
        <div class="accordion">
            <div class="accordion-item border-0">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed py-4" type="button" data-bs-toggle="collapse" data-bs-target="#detail3">
                        <div class="icon-box bg-soft-orange">
                            <i class="fa-solid fa-triangle-exclamation"></i>
                        </div>
                        <span class="fw-bold">3. Dampak Sampah</span>
                    </button>
                </h2>
                <div id="detail3" class="accordion-collapse collapse" data-bs-parent="#accEdukasi">
                    <div class="accordion-body border-top bg-light-subtle">
                        <p class="small mb-1">Jika dibiarkan, sampah akan menyebabkan:</p>
                        <div class="d-flex flex-wrap gap-2">
                            <span class="badge bg-danger-subtle text-danger p-2 px-3 rounded-pill">🌊 Banjir</span>
                            <span class="badge bg-danger-subtle text-danger p-2 px-3 rounded-pill">🦠 Penyakit</span>
                            <span class="badge bg-danger-subtle text-danger p-2 px-3 rounded-pill">🌡️ Global Warming</span>
                            <span class="badge bg-danger-subtle text-danger p-2 px-3 rounded-pill">🐟 Merusak Laut</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>