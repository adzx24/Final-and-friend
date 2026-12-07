<?php
// Eksperimen lanjutan 5: akses property private langsung (HARUS menghasilkan Error).
class Mahasiswa {
    private $nama = "Andi";
    private $nilai = 85;

    public function getNama() {
        return $this->nama;
    }

    public function getNilai() {
        return $this->nilai;
    }
}

$objek = new Mahasiswa();
echo "Nama : " . $objek->getNama();
echo "<br>";
echo "Nilai : " . $objek->getNilai();
echo "<br>";
echo $objek->nilai;
