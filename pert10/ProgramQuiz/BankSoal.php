<?php
class BankSoal {
    private array $daftarSoal = [];

    public function tambahSoal(Soal $soal): void {
        $this->daftarSoal[] = $soal;
    }

    public function getSoalAcak(): Soal {
        return $this->daftarSoal[array_rand($this->daftarSoal)];
    }

    public function getSemuaSoal(): array {
        return $this->daftarSoal;
    }
}
