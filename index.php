<?php
require_once "Karyawan.php";

function rupiah($angka)
{
    return 'Rp ' . number_format($angka, 0, ",", ".");
}

$daftarJabatan = ["Manager", "Supervisor", "Staff", "Operator"];
$nama = "";
$jabatan = "";
$lamaKerja = 0;
$jumlahAnak = 0;
$errors = [];     
$rincian = [];    
$hasil = null;    


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = trim($_POST["nama"] ?? "");
    $jabatan = $_POST["jabatan"] ?? "";
    $lamaKerja = $_POST["lama_kerja"] ?? 0;
    $jumlahAnak = $_POST["jumlah_anak"] ?? 0;

    
    if ($nama == "") {
        $errors[] = "Nama tidak boleh kosong.";
    }

    
    switch ($jabatan) {
        case "Manager":
        case "Supervisor":
        case "Staff":
        case "Operator":
            break;
        default:
            $errors[] = "Jabatan tidak valid.";
    }

    
    if (!is_numeric($lamaKerja) || $lamaKerja < 0 || $lamaKerja > 40) {
        $errors[] = "Lama kerja harus angka 0 sampai 40.";
    }

    
    if (!is_numeric($jumlahAnak) || $jumlahAnak < 0 || $jumlahAnak > 7) {
        $errors[] = "Jumlah anak harus angka 0 sampai 10.";
    }

    
    if (count($errors) == 0) {
        $hasil = new Karyawan($nama, $jabatan, (int) $lamaKerja, (int) $jumlahAnak);
        $rincian = [
            "Gaji Pokok" => $hasil->hitungGajiPokok(),
            "Tunjangan" => $hasil->hitungTunjangan(),
            "Potongan BPJS (3%)" => $hasil->hitungPotongan(),
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistem Penggajian Karyawan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container my-4">
    <h3 class="mb-4">Sistem Penggajian Karyawan</h3>
    <div class="row g-4">
        
        <div class="col-md-5">
            <div class="card shadow-sm">
                <div class="card-header fw-bold">Data Karyawan</div>
                <div class="card-body">
                    <form method="post">
                        <div class="mb-3">
                            <label class="form-label">Nama</label>
                            <input type="text" name="nama" class="form-control"
                                   value="<?= htmlspecialchars($nama) ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Jabatan</label>
                            <select name="jabatan" class="form-select">
                                <option value="">-- Pilih jabatan --</option>
                                <?php foreach ($daftarJabatan as $item): ?>
                                    <option value="<?= $item ?>" <?= $jabatan == $item ? "selected" : "" ?>>
                                        <?= $item ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Lama Kerja (tahun)</label>
                            <input type="number" name="lama_kerja" class="form-control"
                                   value="<?= htmlspecialchars((string) $lamaKerja) ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Jumlah Anak</label>
                            <input type="number" name="jumlah_anak" class="form-control"
                                   value="<?= htmlspecialchars((string) $jumlahAnak) ?>">
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Hitung Gaji</button>
                    </form>
                </div>
            </div>
        </div>

       
        <div class="col-md-7">
            <?php if (count($errors) > 0): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach ($errors as $error): ?>
                            <li><?= htmlspecialchars($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <?php if ($hasil !== null): ?>
                <div class="card shadow-sm">
                    <div class="card-header fw-bold">Slip Gaji</div>
                    <div class="card-body">
                        <p class="mb-1">Nama: <b><?= htmlspecialchars($hasil->getNama()) ?></b></p>
                        <p>Jabatan: <b><?= htmlspecialchars($hasil->getJabatan()) ?></b></p>
                        <table class="table table-bordered">
                            <?php foreach ($rincian as $label => $nilai): ?>
                                <tr>
                                    <td><?= htmlspecialchars($label) ?></td>
                                    <td class="text-end"><?= rupiah($nilai) ?></td>
                                </tr>
                            <?php endforeach; ?>
                            <tr class="table-primary fw-bold">
                                <td>Gaji Bersih</td>
                                <td class="text-end"><?= rupiah($hasil->hitungGajiBersih()) ?></td>
                            </tr>
                        </table>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
</body>
</html>
