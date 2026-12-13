<?php
// Nama tabel dan kolom berasal dari daftar tetap, bukan input pengguna.
class Resource {
    private array $fields;
    public function __construct(private PDO $db, private string $table) {
        $allowed = [
            'buku' => ['judul', 'penulis', 'tahun'],
            'anggota' => ['nama', 'email'],
            'peminjaman' => ['buku_id', 'anggota_id', 'tgl_pinjam']
        ];
        if (!isset($allowed[$table])) throw new InvalidArgumentException('Resource tidak valid');
        $this->fields = $allowed[$table];
    }
    public function semua(): array {
        return $this->db->query("SELECT * FROM {$this->table} ORDER BY id")->fetchAll();
    }
    public function cari(int $id) {
        $st = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = ?");
        $st->execute([$id]);
        return $st->fetch();
    }
    public function tambah(array $d): int {
        $cols = implode(',', $this->fields);
        $marks = implode(',', array_fill(0, count($this->fields), '?'));
        $st = $this->db->prepare("INSERT INTO {$this->table} ($cols) VALUES ($marks)");
        $st->execute(array_map(fn($f) => $d[$f], $this->fields));
        return (int)$this->db->lastInsertId();
    }
    public function ubah(int $id, array $d): bool {
        $cols = implode(',', array_map(fn($f) => "$f=?", $this->fields));
        $values = array_map(fn($f) => $d[$f], $this->fields);
        $values[] = $id;
        $st = $this->db->prepare("UPDATE {$this->table} SET $cols WHERE id=?");
        return $st->execute($values);
    }
    public function hapus(int $id): bool {
        $st = $this->db->prepare("DELETE FROM {$this->table} WHERE id=?");
        return $st->execute([$id]);
    }
    public function riwayat(int $anggotaId): array {
        $st = $this->db->prepare(
            "SELECT p.id, a.nama, b.judul, p.tgl_pinjam
             FROM peminjaman p
             JOIN anggota a ON p.anggota_id=a.id
             JOIN buku b ON p.buku_id=b.id
             WHERE p.anggota_id=? ORDER BY p.id");
        $st->execute([$anggotaId]);
        return $st->fetchAll();
    }
}

