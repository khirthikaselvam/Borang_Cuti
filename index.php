
<?php
session_start();
include 'db.php';

$nama_cookie = $_COOKIE['nama'] ?? '';
$show = $_GET['show'] ?? '';
?>

<!DOCTYPE html>
<html lang="ms">

<head>
    <meta charset="UTF-8">
    <title>Borang Permohonan Cuti</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet">

    <style>
        body {
            background-color: #f4f4f4;
        }

        .header {
            background-color: #0d6efd;
            color: white;
            padding: 35px 20px;
            text-align: center;
            position: relative;
        }

        .top-links {
            position: absolute;
            top: 20px;
            right: 25px;
        }

        .top-links a {
            color: white;
            text-decoration: none;
            font-weight: bold;
            margin-left: 8px;
        }

        .top-links a:hover {
            text-decoration: underline;
            color: yellow;
        }
    </style>
</head>

<body>

<div class="container mt-5 mb-5">

    <div class="card shadow border-0">

        <!-- HEADER WITH THREE LINKS -->

        <div class="header">

            <div class="top-links">

                <a href="index.php?show=session">[ Session ]</a>

                <a href="index.php?show=cookies">[ Cookies ]</a>

                <a href="index.php?show=mysql">[ MySQL ]</a>

            </div>

            <h2 class="mt-4">BORANG PERMOHONAN CUTI</h2>

            <p>Permohonan Cuti Pelajar</p>

        </div>


        <div class="card-body p-4">

            <!-- SESSION -->

            <?php if ($show == "session"): ?>

                <div class="alert alert-primary">

                    <h5>Session Information</h5>

                    Nama:
                    <?= htmlspecialchars($_SESSION['nama'] ?? 'No session data') ?>

                    <br>

                    No. Matrik:
                    <?= htmlspecialchars($_SESSION['matrik'] ?? 'No session data') ?>

                </div>

            <?php endif; ?>


            <!-- COOKIES -->

            <?php if ($show == "cookies"): ?>

                <div class="alert alert-success">

                    <h5>Cookies Information</h5>

                    Nama:
                    <?= htmlspecialchars($nama_cookie ?: 'No cookie data') ?>

                    <br>

                    Cookies expire after 7 days.

                </div>

            <?php endif; ?>


            <!-- MYSQL -->

            <?php if ($show == "mysql"): ?>

                <div class="alert alert-info">

                    <h5>MySQL - Saved Applications</h5>

                    <?php

                    $result = $conn->query(
                        "SELECT * FROM permohonan_cuti ORDER BY id DESC"
                    );

                    ?>

                    <div class="table-responsive">

                        <table class="table table-bordered table-striped">

                            <tr class="table-primary">
                                <th>ID</th>
                                <th>Nama</th>
                                <th>No. Matrik</th>
                                <th>Jenis Cuti</th>
                            </tr>

                            <?php while ($row = $result->fetch_assoc()): ?>

                            <tr>

                                <td><?= htmlspecialchars($row['id']) ?></td>

                                <td><?= htmlspecialchars($row['nama']) ?></td>

                                <td><?= htmlspecialchars($row['matrik']) ?></td>

                                <td><?= htmlspecialchars($row['jenis_cuti']) ?></td>

                            </tr>

                            <?php endwhile; ?>

                        </table>

                    </div>

                </div>

            <?php endif; ?>


            <!-- SUCCESS MESSAGE -->

            <?php if (isset($_GET['success'])): ?>

                <div class="alert alert-success">

                    Permohonan cuti berjaya dihantar!

                </div>

            <?php endif; ?>


            <!-- APPLICATION FORM -->

            <form action="proses.php" method="POST">

                <div class="mb-3">

                    <label class="form-label">Nama Penuh</label>

                    <input type="text"
                    name="nama"
                    class="form-control"
                    value="<?= htmlspecialchars($nama_cookie) ?>"
                    required>

                </div>


                <div class="mb-3">

                    <label class="form-label">No. Matrik</label>

                    <input type="text"
                    name="matrik"
                    class="form-control"
                    required>

                </div>


                <div class="mb-3">

                    <label class="form-label">Program / Kelas</label>

                    <input type="text"
                    name="program"
                    class="form-control"
                    required>

                </div>


                <div class="mb-3">

                    <label class="form-label">Jenis Cuti</label>

                    <select name="jenis_cuti"
                    class="form-select" required>

                        <option value="">-- Pilih Jenis Cuti --</option>

                        <option value="Cuti Sakit">Cuti Sakit</option>

                        <option value="Cuti Kecemasan">Cuti Kecemasan</option>

                        <option value="Cuti Urusan Keluarga">
                            Cuti Urusan Keluarga
                        </option>

                        <option value="Lain-lain">Lain-lain</option>

                    </select>

                </div>


                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label class="form-label">Tarikh Mula Cuti</label>

                        <input type="date"
                        name="tarikh_mula"
                        class="form-control"
                        required>

                    </div>


                    <div class="col-md-6 mb-3">

                        <label class="form-label">Tarikh Akhir Cuti</label>

                        <input type="date"
                        name="tarikh_akhir"
                        class="form-control"
                        required>

                    </div>

                </div>


                <div class="mb-3">

                    <label class="form-label">Sebab Permohonan</label>

                    <textarea name="sebab"
                    class="form-control"
                    rows="4"
                    required></textarea>

                </div>


                <div class="d-grid">

                    <button type="submit"
                    class="btn btn-primary btn-lg">

                        Hantar Permohonan

                    </button>

                </div>

            </form>


            <div class="text-center mt-3">

                <a href="senarai.php">

                    Lihat Senarai Permohonan

                </a>

            </div>

        </div>

    </div>

</div>

</body>
</html>
