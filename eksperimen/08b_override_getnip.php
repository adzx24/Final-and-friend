<?php
// Eksperimen lanjutan 8a: override final method getNip() (HARUS menghasilkan Fatal error).
class Pegawai {
    private $nip;
    private $nama;
    protected $gajiPokok = 5000000;

    public function __construct($nip, $nama) {
        $this->nip = $nip;
        $this->nama = $nama;
    }

    // NIP adalah identitas: dibaca lewat getter final, tanpa setter.
    final public function getNip() {
        return $this->nip;
    }

    public function getNama() {
        return $this->nama;
    }

    public function setNama($nama) {
        $this->nama = $nama;
    }

    public function jenis() {
        return "Pegawai";
    }

    public function hitungGaji() {
        return $this->gajiPokok;
    }
}

class PegawaiTetap extends Pegawai {
    private $tunjangan = 1000000;

    public function getNip() {
        return "XXXX";
    }

    public function jenis() {
        return "Tetap";
    }

    public function hitungGaji() {
        return parent::hitungGaji() + $this->tunjangan;
    }
}

class PegawaiKontrak extends Pegawai {
    public function jenis() {
        return "Kontrak";
    }

    public function hitungGaji() {
        return (int) ($this->gajiPokok * 0.8);
    }
}

final class LaporanPegawai {
    public function tampilkan(array $daftarPegawai) {
        echo "<table border='1' cellpadding='8' cellspacing='0'>";
        echo "<tr><th>NIP</th><th>Nama</th><th>Jenis</th><th>Gaji</th></tr>";
        foreach ($daftarPegawai as $pegawai) {
            $this->tampilkanBaris($pegawai);
        }
        echo "</table>";
    }

    private function tampilkanBaris(Pegawai $pegawai) {
        echo "<tr>";
        echo "<td>" . $pegawai->getNip() . "</td>";
        echo "<td>" . htmlspecialchars($pegawai->getNama()) . "</td>";
        echo "<td>" . $pegawai->jenis() . "</td>";
        echo "<td>Rp " . number_format($pegawai->hitungGaji(), 0, ',', '.') . "</td>";
        echo "</tr>";
    }
}

$daftarPegawai = [
    new PegawaiTetap("P001", "Andi"),
    new PegawaiKontrak("P002", "Siti"),
    new PegawaiTetap("P003", "Budi")
];

$laporan = new LaporanPegawai();
$laporan->tampilkan($daftarPegawai);
