<?php

class TiketBioskop {
    // Property dengan Encapsulation (private)
    private $nama;
    private $film;
    private $studio;
    private $hari;
    private $jumlah;

    // Constructor untuk mengisi property saat object dibuat
    public function __construct($nama, $film, $studio, $hari, $jumlah) {
        $this->nama   = trim($nama);
        $this->film   = $film;
        $this->studio = $studio;
        $this->hari   = $hari;
        $this->jumlah = (int) $jumlah;
    }

    // Method 1: Validasi input (Logika if ke-1 & ke-2)
    public function validasi() {
        if (empty($this->nama)) {
            return "Nama pembeli tidak boleh kosong!";
        }
        if ($this->jumlah < 1 || $this->jumlah > 10) {
            return "Jumlah tiket harus antara 1 sampai 10!";
        }
        return "";
    }

    // Method 2: Harga satuan (Logika switch-case + if weekend)
    public function hitungHargaSatuan() {
        switch ($this->studio) {
            case 'Reguler':
                $harga = 40000;
                break;
            case 'Premiere':
                $harga = 75000;
                break;
            case 'IMAX':
                $harga = 90000;
                break;
            default:
                $harga = 40000;
        }

        // Tambahan biaya jika Weekend (Logika if ke-3)
        if ($this->hari === 'Weekend') {
            $harga += 10000;
        }

        return $harga;
    }

    // Method 3: Hitung diskon 10% jika beli >= 5 tiket (Logika if ke-4)
    public function hitungDiskon() {
        $subtotal = $this->hitungHargaSatuan() * $this->jumlah;
        if ($this->jumlah >= 5) {
            return $subtotal * 0.10;
        }
        return 0;
    }

    // Method 4: Total bayar akhir
    public function hitungTotalBayar() {
        $subtotal = $this->hitungHargaSatuan() * $this->jumlah;
        return $subtotal - $this->hitungDiskon();
    }

    // Method 5: Generate nomor kursi dengan perulangan FOR
    public function generateKursi() {
        $daftarKursi = [];
        for ($i = 1; $i <= $this->jumlah; $i++) {
            $daftarKursi[] = "A" . $i;
        }
        return implode(", ", $daftarKursi);
    }

    // Method 6 (Getter): Mengambil seluruh data tiket yang bersifat private
    public function getDataTiket() {
        return [
            'nama'         => $this->nama,
            'film'         => $this->film,
            'studio'       => $this->studio,
            'hari'         => $this->hari,
            'jumlah'       => $this->jumlah,
            'kursi'        => $this->generateKursi(),
            'harga_satuan' => $this->hitungHargaSatuan(),
            'diskon'       => $this->hitungDiskon(),
            'total'        => $this->hitungTotalBayar()
        ];
    }
}