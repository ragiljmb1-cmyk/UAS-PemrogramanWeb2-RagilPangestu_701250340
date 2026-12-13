<?php

class Karyawan
{
    // Property (private encapsulation)
    private $nama;
    private $jabatan;
    private $lamaKerja;
    private $jumlahAnak;

    // Constructor: otomatis jalan saat object dibuat
    public function __construct($nama, $jabatan, $lamaKerja, $jumlahAnak)
    {
        $this->nama = $nama;
        $this->jabatan = $jabatan;
        $this->lamaKerja = $lamaKerja;
        $this->jumlahAnak = $jumlahAnak;
    }

    // Getter: untuk membaca property private
    public function getNama()
    {
        return $this->nama;
    }

    public function getJabatan()
    {
        return $this->jabatan;
    }

    // Method 1: gaji pokok menurut jabatan (switch-case)
    public function hitungGajiPokok()
    {
        switch ($this->jabatan) {
            case "Manager":
                return 10000000;
            case "Supervisor":
                return 7000000;
            case "Staff":
                return 5500000;
            default:
                return 4000000; // Operator
        }
    }

    // Method 2: tunjangan masa kerja (if) dan tunjangan anak (for)
    public function hitungTunjangan()
    {
        $tunjangan = 0;

        if ($this->lamaKerja >= 5) {
            $tunjangan += 500000;
        } elseif ($this->lamaKerja >= 2) {
            $tunjangan += 200000;
        }

        // Rp200.000 per anak, maksimal 3 anak
        for ($i = 1; $i <= $this->jumlahAnak && $i <= 3; $i++) {
            $tunjangan += 250000;
        }

        return $tunjangan;
    }

    // Method 3: potongan BPJS 3% dari gaji pokok
    public function hitungPotongan()
    {
        return $this->hitungGajiPokok() * 0.03;
    }

    // Method 4: gaji bersih
    public function hitungGajiBersih()
    {
        return $this->hitungGajiPokok() + $this->hitungTunjangan() - $this->hitungPotongan();
    }
}