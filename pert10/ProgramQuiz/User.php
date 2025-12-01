<?php
class User {
    private int $id;
    private string $nama;
    private int $skorTerakhir = 0;

    public function __construct(int $id, string $nama) {
        $this->id = $id;
        $this->nama = $nama;
    }

    public function getId(): int {
        return $this->id;
    }

    public function getNama(): string {
        return $this->nama;
    }

    public function getSkorTerakhir(): int {
        return $this->skorTerakhir;
    }

    public function setSkorTerakhir(int $skor): void {
        $this->skorTerakhir = $skor;
    }
}
