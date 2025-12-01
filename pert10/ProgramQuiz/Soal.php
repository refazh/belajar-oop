<?php
class Soal {
    private int $id;
    private string $pertanyaan;
    private array $pilihan;
    private string $jawabanBenar;

    public function __construct(int $id, string $pertanyaan, array $pilihan, string $jawabanBenar) {
        $this->id = $id;
        $this->pertanyaan = $pertanyaan;
        $this->pilihan = $pilihan;
        $this->jawabanBenar = $jawabanBenar;
    }

    public function getPertanyaan(): string {
        return $this->pertanyaan;
    }

    public function getPilihan(): array {
        return $this->pilihan;
    }

    public function getJawabanBenar(): string {
        return $this->jawabanBenar;
    }

    public function cekJawaban(string $jawaban): bool { //digunakan untuk GameController di prosesJawaban: jika true maka skor +1 jika false skor +0
        return strtolower($jawaban) == strtolower($this->jawabanBenar); //strtolower biar pengecekan jawaban tidak terpengaruhi oleh penulisan kapital
    }
}
