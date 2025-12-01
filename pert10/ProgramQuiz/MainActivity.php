<?php
require_once "User.php";
require_once "Soal.php";
require_once "BankSoal.php";
require_once "GameController.php";

class MainActivity {
    private User $user;

    public function inputNamaUser(): void {
        echo "Masukkan nama kamu: ";
        $nama = trim(fgets(STDIN));
        $this->user = new User(rand(1, 999), $nama);
    }

    public function mulaiGame(): void {
        $bank = new BankSoal();
        
        // Contoh soal
        $bank->tambahSoal(new Soal(1, "Ibukota Indonesia?", ["A) Bandung", "B) Jakarta", "C) Bali"], "B"));
        $bank->tambahSoal(new Soal(2, "2 + 2 = ?", ["A) 3", "B) 4", "C) 5"], "B"));

        $controller = new GameController($bank);
        $controller->mulai();

        echo "\nHai {$this->user->getNama()}, selamat bermain!\n\n";

        for ($i = 0; $i < 3; $i++) {
            $soal = $controller->tampilkanSoal();

            echo "Pertanyaan: " . $soal->getPertanyaan() . "\n";
            foreach ($soal->getPilihan() as $p) {
                echo $p . "\n";
            }

            echo "Jawaban: ";
            $jawaban = trim(fgets(STDIN));

            $controller->prosesJawaban($jawaban);
            echo "\n";
        }

        $skorAkhir = $controller->selesai();
        $this->user->setSkorTerakhir($skorAkhir);

        echo "Permainan selesai!\n";
        echo "Skor kamu: {$skorAkhir}\n";
    }
}
