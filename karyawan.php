<?php

class Karyawan
{
    
    private $nama;
    private $jabatan;
    private $lamaKerja;
    private $jumlahAnak;

    
    public function __construct($nama, $jabatan, $lamaKerja, $jumlahAnak)
    {
        $this->nama = $nama;
        $this->jabatan = $jabatan;
        $this->lamaKerja = $lamaKerja;
        $this->jumlahAnak = $jumlahAnak;
    }

    
    public function getNama()
    {
        return $this->nama;
    }

    public function getJabatan()
    {
        return $this->jabatan;
    }

    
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
                return 4000000; 
        }
    }

   
    public function hitungTunjangan()
    {
        $tunjangan = 0;

        if ($this->lamaKerja >= 5) {
            $tunjangan += 500000;
        } elseif ($this->lamaKerja >= 2) {
            $tunjangan += 200000;
        }

        
        for ($i = 1; $i <= $this->jumlahAnak && $i <= 3; $i++) {
            $tunjangan += 250000;
        }

        return $tunjangan;
    }

    /
    public function hitungPotongan()
    {
        return $this->hitungGajiPokok() * 0.03;
    }

    
    public function hitungGajiBersih()
    {
        return $this->hitungGajiPokok() + $this->hitungTunjangan() - $this->hitungPotongan();
    }
}
