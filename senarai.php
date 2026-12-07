<?php

include 'db.php';

$result = $conn->query(
    "SELECT * FROM permohonan_cuti ORDER BY id DESC"
);

?>

<!DOCTYPE html>
<html lang="ms">

<head>
    <meta charset="UTF-8">
    <title>Senarai Permohonan Cuti</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <h2 class="text-center mb-4">
        Senarai Permohonan Cuti
    </h2>

    <div class="card shadow p-3">

        <div class="table-responsive">

            <table class="table table-bordered table-striped">

                <thead class="table-primary">

                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>No. Matrik</th>
                        <th>Program</th>
                        <th>Jenis Cuti</th>
                        <th>Tarikh Mula</th>
                        <th>Tarikh Akhir</th>
                        <th>Sebab</th>
                    </tr>

                </thead>

                <tbody>

                    <?php while ($row = $result->fetch_assoc()): ?>

                    <tr>

                        <td><?= htmlspecialchars($row['id']) ?></td>
                        <td><?= htmlspecialchars($row['nama']) ?></td>
                        <td><?= htmlspecialchars($row['matrik']) ?></td>
                        <td><?= htmlspecialchars($row['program']) ?></td>
                        <td><?= htmlspecialchars($row['jenis_cuti']) ?></td>
                        <td><?= htmlspecialchars($row['tarikh_mula']) ?></td>
                        <td><?= htmlspecialchars($row['tarikh_akhir']) ?></td>
                        <td><?= htmlspecialchars($row['sebab']) ?></td>

                    </tr>

                    <?php endwhile; ?>

                </tbody>

            </table>

        </div>

        <a href="index.php" class="btn btn-primary">
            Kembali ke Borang
        </a>

    </div>

</div>

</body>
</html>
