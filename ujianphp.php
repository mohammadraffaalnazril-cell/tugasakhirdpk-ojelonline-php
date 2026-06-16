<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apk Ojek Online</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #e8f5e9, #e3f2fd);
            color: #222;
            padding: 30px;
        }

        .container {
            max-width: 1000px;
            margin: auto;
            background: #fff;
            padding: 30px;
            border-radius: 18px;
            box-shadow: 0 10px 30px rgba(0,0,0,.12);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #1b5e20;
            font-size: 30px;
        }

        .section-title {
            margin: 25px 0 15px;
            font-size: 22px;
            color: #1565c0;
            border-left: 6px solid #1565c0;
            padding-left: 12px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 15px;
            margin-bottom: 18px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        label {
            font-weight: bold;
            color: #1f2937;
        }

        input, select {
            padding: 12px 14px;
            border: 1px solid #cfd8dc;
            border-radius: 10px;
            font-size: 15px;
            outline: none;
        }

        input:focus, select:focus {
            border-color: #1565c0;
            box-shadow: 0 0 0 3px rgba(21,101,192,.12);
        }

        .btn {
            padding: 12px 18px;
            border: none;
            border-radius: 10px;
            background: #1565c0;
            color: #fff;
            font-weight: bold;
            cursor: pointer;
            transition: .2s;
        }

        .btn:hover {
            background: #0d47a1;
            transform: translateY(-1px);
        }

        .btn-danger {
            background: #c62828;
        }

        .btn-danger:hover {
            background: #8e0000;
        }

        .actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin: 10px 0 20px;
        }

        .table-box {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
        }

        th, td {
            padding: 14px 16px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #1565c0;
            color: #fff;
            font-weight: bold;
        }

        tr:nth-child(even) {
            background: #f7f9fc;
        }

        tr:hover {
            background: #e3f2fd;
        }

        .total {
            font-size: 18px;
            font-weight: bold;
            color: #2e7d32;
        }

        .error {
            background: #ffebee;
            color: #c62828;
            padding: 15px;
            border-radius: 10px;
            border-left: 6px solid #c62828;
            margin-top: 20px;
        }

        .info {
            margin-top: 15px;
            padding: 12px 15px;
            background: #e8f5e9;
            border-left: 6px solid #2e7d32;
            border-radius: 10px;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Apk Ojek Online</h2>

    <?php
    class User {
        protected $nama;
        protected $noHp;

        public function __construct($nama, $noHp) {
            if (empty($nama) || trim($nama) === "") {
                throw new Exception("Nama harus diisi dan tidak boleh kosong!");
            }

            if (strlen($noHp) < 10) {
                throw new Exception("Nomor HP minimal 10 digit!");
            }

            $this->nama = $nama;
            $this->noHp = $noHp;
        }

        public function getNama() {
            return $this->nama;
        }

        public function getNoHp() {
            return $this->noHp;
        }

        public function getStatus() {
            return "User";
        }
    }

    class Pelanggan extends User {
        private $poin;

        public function __construct($nama, $noHp) {
            parent::__construct($nama, $noHp);
            $this->poin = 0;
        }

        public function getStatus() {
            return "Pelanggan";
        }

        public function tambahPoin($totalBayar) {
            $this->poin += floor($totalBayar / 10000);
        }

        public function getPoin() {
            return $this->poin;
        }
    }

    class Layanan {
        private $jenisLayanan;
        private $tarif;

        public function __construct($jenisLayanan) {
            $dataTarif = [
                "Goride Reguler" => 2500,
                "Goride Prioritas" => 3000,
                "Gocar" => 5500,
                "Gocar XL" => 70000,
                "Gofood" => 1200
            ];

            if (!isset($dataTarif[$jenisLayanan])) {
                throw new Exception("Jenis layanan tidak valid!");
            }

            $this->jenisLayanan = $jenisLayanan;
            $this->tarif = $dataTarif[$jenisLayanan];
        }

        public function getTarif() {
            return $this->tarif;
        }

        public function getJenisLayanan() {
            return $this->jenisLayanan;
        }
    }

    class Voucher {
        private $kodeVoucher;
        private $diskonPersen;

        public function __construct($kodeVoucher) {
            $voucherList = [
                "HEMAT10" => 10,
                "HEMAT20" => 20,
                "HEMAT30" => 30
            ];

            if ($kodeVoucher !== "" && !isset($voucherList[$kodeVoucher])) {
                throw new Exception("Voucher yang Anda gunakan tidak valid!");
            }

            $this->kodeVoucher = $kodeVoucher;
            $this->diskonPersen = $kodeVoucher === "" ? 0 : $voucherList[$kodeVoucher];
        }

        public function hitungDiskon($subtotal) {
            return ($subtotal * $this->diskonPersen) / 100;
        }

        public function getKodeVoucher() {
            return $this->kodeVoucher;
        }
    }

    class Pembayaran {
        public function getMetode() {
            return "Pembayaran";
        }

        public function getBiayaAdmin() {
            return 0;
        }
    }

    class EWallet extends Pembayaran {
        public function getMetode() {
            return "E-Wallet";
        }

        public function getBiayaAdmin() {
            return 1000;
        }
    }

    class TransferBank extends Pembayaran {
        public function getMetode() {
            return "Transfer Bank";
        }

        public function getBiayaAdmin() {
            return 2500;
        }
    }

    class Cash extends Pembayaran {
        public function getMetode() {
            return "Cash";
        }

        public function getBiayaAdmin() {
            return 0;
        }
    }

    class Transaksi {
        private $pelanggan;
        private $layanan;
        private $pembayaran;
        private $voucher;
        private $jarakTempuh;
        private static $totalTransaksi = 0;

        public function __construct($pelanggan, $layanan, $pembayaran, $jarakTempuh, $voucher = null) {
            if ($jarakTempuh <= 0) {
                throw new Exception("Jarak harus lebih dari 0!");
            }

            $this->pelanggan = $pelanggan;
            $this->layanan = $layanan;
            $this->pembayaran = $pembayaran;
            $this->voucher = $voucher;
            $this->jarakTempuh = $jarakTempuh;

            self::$totalTransaksi++;
        }

        public function hitungSubtotal() {
            return $this->jarakTempuh * $this->layanan->getTarif();
        }

        public function hitungDiskonMember() {
            $subtotal = $this->hitungSubtotal();
            if ($subtotal > 50000) {
                return $subtotal * 0.05;
            }
            return 0;
        }

        public function hitungDiskonVoucher() {
            if ($this->voucher != null) {
                return $this->voucher->hitungDiskon($this->hitungSubtotal());
            }
            return 0;
        }

        public function hitungBiayaAdmin() {
            return $this->pembayaran->getBiayaAdmin();
        }

        public function hitungTotal() {
            return $this->hitungSubtotal()
                - $this->hitungDiskonMember()
                - $this->hitungDiskonVoucher()
                + $this->hitungBiayaAdmin();
        }

        public static function getTotalTransaksi() {
            return self::$totalTransaksi;
        }
    }

    try {
        $nama = $_POST['nama'] ?? 'raffa al';
        $noHp = $_POST['noHp'] ?? '085718072528';
        $jarak = (float)($_POST['jarak'] ?? 15);
        $kodeVoucher = $_POST['voucher'] ?? 'HEMAT20';
        $jenisLayanan = $_POST['layanan'] ?? 'Gocar';
        $metodePembayaran = $_POST['metode'] ?? 'EWallet';

        $pelanggan = new Pelanggan($nama, $noHp);
        $layanan = new Layanan($jenisLayanan);

        $pembayaran = match ($metodePembayaran) {
            'TransferBank' => new TransferBank(),
            'Cash' => new Cash(),
            default => new EWallet(),
        };

        $voucher = trim($kodeVoucher) !== '' ? new Voucher($kodeVoucher) : null;

        $transaksi = new Transaksi($pelanggan, $layanan, $pembayaran, $jarak, $voucher);
        $total = $transaksi->hitungTotal();
        $pelanggan->tambahPoin($total);

        echo '<div class="section-title">Form Input Data</div>';
        echo '<form method="post">';
        echo '<div class="form-grid">';

        echo '<div class="form-group">
                <label>Nama</label>
                <input type="text" name="nama" value="'.htmlspecialchars($nama).'" placeholder="Masukkan nama">
              </div>';

        echo '<div class="form-group">
                <label>No HP</label>
                <input type="text" name="noHp" value="'.htmlspecialchars($noHp).'" placeholder="Masukkan nomor HP">
              </div>';

        echo '<div class="form-group">
                <label>Jarak (KM)</label>
                <input type="number" step="0.1" name="jarak" value="'.htmlspecialchars((string)$jarak).'" placeholder="Contoh: 15">
              </div>';

        echo '<div class="form-group">
                <label>Code Voucher</label>
                <input type="text" name="voucher" value="'.htmlspecialchars($kodeVoucher).'" placeholder="Contoh: HEMAT20 atau kosongkan">
              </div>';

        echo '<div class="form-group">
                <label>Layanan</label>
                <select name="layanan">';
        $opsiLayanan = ['Goride Reguler','Goride Prioritas','Gocar','Gocar XL','Gofood'];
        foreach ($opsiLayanan as $op) {
            $sel = $op === $jenisLayanan ? 'selected' : '';
            echo '<option value="'.htmlspecialchars($op).'" '.$sel.'>'.htmlspecialchars($op).'</option>';
        }
        echo '</select></div>';

        echo '<div class="form-group">
                <label>Metode Pembayaran</label>
                <select name="metode">';
        $opsiMetode = ['EWallet'=>'E-Wallet','TransferBank'=>'Transfer Bank','Cash'=>'Cash'];
        foreach ($opsiMetode as $value => $label) {
            $sel = $value === $metodePembayaran ? 'selected' : '';
            echo '<option value="'.$value.'" '.$sel.'>'.$label.'</option>';
        }
        echo '</select></div>';

        echo '</div>';
        echo '<div class="actions">
                <button class="btn" type="submit">Hitung Transaksi</button>
                <button class="btn btn-danger" type="reset">Reset</button>
              </div>';
        echo '</form>';

        echo '<h2>DATA TRANSAKSI</h2>';
        echo '<div class="table-box"><table>';
        echo '<tr><th>Komponen</th><th>Data</th></tr>';
        echo '<tr><td>Nama</td><td>'.htmlspecialchars($pelanggan->getNama()).'</td></tr>';
        echo '<tr><td>No HP</td><td>'.htmlspecialchars($pelanggan->getNoHp()).'</td></tr>';
        echo '<tr><td>Status</td><td>'.$pelanggan->getStatus().'</td></tr>';
        echo '<tr><td>Layanan</td><td>'.$layanan->getJenisLayanan().'</td></tr>';
        echo '<tr><td>Tarif/KM</td><td>Rp '.number_format($layanan->getTarif(),0,',','.').'</td></tr>';
        echo '<tr><td>Jarak</td><td>'.$jarak.' KM</td></tr>';
        echo '<tr><td>Kode Voucher</td><td>'.($voucher ? htmlspecialchars($voucher->getKodeVoucher()) : '-').'</td></tr>';
        echo '<tr><td>Metode Pembayaran</td><td>'.$pembayaran->getMetode().'</td></tr>';
        echo '<tr><td>Subtotal</td><td>Rp '.number_format($transaksi->hitungSubtotal(),0,',','.').'</td></tr>';
        echo '<tr><td>Diskon Member</td><td>Rp '.number_format($transaksi->hitungDiskonMember(),0,',','.').'</td></tr>';
        echo '<tr><td>Diskon Voucher</td><td>Rp '.number_format($transaksi->hitungDiskonVoucher(),0,',','.').'</td></tr>';
        echo '<tr><td>Admin</td><td>Rp '.number_format($transaksi->hitungBiayaAdmin(),0,',','.').'</td></tr>';
        echo '<tr><td class="total">Total</td><td class="total">Rp '.number_format($total,0,',','.').'</td></tr>';
        echo '<tr><td>Poin</td><td>'.$pelanggan->getPoin().'</td></tr>';
        echo '<tr><td>Total Transaksi</td><td>'.Transaksi::getTotalTransaksi().'</td></tr>';
        echo '</table></div>';

        echo '<div class="info">Data transaksi telah selesai diproses  .</div>';

    } catch (Exception $e) {
        echo '<div class="error"><h2>ERROR</h2>Message: '.htmlspecialchars($e->getMessage()).'</div>';
    }
    ?>
</div>
</body>
</html>