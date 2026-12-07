<?php
// Eksperimen lanjutan 1: method berjalan() dihapus dari class Mobil.
class Kendaraan {
    public function berjalan() {
        echo "Kendaraan sedang berjalan";
    }
}

class Mobil extends Kendaraan {
}

$objek = new Mobil();
$objek->berjalan();
