<?php
// Eksperimen lanjutan 2: mewariskan final class (HARUS menghasilkan Fatal error).
final class Kendaraan {
    public function berjalan() {
        echo "Kendaraan sedang berjalan";
    }
}

class Mobil extends Kendaraan {
}

$objek = new Kendaraan();
$objek->berjalan();
