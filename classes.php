<?php
class Kendaraan {
    private string $plat;
    private string $jenis;
    private int $waktuMasuk;

    public function __construct(string $plat, string $jenis) {
        $this->plat = strtoupper($plat);
        $this->jenis = $jenis;
        $this->waktuMasuk = time();
    }
    public function getPlat(): string { return $this->plat; }
    public function getJenis(): string { return $this->jenis; }
    public function getWaktuMasuk(): int { return $this->waktuMasuk; }

    public function getDurasiJam(): int {
        $detik = time() - $this->waktuMasuk;
        return max(1, (int) ceil($detik / 3600));
    }
}
class Tarif {
    public static function perJam(string $jenis): int {
        switch ($jenis) {
            case 'Mobil Kecil': return 3000;
            case 'SUV':         return 5000;
            case 'Truk':        return 8000;
            default:            return 0;
        }
    }
    public static function hitung(Kendaraan $k): int {
        return self::perJam($k->getJenis()) * $k->getDurasiJam();
    }
}
class Parkir {
    private array $daftar = [];
    private int $kapasitas;

    public function __construct(int $kapasitas = 5) {
        $this->kapasitas = $kapasitas;
    }
    public function getKapasitas(): int { return $this->kapasitas; }
    public function getDaftar(): array { return $this->daftar; }
    public function isPenuh(): bool { return count($this->daftar) >= $this->kapasitas; }

    public function cari(string $plat): ?Kendaraan {
        foreach ($this->daftar as $k) {
            if ($k->getPlat() === strtoupper($plat)) return $k;
        }
        return null;
    }

    public function masuk(Kendaraan $k): string {
        if ($this->isPenuh()) return "Parkir penuh!";
        if ($this->cari($k->getPlat()) !== null) return "Plat sudah terdaftar!";
        $this->daftar[] = $k;
        return "Kendaraan " . $k->getPlat() . " berhasil masuk.";
    }

    public function keluar(string $plat): string {
        foreach ($this->daftar as $i => $k) {
            if ($k->getPlat() === strtoupper($plat)) {
                $biaya = Tarif::hitung($k);
                $durasi = $k->getDurasiJam();
                unset($this->daftar[$i]);
                $this->daftar = array_values($this->daftar);
                return "Struk: {$k->getPlat()} ({$k->getJenis()}), "
                     . "$durasi jam, total Rp " . number_format($biaya, 0, ',', '.');
            }
        }
        return "Plat tidak ditemukan!";
    }
}