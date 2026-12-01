<?php
// Superclass
class User
{
    public $namaPengguna;
    public $jabatan;

    public function __construct($namaPengguna, $jabatan)
    {
        $this->namaPengguna = $namaPengguna;
        $this->jabatan = $jabatan;
    }

    public function tampilkanData()
    {
        echo "<h3>Selamat datang, " . htmlspecialchars($this->namaPengguna) . "!</h3>";
        echo "<p>Status akun: " . $this->jabatan . "</p>";
    }
}

// Subclass
class Mahasiswa extends User
{
    public function __construct($namaPengguna)
    {
        parent::__construct($namaPengguna, "Mahasiswa");
    }
}

// Subclass
class Dosen extends User
{
    public function __construct($namaPengguna)
    {
        parent::__construct($namaPengguna, "Dosen");
    }
}

class AuthService
{
    private $data = [
        ["nama1kelompok45", "12345", "Mahasiswa"],
        ["nama2kelompok45", "67890", "Dosen"],
    ];
    private $username;
    private $password;
    private $peran;

    public function __construct($username, $password)
    {
        $this->username = $username;
        $this->password = $password;
    }

    private function verifikasiAkun()
    {
        foreach ($this->data as $akun) {
            if ($akun[0] === $this->username && $akun[1] === $this->password) {
                $this->peran = $akun[2];
                return true;
            }
        }
        return false;
    }

    public function login()
    {
        if ($this->verifikasiAkun()) {
            if ($this->peran === "Mahasiswa") {
                $m = new Mahasiswa($this->username);
                $m->tampilkanData();
            } else {
                $d = new Dosen($this->username);
                $d->tampilkanData();
            }
        } else {
            echo "<h3>Login gagal! Username atau password salah.</h3>";
        }
    }
}
