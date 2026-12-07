<?php
// Eksperimen lanjutan 6: class Dosen mengakses property private langsung
// (HARUS menghasilkan Error karena PHP tidak memiliki friend).
class Mahasiswa {
    private $nama;
    private $nilai;

    public function __construct($nama, $nilai) {
        $this->nama = $nama;
        $this->nilai = $nilai;
    }

    public function getNama() {
        return $this->nama;
    }

    public function getNilai() {
        return $this->nilai;
    }
}

class Dosen {
    public function tampilkanNilai(Mahasiswa $mhs) {
        echo "Nama : " . $mhs->getNama();
        echo "<br>";
        echo "Nilai : " . $mhs->nilai;
    }
}

$mahasiswa = new Mahasiswa("Andi", 90);
$dosen = new Dosen();
$dosen->tampilkanNilai($mahasiswa);
