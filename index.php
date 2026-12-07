<?php
session_start();
$nama_cookie = $_COOKIE['nama'] ?? '';
?>

<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <title>Borang Permohonan Cuti</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5 mb-5">

    <div class="card shadow-lg border-0">
        <div class="card-header bg-primary text-white text-center p-4">
            <h2>BORANG PERMOHONAN CUTI</h2>
            <p class="mb-0">Permohonan Cuti Pelajar</p>
        </div>

        <div class="card-body p-4">

            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success">
                    Permohonan cuti berjaya dihantar!
                </div>
            <?php endif; ?>

            <form action="proses.php" method="POST">

                <div class="mb-3">
                    <label class="form-label">Nama Penuh</label>
                    <input type="text" name="nama"
                    class="form-control"
                    value="<?php echo htmlspecialchars($nama_cookie); ?>"
                    required>
                </div>

                <div class="mb-3">
                    <label class="form-label">No. Matrik</label>
                    <input type="text" name="matrik"
                    class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Program / Kelas</label>
                    <input type="text" name="program"
                    class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jenis Cuti</label>
                    <select name="jenis_cuti" class="form-select" required>
                        <option value="">-- Pilih Jenis Cuti --</option>
                        <option value="Cuti Sakit">Cuti Sakit</option>
                        <option value="Cuti Kecemasan">Cuti Kecemasan</option>
                        <option value="Cuti Urusan Keluarga">Cuti Urusan Keluarga</option>
                        <option value="Lain-lain">Lain-lain</option>
                    </select>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tarikh Mula Cuti</label>
                        <input type="date" name="tarikh_mula"
                        class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tarikh Akhir Cuti</label>
                        <input type="date" name="tarikh_akhir"
                        class="form-control" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Sebab Permohonan</label>
                    <textarea name="sebab" class="form-control"
                    rows="4" required></textarea>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-primary btn-lg">
                        Hantar Permohonan
                    </button>
                </div>

            </form>

            <div class="text-center mt-3">
                <a href="senarai.php">Lihat Senarai Permohonan</a>
            </div>

        </div>
    </div>
</div>

</body>
</html>
