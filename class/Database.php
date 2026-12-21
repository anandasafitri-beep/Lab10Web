<?php
class Database
{
    protected $conn;

    public function __construct()
    {
        require __DIR__ . '/../config.php';
        // PHP 8.1+ melempar exception saat mysqli gagal
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        try {
            $this->conn = new mysqli(
                $config["host"], $config["username"],
                $config["password"], $config["db_name"]
            );
            $this->conn->set_charset("utf8mb4");
        } catch (mysqli_sql_exception $e) {
            error_log($e->getMessage());
            throw new RuntimeException("Koneksi database gagal.");
        }
    }

    public function query($sql)
    {
        return $this->conn->query($sql);
    }

    /** Menjalankan prepared statement. $types contoh: "ssi" */
    private function run($sql, $types = "", array $params = [])
    {
        $stmt = $this->conn->prepare($sql);
        if ($types !== "") {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        return $stmt;
    }

    private function all($sql, $types = "", array $params = [])
    {
        return $this->run($sql, $types, $params)->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    private function one($sql, $types, array $params)
    {
        return $this->all($sql, $types, $params)[0] ?? null;
    }

    /* ---------- users ---------- */
    public function getAllUsers()
    {
        return $this->all("SELECT id, nama, email FROM users ORDER BY id");
    }

    public function getUser($id)
    {
        return $this->one("SELECT id, nama, email FROM users WHERE id = ?", "i", [$id]);
    }

    public function insertUser($nama, $email)
    {
        $this->run("INSERT INTO users (nama, email) VALUES (?, ?)", "ss", [$nama, $email]);
        return true;
    }

    public function updateUser($id, $nama, $email)
    {
        $this->run("UPDATE users SET nama = ?, email = ? WHERE id = ?", "ssi", [$nama, $email, $id]);
        return true;
    }

    /** true hanya jika ada baris yang benar-benar terhapus */
    public function deleteUser($id)
    {
        return $this->run("DELETE FROM users WHERE id = ?", "i", [$id])->affected_rows > 0;
    }

    /* ---------- autentikasi (Praktikum 11) ---------- */

    /** Mengambil satu user (termasuk hash) berdasarkan email; null bila tidak ada */
    public function findUserByEmail($email)
    {
        return $this->one(
            "SELECT id, nama, email, password_hash, role FROM users WHERE email = ? LIMIT 1",
            "s", [$email]
        );
    }

    /** Role selalu 'user'. Admin hanya bisa diatur lewat phpMyAdmin/SQL. */
    public function registerUser($nama, $email, $passwordHash)
    {
        $role = "user";
        $this->run(
            "INSERT INTO users (nama, email, password_hash, role) VALUES (?, ?, ?, ?)",
            "ssss", [$nama, $email, $passwordHash, $role]
        );
        return true;
    }

    /** Daftar user beserta role untuk halaman admin (tanpa password_hash) */
    public function getAllUsersWithRole()
    {
        return $this->all("SELECT id, nama, email, role FROM users ORDER BY id");
    }

    /* ---------- kategori ---------- */
    public function getAllKategori()
    {
        return $this->all(
            "SELECT k.id, k.nama, COUNT(a.id) AS jumlah
             FROM kategori k LEFT JOIN artikel a ON a.kategori_id = k.id
             GROUP BY k.id, k.nama ORDER BY k.id"
        );
    }

    public function getKategori($id)
    {
        return $this->one("SELECT id, nama FROM kategori WHERE id = ?", "i", [$id]);
    }

    public function insertKategori($nama)
    {
        $this->run("INSERT INTO kategori (nama) VALUES (?)", "s", [$nama]);
        return true;
    }

    public function updateKategori($id, $nama)
    {
        $this->run("UPDATE kategori SET nama = ? WHERE id = ?", "si", [$nama, $id]);
        return true;
    }

    public function deleteKategori($id)
    {
        return $this->run("DELETE FROM kategori WHERE id = ?", "i", [$id])->affected_rows > 0;
    }

    /* ---------- artikel ---------- */
    public function getAllArtikel()
    {
        return $this->all(
            "SELECT a.id, a.judul, a.status, a.tag, k.nama AS kategori
             FROM artikel a JOIN kategori k ON k.id = a.kategori_id ORDER BY a.id"
        );
    }

    public function getArtikel($id)
    {
        return $this->one(
            "SELECT id, judul, kategori_id, status, tag, isi FROM artikel WHERE id = ?", "i", [$id]
        );
    }

    public function insertArtikel($judul, $kategoriId, $status, $tag, $isi)
    {
        $this->run(
            "INSERT INTO artikel (judul, kategori_id, status, tag, isi) VALUES (?, ?, ?, ?, ?)",
            "sisss", [$judul, $kategoriId, $status, $tag, $isi]
        );
        return true;
    }

    public function updateArtikel($id, $judul, $kategoriId, $status, $tag, $isi)
    {
        $this->run(
            "UPDATE artikel SET judul = ?, kategori_id = ?, status = ?, tag = ?, isi = ? WHERE id = ?",
            "sisssi", [$judul, $kategoriId, $status, $tag, $isi, $id]
        );
        return true;
    }

    public function deleteArtikel($id)
    {
        return $this->run("DELETE FROM artikel WHERE id = ?", "i", [$id])->affected_rows > 0;
    }

    /* ---------- API artikel (Praktikum 12) ---------- */

    /** Daftar artikel lengkap (termasuk isi) untuk respons JSON, terbaru lebih dulu */
    public function getArtikelApi()
    {
        return $this->all(
            "SELECT a.id, a.judul, a.isi, a.kategori_id, k.nama AS kategori,
                    a.status, a.tag, a.dibuat_pada
             FROM artikel a JOIN kategori k ON k.id = a.kategori_id
             ORDER BY a.id DESC"
        );
    }

    /** Satu artikel lengkap untuk GET api/artikel.php?id=... */
    public function getArtikelApiById($id)
    {
        return $this->one(
            "SELECT a.id, a.judul, a.isi, a.kategori_id, k.nama AS kategori,
                    a.status, a.tag, a.dibuat_pada
             FROM artikel a JOIN kategori k ON k.id = a.kategori_id
             WHERE a.id = ?",
            "i", [$id]
        );
    }

    /** Menyimpan artikel baru dan mengembalikan id barunya */
    public function createArtikel($judul, $kategoriId, $status, $tag, $isi)
    {
        return (int)$this->run(
            "INSERT INTO artikel (judul, kategori_id, status, tag, isi) VALUES (?, ?, ?, ?, ?)",
            "sisss", [$judul, $kategoriId, $status, $tag, $isi]
        )->insert_id;
    }

    /* ---------- pagination & pencarian AJAX (Praktikum 13) ---------- */
    /** %, _ dan \ diperlakukan sebagai karakter biasa, bukan wildcard LIKE */
    private function polaLike($keyword)
    {
        return "%" . addcslashes($keyword, "%_\\") . "%";
    }

    public function hitungArtikel($keyword)
    {
        $like = $this->polaLike($keyword);
        return (int)$this->one("SELECT COUNT(*) AS total FROM artikel WHERE judul LIKE ?", "s", [$like])["total"];
    }

    public function cariArtikel($keyword, $limit, $offset)
    {
        $like = $this->polaLike($keyword);
        return $this->all(
            "SELECT a.id, a.judul, a.isi, a.status, a.tag, k.nama AS kategori
             FROM artikel a JOIN kategori k ON k.id = a.kategori_id
             WHERE a.judul LIKE ? ORDER BY a.id DESC LIMIT ? OFFSET ?",
            "sii", [$like, $limit, $offset]
        );
    }

    public function close()
    {
        $this->conn->close();
    }
}
