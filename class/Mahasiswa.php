<?php
class Mahasiswa
{
    private $nim;
    private $nama;
    private $programStudi;

    public function __construct($nim, $nama, $programStudi)
    {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->programStudi = $programStudi;
    }

    public function ubahProgramStudi($programStudiBaru)
    {
        $this->programStudi = $programStudiBaru;
    }

    public function tampilkanData()
    {
        echo "<tr><td>" . htmlspecialchars($this->nim) . "</td>"
            . "<td>" . htmlspecialchars($this->nama) . "</td>"
            . "<td>" . htmlspecialchars($this->programStudi) . "</td></tr>";
    }
}
