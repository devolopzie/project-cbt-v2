# Konversi Eloquent ORM ke Raw SQL (5 Proses — Rubrik SAS PPLG)

Dokumen ini merangkum **5 proses query nyata** dari proyek **Sistem Helpdesk AI Terpadu Sekolah (Multi-Divisi)** lengkap dengan konversi **Eloquent ORM → Raw SQL (SQLite)** menggunakan **Parameter Binding (`?`)** untuk mencegah SQL Injection.

---

## Proses 1: Query Tanpa Relasi (`Warga` — CRUD Master Data Warga)
**Sumber Kode:** `app/Http/Controllers/Admin/WargaController.php`

### Eloquent ORM
```php
$wargas = Warga::where('posisi', 'Siswa')
    ->whereNull('deleted_at')
    ->orderByDesc('created_at')
    ->get();
```

### Raw SQL (Parameter Binding `?`)
```sql
SELECT id, nomor_induk, nama_lengkap, posisi, phone_number, telegram_chat_id, created_at
FROM wargas
WHERE posisi = ?
  AND deleted_at IS NULL
ORDER BY created_at DESC;
```
- **Bindings:** `['Siswa']`

---

## Proses 2: Query Relasi 1:N (`Ticket` + `Department` + `User` dengan RBAC `forAdmin`)
**Sumber Kode:** `app/Models/Ticket.php` (`scopeForAdmin`) & `app/Http/Controllers/AdminDashboardController.php`

### Eloquent ORM
```php
$tickets = Ticket::forAdmin($user)
    ->with(['department', 'user'])
    ->where('status', 'proses')
    ->orderByDesc('created_at')
    ->get();
```

### Raw SQL (Parameter Binding `?`)
```sql
SELECT
    t.id,
    t.kategori,
    t.ruangan,
    t.prioritas,
    t.status,
    t.petugas,
    t.source_channel,
    d.code AS department_code,
    d.name AS department_name,
    u.name AS pelapor_name
FROM tickets t
INNER JOIN departments d ON d.id = t.department_id
INNER JOIN users u ON u.id = t.user_id
WHERE t.department_id = ?
  AND t.status = ?
ORDER BY t.created_at DESC;
```
- **Bindings:** `[$user->department_id, 'proses']`

---

## Proses 3: Query Relasi 1:1 & Hierarki Self-Referencing (`TicketSarprasDetail` + `Location` + `SchoolAsset`)
**Sumber Kode:** `app/Models/TicketSarprasDetail.php`, `app/Models/Location.php`, `app/Http/Controllers/Admin/TiketController.php`

### Eloquent ORM
```php
$details = TicketSarprasDetail::with(['ticket', 'location.parent.parent', 'schoolAsset'])
    ->where('tingkat_kerusakan', 'sedang')
    ->get();
```

### Raw SQL (Parameter Binding `?`)
```sql
SELECT
    t.id AS ticket_id,
    t.masalah_baku,
    d.nama_aset,
    d.tingkat_kerusakan,
    a.asset_code,
    a.name AS master_asset_name,
    ruangan.name AS nama_ruangan,
    lantai.name AS nama_lantai,
    gedung.name AS nama_gedung
FROM ticket_sarpras_details d
INNER JOIN tickets t ON t.id = d.ticket_id
LEFT JOIN school_assets a ON a.id = d.school_asset_id
LEFT JOIN locations ruangan ON ruangan.id = d.location_id
LEFT JOIN locations lantai ON lantai.id = ruangan.parent_id
LEFT JOIN locations gedung ON gedung.id = lantai.parent_id
WHERE d.tingkat_kerusakan = ?;
```
- **Bindings:** `['sedang']`

---

## Proses 4: Transaksi (`DB::transaction`) & Database Trigger (`CREATE TRIGGER`)
**Sumber Kode:** `app/Http/Controllers/AdminDashboardController.php` (`updateStatus`, `transferDepartment`) & `database/migrations/2026_11_29_000008_create_ticket_resolved_trigger.php`

### Eloquent ORM (`DB::transaction`)
```php
DB::transaction(function () use ($ticket, $user) {
    $ticket->update([
        'status' => 'selesai',
        'assigned_to' => $user->id,
    ]);

    TicketHistory::create([
        'ticket_id' => $ticket->id,
        'action_by' => $user->id,
        'action' => 'status_updated',
        'notes' => 'Tiket diselesaikan melalui panel admin.',
    ]);
});
```

### Raw SQL Transaction + Database Trigger (Parameter Binding `?`)
```sql
-- 1. Database Trigger (didefinisikan di migration)
CREATE TRIGGER trg_tickets_after_selesai
AFTER UPDATE OF status ON tickets
WHEN NEW.status = 'selesai' AND OLD.status <> 'selesai'
BEGIN
    UPDATE tickets
    SET resolved_at = COALESCE(resolved_at, CURRENT_TIMESTAMP)
    WHERE id = NEW.id;

    UPDATE ticket_lost_found_details
    SET claim_status = 'claimed',
        claimed_at = COALESCE(claimed_at, CURRENT_TIMESTAMP),
        updated_at = CURRENT_TIMESTAMP
    WHERE ticket_id = NEW.id AND claim_status <> 'claimed';

    INSERT INTO ticket_histories (ticket_id, action_by, action, notes, created_at, updated_at)
    VALUES (
        NEW.id,
        COALESCE(NEW.assigned_to, NEW.user_id),
        'status_resolved_trigger',
        'Status tiket otomatis ditandai selesai oleh Database Trigger.',
        CURRENT_TIMESTAMP,
        CURRENT_TIMESTAMP
    );
END;

-- 2. Eksekusi Transaksi dengan Parameter Binding
BEGIN TRANSACTION;

UPDATE tickets
SET status = ?, assigned_to = ?, updated_at = CURRENT_TIMESTAMP
WHERE id = ?;

INSERT INTO ticket_histories (ticket_id, action_by, action, notes, created_at, updated_at)
VALUES (?, ?, ?, ?, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP);

COMMIT;
```
- **Bindings (UPDATE):** `['selesai', $user->id, $ticket->id]`
- **Bindings (INSERT):** `[$ticket->id, $user->id, 'status_updated', 'Tiket diselesaikan melalui panel admin.']`

---

## Proses 5: Query Agregasi (`COUNT` + `GROUP BY` + `HAVING`)
**Sumber Kode:** `app/Http/Controllers/AdminDashboardController.php` (`statistik()`)

### Eloquent ORM
```php
$departmentStats = Department::query()
    ->leftJoin('tickets', 'departments.id', '=', 'tickets.department_id')
    ->select('departments.code', 'departments.name', DB::raw('COUNT(tickets.id) as total_tickets'))
    ->groupBy('departments.id', 'departments.code', 'departments.name')
    ->havingRaw('COUNT(tickets.id) >= ?', [1])
    ->orderByDesc('total_tickets')
    ->get();
```

### Raw SQL (Parameter Binding `?`)
```sql
SELECT
    departments.code,
    departments.name,
    COUNT(tickets.id) AS total_tickets
FROM departments
LEFT JOIN tickets ON departments.id = tickets.department_id
GROUP BY departments.id, departments.code, departments.name
HAVING COUNT(tickets.id) >= ?
ORDER BY total_tickets DESC;
```
- **Bindings:** `[1]`
