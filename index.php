<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ujian</title>
</head>
<style>
body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f2f4f7;
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 30px;
}

h2 {
    margin-bottom: 20px;
    color: #111827;
}

form {
    width: 100%;
    max-width: 320px; 
    background: white;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 8px 20px rgba(57, 55, 55, 0.08);
}

label, p {
    font-size: 13px;
    color: #374151;
}

input, select {
    width: 100%;
    padding: 8px;
    margin-top: 5px;
    margin-bottom: 10px;
    margin-left: -6px;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    outline: none;
}

input:focus, select:focus {
    border: 1px solid #420f14;
}

button {
    width: 100%;
    padding: 10px;
    border: none;
    border-radius: 10px;
    background: #780f35;
    color: white;
    font-weight: bold;
    cursor: pointer;
}

button:hover {
    background: #38080b;
}

.result-box {
    width: 100%;
    max-width: 360px;
    margin-top: 20px;
    background: white;
    padding: 18px;
    border-radius: 12px;
    box-shadow: 0 8px 20px rgba(57, 55, 55, 0.08);
}

.result-box h3 {
    margin-top: 0;
    margin-bottom: 10px;
    text-align: center;
    color: #111827;
}

.result-item {
    display: flex;
    justify-content: space-between;
    padding: 6px 0;
    font-size: 14px;
    border-bottom: 1px solid #eee;
}

.result-total {
    margin-top: 10px;
    padding-top: 10px;
    display: flex;
    justify-content: space-between;
    font-weight: bold;
    border-top: 2px solid #111827;
}
</style>
<body>
    <h2>SISTEM OJEK ONLINE</h2>
   <form method="POST" onsubmit="return validasi()">
        <label from="nama">Nama : </label>
        <input type="text" name="nama" id=""><br><br>
        <label from="noHP">No Hp : </label>
        <input type="text" name="noHP" id=""><br><br>
        <label from="jarak"> Jarak tempuh : </label>
        <input type="text" name="jarak" id=""><br>
    <p> Kode Voucher </p>
    <select name="jenisv" id="jenisv">
        <option value= "Hemat10">Hemat10</option>
        <option value= "Hemat20">Hemat20</option>
        <option value= "Hemat30">Hemat30</option>
    </select>
        
    
      <p> Jenis Layanan</p>
      <select name="jenis" id="jenis">
        <option value= "GoRide">GoRide</option>
        <option value= "GoRide Prioritas">GoRide Prioritas</option>
        <option value= "GoCar">Gocar</option>
        <option value= "GoCar XL">Gocar XL</option>
        <option value= "GoFood">GoFood</option>
      </select>
      <br><br>
    
      <button type="submit" name="hitung">Hasil</button>
      </form>
    
</body>
<script src="script.js"></script>
</html>

<?php
    class User {
        public $nama;
        public $noHP;

        public function __construct($nama, $noHP) {
            $this->nama = $nama;
            $this->noHP = $noHP;
        }

        public function getNama() {
            return $this->nama;
        }

        public function getStatus() {
            return "Member";
        }
    }

class Pelanggan extends User {
    protected $poin = 0;

    public function nambahPoin($pembayaran) {
        $this->poin += floor($pembayaran / 10000);
        }

    public function getPoin() {
        return $this->poin;
        }

    public function getStatus(){
        return "Member";
    }
    }

 class Layanan {
    private $jenisLayanan;
    private $tarif;

    public function __construct($jenis) {
        $this->jenisLayanan = $jenis;

        if ($jenis == "GoRide") {
            $this->tarif = 2500;
        } elseif ($jenis == "GoRide Prioritas") {
            $this->tarif = 3000;
        } elseif ($jenis == "GoCar") {
            $this->tarif = 4500;
        } elseif ($jenis == "GoCar XL") {
            $this->tarif = 6000;
        } elseif ($jenis == "GoFood") {
            $this->tarif = 2000;
        } else {
            $this->tarif = 0; 
        }
    }
    public function getJenisLayanan() {
        return $this->jenisLayanan;
    }
    public function getTarif() {
        return $this->tarif;
    }
}
 class Voucher {
    public $kodeVoucher;
    public $diskonPersen;

    public function __construct($kode){
    $this->kodeVoucher = $kode;
    $voucher = [
                "Hemat10" => 0.1,
                "Hemat20" => 0.2,
                "Hemat30" => 0.3
            ];
        $this->kodeVoucher = $kode;
        $this->diskonPersen = $voucher[$kode] ?? 0;
     }
     public function hasilDiskon($subtotal){
        return $subtotal * $this->diskonPersen;
        }
    }

class Pembayaran {
        public function getMetode() {
            return "Pembayaran";
        }
    }

class TransferBank extends Pembayaran {
        public function getMetode() {
            return "Transfer Bank";
        }
    }

class Transaksi {
    public $pelanggan;
    public $layanan;
    public $pembayaran;
    public $voucher;
    public $jarakTempuh;

    protected static $totalTransaksi = 0;

        public function __construct($pelanggan, $layanan, $pembayaran, $voucher, $jarakTempuh) {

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

        if ($subtotal >= 50000) {
            return $subtotal * 0.05;
        }
            return 0;
        }

    public function HitungBiayaAdmin() {
        if ($this->pembayaran->getMetode() === "Transfer Bank") {
            return 2500;
        } else {
            return 0;
           }
        }

    public function hitungTotal() {

        $subtotal = $this->hitungSubtotal();
        $diskonMember = $this->hitungDiskonMember();
        $biayaAdmin = $this->hitungBiayaAdmin();

        $diskonVoucher = 0;

        if ($this->voucher) {
             $diskonVoucher = $this->voucher->hasilDiskon($subtotal);
         }

        return $subtotal - $diskonMember - $diskonVoucher - $biayaAdmin;
        }

        public static function getTotalTransaksi() {
            return self::$totalTransaksi;
        }
    }

   if (isset($_POST['hitung'])) {

    $nama = $_POST['nama'] ?? '';
    $noHP = $_POST['noHP'] ?? '';
    $jarak = (int) ($_POST['jarak'] ?? 0);
    $jenis = $_POST['jenis'] ?? '';
    $kodeVoucher = $_POST['jenisv'] ?? '';

    $voucher = new Voucher($kodeVoucher);
    $pelanggan = new Pelanggan($nama, $noHP);
    $layanan = new Layanan($jenis);
    $pembayaran = new TransferBank();

    $transaksi = new Transaksi(
        $pelanggan,
        $layanan,
        $pembayaran,
        $voucher,
        $jarak
    );

    echo "<h3>Hasil Transaksi</h3>";
    echo "Nama : ".$pelanggan->getNama()."<br>";
    echo "Status : ".$pelanggan->getStatus()."<br><br>";
    echo "Layanan : ".$layanan->getJenisLayanan()."<br>";
    echo "Jarak : ".$jarak." km<br>";
    echo "Tarif per km : Rp ".number_format($layanan->getTarif(),0,",",".")."<br><br>";
    echo "Subtotal : Rp ".number_format($transaksi->hitungSubtotal(),0,",",".")."<br>";
    echo "Diskon Member : Rp ".number_format($transaksi->hitungDiskonMember(),0,",",".")."<br>";

    $diskonVoucher = $voucher->hasilDiskon($transaksi->hitungSubtotal());

    echo "Diskon Voucher : Rp ".number_format($diskonVoucher,0,",",".")."<br>";
    echo "Total Bayar : Rp ".number_format($transaksi->hitungTotal(),0,",",".")."<br>";
}
?>