<?php
class Produk
{
    private string $kode;
    private string $nama;
    private int $harga = 0;
    private int $stok = 0;

    public function __construct(string $kode, string $nama, int $harga, int $stok)
    {
        $this->kode = $kode;
        $this->nama = $nama;
        $this->ubahHarga($harga);
        $this->tambahStok($stok);
    }

    public function ubahHarga(int $hargaBaru): bool
    {
        if ($hargaBaru < 0) {
            return false;
        }
        $this->harga = $hargaBaru;
        return true;
    }

    public function tambahStok(int $jumlah): bool
    {
        if ($jumlah < 0) {
            return false;
        }
        $this->stok += $jumlah;
        return true;
    }

    public function tampilkanInfo(): void
    {
        echo "<tr><td>" . htmlspecialchars($this->kode) . "</td>"
            . "<td>" . htmlspecialchars($this->nama) . "</td>"
            . "<td>Rp " . number_format($this->harga, 0, ',', '.') . "</td>"
            . "<td>" . $this->stok . "</td></tr>";
    }
}
