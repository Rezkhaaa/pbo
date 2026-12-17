
<?php

// Memanggil file class Produk
require_once __DIR__ . '/Produk/ProdukInterface.php';
require_once __DIR__ . '/Produk/produk.php';
require_once __DIR__ . '/ProdukElektonik/produkElektronik.php';

// Menggunakan namespace dan class Produk
use Toko\Produk\Produk;
use Toko\Produk\ProdukInterface;
use Toko\ProdukElektronik\ProdukElektronik;

session_start();

if (!isset($_SESSION['produk'])) {
    $_SESSION['produk'] = [
        'P001' => [
            'kode' => 'P001',
            'nama' => 'Laptop Office',
            'harga' => 8500000,
            'stok' => 8,
            'jenis' => 'Elektronik',
            'garansi' => 2
        ],
        'P002' => [
            'kode' => 'P002',
            'nama' => 'Mouse Wireless',
            'harga' => 175000,
            'stok' => 24,
            'jenis' => 'Elektronik',
            'garansi' => 1
        ],
        'P003' => [
            'kode' => 'P003',
            'nama' => 'Buku Catatan',
            'harga' => 25000,
            'stok' => 40,
            'jenis' => 'Umum',
            'garansi' => 0
        ],
    ];
}

if (!isset($_SESSION['flash'])) {
    $_SESSION['flash'] = '';
}

$flash = $_SESSION['flash'];
$_SESSION['flash'] = '';

function h($v)
{
    return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
}

function money($v)
{
    return 'Rp' . number_format((float) $v, 0, ',', '.');
}

// Factory mengembalikan interface, bukan class konkret.
// Inilah salah satu penerapan polymorphism.
function buatProduk(array $data): ProdukInterface
{
    if ($data['jenis'] === 'Elektronik') {
        return new ProdukElektronik(
            $data['kode'],
            $data['nama'],
            $data['harga'],
            $data['stok'],
            $data['garansi']
        );
    }

    return new Produk(
        $data['kode'],
        $data['nama'],
        $data['harga'],
        $data['stok']
    );
}

function redirectHome()
{
    header('Location: index.php');
    exit;
}

// Proses CRUD
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $action = $_POST['action'] ?? '';

    // Tambah dan edit produk
    if ($action === 'save') {

        $kode = strtoupper(trim($_POST['kode'] ?? ''));
        $nama = trim($_POST['nama'] ?? '');
        $harga = filter_var($_POST['harga'] ?? null, FILTER_VALIDATE_FLOAT);
        $stok = filter_var($_POST['stok'] ?? null, FILTER_VALIDATE_INT);

        $jenis = ($_POST['jenis'] ?? 'Umum') === 'Elektronik'
            ? 'Elektronik'
            : 'Umum';

        $garansi = filter_var($_POST['garansi'] ?? 0, FILTER_VALIDATE_INT);
        $oldKode = strtoupper(trim($_POST['old_kode'] ?? ''));

        if (
            $kode === '' ||
            $nama === '' ||
            $harga === false ||
            $harga < 0 ||
            $stok === false ||
            $stok < 0 ||
            $garansi === false ||
            $garansi < 0
        ) {
            $_SESSION['flash'] = 'Periksa kembali input. Kode/nama wajib diisi dan angka tidak boleh negatif.';

        } elseif (!$oldKode && isset($_SESSION['produk'][$kode])) {

            $_SESSION['flash'] = 'Kode produk sudah digunakan. Gunakan kode lain.';

        } elseif (
            $oldKode &&
            $oldKode !== $kode &&
            isset($_SESSION['produk'][$kode])
        ) {

            $_SESSION['flash'] = 'Kode baru sudah dipakai produk lain.';

        } else {

            if ($oldKode && isset($_SESSION['produk'][$oldKode])) {
                unset($_SESSION['produk'][$oldKode]);
            }

            $_SESSION['produk'][$kode] = [
                'kode' => $kode,
                'nama' => $nama,
                'harga' => (float) $harga,
                'stok' => (int) $stok,
                'jenis' => $jenis,
                'garansi' => $jenis === 'Elektronik' ? (int) $garansi : 0
            ];

            $_SESSION['flash'] = $oldKode
                ? 'Produk berhasil diperbarui.'
                : 'Produk berhasil ditambahkan.';
        }

        redirectHome();
    }

    // Hapus produk
    if ($action === 'delete') {

        $kode = strtoupper(trim($_POST['kode'] ?? ''));

        unset($_SESSION['produk'][$kode]);

        $_SESSION['flash'] = 'Produk berhasil dihapus.';

        redirectHome();
    }
}

// Data edit
$edit = null;

if (isset($_GET['edit'])) {
    $edit = $_SESSION['produk'][strtoupper($_GET['edit'])] ?? null;
}

// Pencarian produk
$q = trim($_GET['q'] ?? '');

$rows = $_SESSION['produk'];

if ($q !== '') {
    $rows = array_filter($rows, function ($p) use ($q) {
        return stripos(
            $p['kode'] . ' ' . $p['nama'] . ' ' . $p['jenis'],
            $q
        ) !== false;
    });
}

// Statistik
$totalProduk = count($_SESSION['produk']);

$totalStok = array_sum(
    array_column($_SESSION['produk'], 'stok')
);

$totalNilai = 0;

foreach ($_SESSION['produk'] as $p) {
    $totalNilai += $p['harga'] * $p['stok'];
}


?>

<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Inventori • Polymorphism & Interface</title>

    <style>
        :root {
            --bg: #f4f6fb;
            --ink: #172033;
            --muted: #748096;
            --line: #e7ebf2;
            --purple: #635bff;
            --green: #18a979;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--bg);
            font: 15px/1.5 Inter, Segoe UI, Arial, sans-serif;
            color: var(--ink);
        }

        /* Layout */
        .layout {
            display: flex;
            min-height: 100vh;
        }

        .side {
            width: 235px;
            background: #171b2e;
            color: #fff;
            padding: 28px 20px;
            flex-shrink: 0;
        }

        .brand {
            font-size: 20px;
            font-weight: 800;
            margin-bottom: 36px;
        }

        .brand span {
            color: #9e9bff;
        }

        .nav {
            padding: 12px 14px;
            border-radius: 12px;
            background: #2b2e49;
            color: #fff;
        }

        .side small {
            display: block;
            color: #9299b5;
            margin: 30px 12px 10px;
        }

        .side p {
            color: #aeb4ca;
            font-size: 13px;
            margin: 22px 12px;
        }

        /* Main Content */
        main {
            flex: 1;
            padding: 34px;
            max-width: 1500px;
            margin: auto;
            width: 100%;
        }

        .top {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            align-items: center;
            margin-bottom: 26px;
        }

        .eyebrow {
            color: var(--purple);
            font-weight: 700;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1.3px;
        }

        h1 {
            margin: 4px 0;
            font-size: 28px;
        }

        .sub {
            color: var(--muted);
        }

        .pill {
            background: #e8e7ff;
            color: #5148dc;
            padding: 8px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
        }

        /* Statistics Cards */
        .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-bottom: 24px;
        }

        .card,
        .panel {
            background: white;
            border: 1px solid var(--line);
            border-radius: 17px;
            padding: 22px;
            box-shadow: 0 5px 18px #1b2a4a05;
        }

        .metric {
            color: var(--muted);
            font-size: 13px;
        }

        .value {
            font-size: 25px;
            font-weight: 800;
            margin-top: 6px;
        }

        /* Form and Table Layout */
        .content {
            display: grid;
            grid-template-columns: minmax(300px, 360px) minmax(0, 1fr);
            gap: 20px;
            align-items: start;
        }

        .panel h2 {
            font-size: 17px;
            margin: 0 0 4px;
        }

        .panel .desc {
            font-size: 13px;
            color: var(--muted);
            margin-bottom: 20px;
        }

        /* Form */
        label {
            display: block;
            font-size: 13px;
            font-weight: 650;
            margin: 13px 0 6px;
        }

        input,
        select {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid #dfe4ee;
            border-radius: 10px;
            font: inherit;
            background: #fff;
            outline: none;
        }

        input:focus,
        select:focus {
            border-color: var(--purple);
            box-shadow: 0 0 0 3px #635bff15;
        }

        .grid2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        /* Buttons */
        .btn {
            border: 0;
            border-radius: 10px;
            padding: 11px 15px;
            font-weight: 700;
            cursor: pointer;
            font: inherit;
        }

        .primary {
            background: var(--purple);
            color: white;
            width: 100%;
            margin-top: 18px;
        }

        .secondary {
            background: #f0f2f8;
            color: #35405a;
        }

        .cancel {
            display: block;
            text-align: center;
            margin-top: 10px;
            color: var(--muted);
            text-decoration: none;
            font-size: 13px;
        }

        /* Alert */
        .alert {
            padding: 12px 15px;
            border-radius: 12px;
            background: #e9fbf3;
            color: #08794f;
            margin-bottom: 18px;
        }

        /* Toolbar */
        .toolbar {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            align-items: center;
            margin: 16px 0;
        }

        .search {
            max-width: 260px;
        }

        .tablewrap {
            overflow: auto;
        }

        /* Table */
        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        th {
            text-align: left;
            color: #8a94a8;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            background: #fafbfe;
            padding: 13px 12px;
        }

        td {
            padding: 15px 12px;
            border-top: 1px solid var(--line);
            font-size: 13px;
        }

        tbody tr:hover {
            background: #fcfcff;
        }

        .product {
            font-weight: 700;
        }

        .code {
            font-size: 11px;
            color: #8992a5;
        }

        /* Badges */
        .badge {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            background: #e8f8f1;
            color: #13835d;
            font-size: 11px;
            font-weight: 700;
        }

        .badge.gray {
            background: #f0f2f6;
            color: #6f788a;
        }

        /* Actions */
        .actions {
            display: flex;
            gap: 7px;
        }

        .actions form {
            margin: 0;
        }

        .link {
            color: #5d55e9;
            text-decoration: none;
            font-weight: 700;
        }

        .del {
            background: #fff0f0;
            color: #cf4141;
            border: 0;
            border-radius: 8px;
            padding: 7px 9px;
            cursor: pointer;
        }

        .empty {
            text-align: center;
            color: var(--muted);
            padding: 35px;
        }

        /* Responsive */
        @media (max-width: 1050px) {
            .content {
                grid-template-columns: 1fr;
            }

            .cards {
                grid-template-columns: 1fr 1fr;
            }

            .side {
                width: 190px;
            }

            main {
                padding: 22px;
            }
        }

        @media (max-width: 700px) {
            .side {
                display: none;
            }

            main {
                padding: 16px;
            }

            .cards {
                grid-template-columns: 1fr;
            }

            .top {
                align-items: flex-start;
                flex-direction: column;
            }

            .toolbar {
                align-items: stretch;
                flex-direction: column;
            }

            .search {
                max-width: none;
            }
        }
    </style>
</head>

<body>

    <div class="layout">

        <aside class="side">
            <div class="brand">◈ toko<span>vita</span></div>

            <div class="nav">
                ▦ &nbsp; Dashboard Inventori
            </div>

            <small>WORKSPACE</small>

            <div class="nav" style="background:transparent;color:#aeb4ca">
                ▣ &nbsp; Produk
            </div>

            <p>
                Praktikum PBO<br>
                Konsep: Inheritance, Polymorphism & Interface
            </p>
        </aside>

        <main>

            <div class="top">
                <div>
                    <div class="eyebrow">Workspace / Inventory</div>
                    <h1>Manajemen Produk</h1>
                    <div class="sub">
                        Kelola katalog dan stok barang dalam satu tempat.
                    </div>
                </div>

                <span class="pill">PHP OOP · Polymorphism & Interface</span>
            </div>

            <?php if ($flash): ?>
                <div class="alert">
                    <?= h($flash) ?>
                </div>
            <?php endif; ?>

            <!-- Statistik -->
            <section class="cards">

                <div class="card">
                    <div class="metric">Total jenis produk</div>
                    <div class="value"><?= $totalProduk ?></div>
                </div>

                <div class="card">
                    <div class="metric">Total unit stok</div>
                    <div class="value">
                        <?= number_format($totalStok, 0, ',', '.') ?>
                    </div>
                </div>

                <div class="card">
                    <div class="metric">Nilai persediaan</div>
                    <div class="value" style="font-size:21px">
                        <?= money($totalNilai) ?>
                    </div>
                </div>

            </section>

            <section class="content">

                <!-- Form Produk -->
                <div class="panel">

                    <h2><?= $edit ? 'Edit Produk' : 'Tambah Produk' ?></h2>

                    <div class="desc">
                        Isi detail barang. Field bertanda * wajib diisi.
                    </div>

                    <form method="post">

                        <input type="hidden" name="action" value="save">

                        <input
                            type="hidden"
                            name="old_kode"
                            value="<?= h($edit['kode'] ?? '') ?>"
                        >

                        <label>Kode produk *</label>
                        <input
                            name="kode"
                            required
                            maxlength="20"
                            value="<?= h($edit['kode'] ?? '') ?>"
                            placeholder="Contoh: P004"
                        >

                        <label>Nama produk *</label>
                        <input
                            name="nama"
                            required
                            value="<?= h($edit['nama'] ?? '') ?>"
                            placeholder="Nama barang"
                        >

                        <div class="grid2">

                            <div>
                                <label>Harga (Rp) *</label>
                                <input
                                    type="number"
                                    name="harga"
                                    min="0"
                                    step="1"
                                    required
                                    value="<?= h($edit['harga'] ?? '') ?>"
                                    placeholder="0"
                                >
                            </div>

                            <div>
                                <label>Stok *</label>
                                <input
                                    type="number"
                                    name="stok"
                                    min="0"
                                    step="1"
                                    required
                                    value="<?= h($edit['stok'] ?? '') ?>"
                                    placeholder="0"
                                >
                            </div>

                        </div>

                        <label>Kategori class</label>

                        <select name="jenis" id="jenis">

                            <option
                                value="Umum"
                                <?= ($edit['jenis'] ?? 'Umum') === 'Umum' ? 'selected' : '' ?>
                            >
                                Produk umum (parent)
                            </option>

                            <option
                                value="Elektronik"
                                <?= ($edit['jenis'] ?? 'Umum') === 'Elektronik' ? 'selected' : '' ?>
                            >
                                Elektronik (child)
                            </option>

                        </select>

                        <div id="garansiWrap">

                            <label>Garansi (tahun)</label>

                            <input
                                type="number"
                                name="garansi"
                                min="0"
                                value="<?= h($edit['garansi'] ?? 1) ?>"
                            >

                        </div>

                        <button class="btn primary" type="submit">
                            <?= $edit ? 'Simpan Perubahan' : '＋ Tambahkan Produk' ?>
                        </button>

                        <?php if ($edit): ?>
                            <a class="cancel" href="index.php">
                                Batal edit
                            </a>
                        <?php endif; ?>

                    </form>

                </div>

                <!-- Daftar Produk -->
                <div class="panel">

                    <h2>Daftar Produk</h2>

                    <div class="desc">
                        Data tersimpan sementara pada session browser/server.
                    </div>

                    <div class="toolbar">

                        <strong>
                            <?= count($rows) ?> produk ditemukan
                        </strong>

                        <form method="get" class="search">
                            <input
                                name="q"
                                value="<?= h($q) ?>"
                                placeholder="⌕ Cari kode / nama..."
                            >
                        </form>

                    </div>

                    <div class="tablewrap">

                        <table>

                            <thead>
                                <tr>
                                    <th>Produk</th>
                                    <th>Kategori</th>
                                    <th>Harga</th>
                                    <th>Stok</th>
                                    <th>Total + pajak</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php if (!$rows): ?>
                                    <tr>
                                        <td colspan="6" class="empty">
                                            Tidak ada produk yang cocok.
                                        </td>
                                    </tr>
                                <?php endif; ?>

                                <?php foreach ($rows as $p):

                                    // Variabel model bertipe interface; objek konkretnya bisa berbeda.
                                    $model = buatProduk($p);
                                ?>

                                    <tr>

                                        <td>
                                            <div class="product">
                                                <?= h($model->getNama()) ?>
                                            </div>

                                            <div class="code">
                                                <?= h($model->getKode()) ?>

                                                <?php if ($model instanceof ProdukElektronik): ?>
                                                    · Garansi <?= $model->getGaransi() ?> th
                                                <?php endif; ?>
                                            </div>
                                        </td>

                                        <td>
                                            <span class="badge <?= $p['jenis'] === 'Umum' ? 'gray' : '' ?>">
                                                <?= h($model->getJenis()) ?>
                                            </span>
                                        </td>

                                        <td>
                                            <?= money($model->getHarga()) ?>
                                        </td>

                                        <td>
                                            <?= number_format($model->getStok(), 0, ',', '.') ?>
                                        </td>

                                        <td>
                                            <?= money($model->hitungHargaPajak()) ?>
                                        </td>

                                        <td>

                                            <div class="actions">

                                                <a
                                                    class="link"
                                                    href="?edit=<?= urlencode($p['kode']) ?>"
                                                >
                                                    Edit
                                                </a>

                                                <form
                                                    method="post"
                                                    onsubmit="return confirm('Hapus produk <?= h($p['nama']) ?>?')"
                                                >

                                                    <input
                                                        type="hidden"
                                                        name="action"
                                                        value="delete"
                                                    >

                                                    <input
                                                        type="hidden"
                                                        name="kode"
                                                        value="<?= h($p['kode']) ?>"
                                                    >

                                                    <button class="del" type="submit">
                                                        Hapus
                                                    </button>

                                                </form>

                                            </div>

                                        </td>

                                    </tr>

                                <?php endforeach; ?>

                            </tbody>

                        </table>

                    </div>

                </div>

            </section>

        </main>

    </div>

    <script>
        const jenis = document.getElementById('jenis');
        const garansi = document.getElementById('garansiWrap');

        function toggleGaransi() {
            garansi.style.display = jenis.value === 'Elektronik'
                ? 'block'
                : 'none';
        }

        jenis.addEventListener('change', toggleGaransi);
        toggleGaransi();
    </script>

</body>
</html>
