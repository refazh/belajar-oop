<?php
class GameController {
    private BankSoal $bankSoal;
    private int $skor = 0;
    private ?Soal $soalAktif = null;

    public function __construct(BankSoal $bankSoal) {
        $this->bankSoal = $bankSoal;
    }

    public function mulai(): void {
        $this->skor = 0;
    }

    public function tampilkanSoal(): Soal {
        $this->soalAktif = $this->bankSoal->getSoalAcak();
        return $this->soalAktif;
    }

    public function prosesJawaban(string $jawaban): void {
        if ($this->soalAktif && $this->soalAktif->cekJawaban($jawaban)) {
            $this->skor++;
        }
    }

    public function selesai(): int {
        return $this->skor;
    }
}
