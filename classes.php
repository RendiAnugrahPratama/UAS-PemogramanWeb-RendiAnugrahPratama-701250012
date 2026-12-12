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