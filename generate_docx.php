<?php
require 'C:/laragon/www/laundryku/vendor/autoload.php';

use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\SimpleType\JcTable;
use PhpOffice\PhpWord\Style\Table;

// 1. Buat Gambar ERD Database sederhana dengan GD
$imgW = 850;
$imgH = 480;
$im = imagecreatetruecolor($imgW, $imgH);
$bg = imagecolorallocate($im, 245, 247, 250);
$cardBg = imagecolorallocate($im, 222, 235, 252);
$border = imagecolorallocate($im, 21, 101, 192);
$headerBg = imagecolorallocate($im, 21, 101, 192);
$white = imagecolorallocate($im, 255, 255, 255);
$black = imagecolorallocate($im, 30, 41, 59);
$gray = imagecolorallocate($im, 100, 116, 139);
$lineColor = imagecolorallocate($im, 30, 136, 229);

imagefilledrectangle($im, 0, 0, $imgW, $imgH, $bg);

function drawTableCard($im, $x, $y, $w, $h, $title, $fields, $headerBg, $cardBg, $border, $white, $black, $gray) {
    imagefilledrectangle($im, $x, $y, $x + $w, $y + $h, $cardBg);
    imagerectangle($im, $x, $y, $x + $w, $y + $h, $border);
    imagefilledrectangle($im, $x, $y, $x + $w, $y + 26, $headerBg);
    imagestring($im, 4, $x + 10, $y + 5, $title, $white);
    
    $curY = $y + 32;
    foreach ($fields as $f) {
        $color = (strpos($f, '(PK)') !== false || strpos($f, '(FK)') !== false) ? $border : $black;
        imagestring($im, 3, $x + 10, $curY, $f, $color);
        $curY += 18;
    }
}

// Draw tables
drawTableCard($im, 30, 40, 180, 150, "pelanggan", ["id_pelanggan (PK)", "nama", "no_hp", "alamat"], $headerBg, $cardBg, $border, $white, $black, $gray);
drawTableCard($im, 30, 240, 180, 150, "layanan", ["id_layanan (PK)", "nama_layanan", "harga", "satuan"], $headerBg, $cardBg, $border, $white, $black, $gray);
drawTableCard($im, 320, 100, 230, 290, "transaksi", ["id_transaksi (PK)", "no_nota", "id_pelanggan (FK)", "id_layanan (FK)", "id_user (FK)", "tgl_masuk", "jumlah", "total_harga", "antar_jemput", "status_cucian", "status_bayar", "catatan"], $headerBg, $cardBg, $border, $white, $black, $gray);
drawTableCard($im, 620, 40, 190, 150, "users", ["id_user (PK)", "username", "password", "nama_lengkap"], $headerBg, $cardBg, $border, $white, $black, $gray);
drawTableCard($im, 620, 240, 190, 160, "pengeluaran", ["id_pengeluaran (PK)", "tanggal", "keterangan", "nominal", "id_user (FK)"], $headerBg, $cardBg, $border, $white, $black, $gray);

// Garis Relasi
imagesetthickness($im, 2);
imageline($im, 210, 110, 320, 150, $lineColor);
imagestring($im, 3, 235, 115, "1 : N", $border);

imageline($im, 210, 310, 320, 270, $lineColor);
imagestring($im, 3, 235, 295, "1 : N", $border);

imageline($im, 550, 150, 620, 110, $lineColor);
imagestring($im, 3, 565, 115, "1 : N", $border);

imageline($im, 715, 190, 715, 240, $lineColor);
imagestring($im, 3, 725, 205, "1 : N", $border);

$erdPath = "C:/Users/RA/.gemini/antigravity/brain/7b9f0390-47de-4fe4-b1ac-cd5582c1ab9d/images/erd_database.png";
imagepng($im, $erdPath);
imagedestroy($im);
echo "ERD Image generated at $erdPath\n";

// 2. Buat DOCX menggunakan PHPWord
$phpWord = new PhpWord();
$phpWord->setDefaultFontName('Calibri');
$phpWord->setDefaultFontSize(11);

$section = $phpWord->addSection([
    'marginTop' => 1000,
    'marginBottom' => 1000,
    'marginLeft' => 1200,
    'marginRight' => 1200
]);

$tableStyle = [
    'borderColor' => '000000',
    'borderSize'  => 6,
    'cellMargin'  => 80
];
$phpWord->addTableStyle('TemplateTable', $tableStyle);

// Title
$section->addText('F-5 IMPLEMENTASI', ['bold' => true, 'size' => 14]);
$section->addText('HASIL IMPLEMENTASI', ['bold' => true, 'size' => 12]);
$section->addTextBreak(1);

// Header Table
$table = $section->addTable('TemplateTable');
$table->addRow();
$table->addCell(3000)->addText('Nama Peserta', ['bold' => true]);
$table->addCell(6000)->addText('........................................................');

$table->addRow();
$table->addCell(3000)->addText('Kelas', ['bold' => true]);
$table->addCell(6000)->addText('........................................................');

$table->addRow();
$table->addCell(3000)->addText('Tahun UKK', ['bold' => true]);
$table->addCell(6000)->addText('2026/2027');

$table->addRow();
$table->addCell(3000)->addText('Nama Aplikasi', ['bold' => true]);
$table->addCell(6000)->addText('LaundryKu');

$section->addTextBreak(1);

// F5-1
$tF1 = $section->addTable('TemplateTable');
$tF1->addRow();
$tF1->addCell(9000, ['bgColor' => 'F2F2F2'])->addText('F5-1 IMPLEMENTASI DATABASE', ['bold' => true]);

$section->addTextBreak(1);
if (file_exists($erdPath)) {
    $section->addImage($erdPath, ['width' => 480, 'alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER]);
}
$section->addText('Gambar 1. Rancangan relasi database LaundryKu', ['italic' => true], ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER]);
$section->addTextBreak(1);

// F5-2.1
$section->addText('F-5 IMPLEMENTASI', ['bold' => true, 'size' => 12]);
$tF2 = $section->addTable('TemplateTable');
$tF2->addRow();
$tF2->addCell(9000, ['bgColor' => 'F2F2F2'])->addText('F5-2.1 : IMPLEMENTASI DATA MASTER', ['bold' => true]);
$tF2->addRow();
$tF2->addCell(3000)->addText('NAMA DATA', ['bold' => true]);
$tF2->addCell(6000)->addText('Data Pelanggan Laundry');
$tF2->addRow();
$tF2->addCell(3000)->addText('NAMA FORM - FILE', ['bold' => true]);
$tF2->addCell(6000)->addText('resources/views/pelanggan/index.blade.php');

$section->addTextBreak(1);
$section->addText('IMPLEMENTASI ANTAR MUKA', ['bold' => true]);
$pelangganImg = "C:/Users/RA/.gemini/antigravity/brain/7b9f0390-47de-4fe4-b1ac-cd5582c1ab9d/images/pelanggan.png";
if (file_exists($pelangganImg)) {
    $section->addImage($pelangganImg, ['width' => 480, 'alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER]);
}
$section->addText('Gambar 2. Contoh tampilan data pelanggan', ['italic' => true], ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER]);
$section->addTextBreak(1);

$tScript1 = $section->addTable('TemplateTable');
$tScript1->addRow();
$tScript1->addCell(9000, ['bgColor' => 'F2F2F2'])->addText('SCRIPT IMPLEMENTASI', ['bold' => true]);
$tScript1->addRow();
$tScript1->addCell(3000)->addText('Nama File', ['bold' => true]);
$tScript1->addCell(6000)->addText('app/Models/Pelanggan.php dan app/Http/Controllers/PelangganController.php');
$tScript1->addRow();
$tScript1->addCell(3000)->addText('Penjelasan File', ['bold' => true]);
$tScript1->addCell(6000)->addText('Mengelola data pelanggan: menampilkan, menambahkan, dan menyimpan data nama, nomor HP, serta alamat pelanggan.');

$section->addTextBreak(1);
$code1 = <<<'CODE'
// app/Models/Pelanggan.php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model {
    protected $table = 'pelanggan';
    protected $primaryKey = 'id_pelanggan';
    protected $fillable = ['nama', 'no_hp', 'alamat'];
}

// app/Http/Controllers/PelangganController.php
namespace App\Http\Controllers;
use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller {
    public function index() {
        $pelanggan = Pelanggan::latest('id_pelanggan')->get();
        return view('pelanggan.index', compact('pelanggan'));
    }

    public function store(Request $request) {
        $data = $request->validate([
            'nama'   => 'required|max:50',
            'no_hp'  => 'required|max:15',
            'alamat' => 'nullable|max:100',
        ]);
        Pelanggan::create($data);
        return redirect()->route('pelanggan.index')->with('success', 'Data pelanggan berhasil disimpan!');
    }
}
CODE;
$cellCode1 = $section->addTable('TemplateTable')->addRow()->addCell(9000, ['bgColor' => '1E1E1E']);
foreach (explode("\n", $code1) as $line) {
    $cellCode1->addText($line, ['name' => 'Consolas', 'size' => 8.5, 'color' => 'D4D4D4']);
}
$section->addText('Gambar 3. Contoh kode Laravel data pelanggan', ['italic' => true], ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER]);
$section->addTextBreak(1);

// F5-3.1
$section->addText('F-5 IMPLEMENTASI', ['bold' => true, 'size' => 12]);
$tF3 = $section->addTable('TemplateTable');
$tF3->addRow();
$tF3->addCell(9000, ['bgColor' => 'F2F2F2'])->addText('F5-3.1 : IMPLEMENTASI DATA TRANSAKSI', ['bold' => true]);
$tF3->addRow();
$tF3->addCell(3000)->addText('NAMA DATA', ['bold' => true]);
$tF3->addCell(6000)->addText('Data Transaksi Laundry');
$tF3->addRow();
$tF3->addCell(3000)->addText('NAMA FORM - FILE', ['bold' => true]);
$tF3->addCell(6000)->addText('resources/views/transaksi/index.blade.php');

$section->addTextBreak(1);
$section->addText('IMPLEMENTASI ANTAR MUKA', ['bold' => true]);
$transaksiImg = "C:/Users/RA/.gemini/antigravity/brain/7b9f0390-47de-4fe4-b1ac-cd5582c1ab9d/images/transaksi.png";
if (file_exists($transaksiImg)) {
    $section->addImage($transaksiImg, ['width' => 480, 'alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER]);
}
$section->addText('Gambar 4. Contoh form transaksi laundry', ['italic' => true], ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER]);
$section->addTextBreak(1);

$tScript2 = $section->addTable('TemplateTable');
$tScript2->addRow();
$tScript2->addCell(9000, ['bgColor' => 'F2F2F2'])->addText('SCRIPT IMPLEMENTASI', ['bold' => true]);
$tScript2->addRow();
$tScript2->addCell(3000)->addText('Nama File', ['bold' => true]);
$tScript2->addCell(6000)->addText('app/Http/Controllers/TransaksiController.php');
$tScript2->addRow();
$tScript2->addCell(3000)->addText('Penjelasan File', ['bold' => true]);
$tScript2->addCell(6000)->addText('Mengelola transaksi laundry, memilih pelanggan dan layanan, menghitung total biaya berdasarkan tarif dan berat, serta menyimpan status transaksi.');

$section->addTextBreak(1);
$code2 = <<<'CODE'
// app/Http/Controllers/TransaksiController.php
namespace App\Http\Controllers;
use App\Models\Transaksi;
use App\Models\Layanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransaksiController extends Controller {
    public function store(Request $request) {
        $data = $request->validate([
            'id_pelanggan' => 'required|exists:pelanggan,id_pelanggan',
            'id_layanan'   => 'required|exists:layanan,id_layanan',
            'jumlah'       => 'required|numeric|min:0.1',
        ]);

        $layanan = Layanan::findOrFail($data['id_layanan']);
        $total = round($layanan->harga * $data['jumlah']);

        if ($request->boolean('promo_ke_10')) {
            $total = 0;
        }

        Transaksi::create([
            'no_nota'       => 'LDR-' . date('ymd') . '-' . rand(100, 999),
            'id_pelanggan'  => $data['id_pelanggan'],
            'id_layanan'    => $data['id_layanan'],
            'id_user'       => Auth::id(),
            'tgl_masuk'     => date('Y-m-d'),
            'jumlah'        => $data['jumlah'],
            'total_harga'   => $total,
            'status_cucian' => 'Proses',
            'status_bayar'  => $request->status_bayar ?? 'Belum',
        ]);

        return redirect()->route('transaksi.index');
    }
}
CODE;
$cellCode2 = $section->addTable('TemplateTable')->addRow()->addCell(9000, ['bgColor' => '1E1E1E']);
foreach (explode("\n", $code2) as $line) {
    $cellCode2->addText($line, ['name' => 'Consolas', 'size' => 8.5, 'color' => 'D4D4D4']);
}
$section->addText('Gambar 5. Contoh kode Laravel transaksi', ['italic' => true], ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER]);
$section->addTextBreak(1);

// F5-4.1
$section->addText('F-5 IMPLEMENTASI', ['bold' => true, 'size' => 12]);
$tF4 = $section->addTable('TemplateTable');
$tF4->addRow();
$tF4->addCell(9000, ['bgColor' => 'F2F2F2'])->addText('F5-4.1 : IMPLEMENTASI OUTPUT APLIKASI', ['bold' => true]);
$tF4->addRow();
$tF4->addCell(3000)->addText('NAMA OUTPUT', ['bold' => true]);
$tF4->addCell(6000)->addText('Laporan Transaksi Bulanan Laundry');
$tF4->addRow();
$tF4->addCell(3000)->addText('NAMA FORM - FILE', ['bold' => true]);
$tF4->addCell(6000)->addText('resources/views/laporan/index.blade.php');

$section->addTextBreak(1);
$section->addText('IMPLEMENTASI ANTAR MUKA', ['bold' => true]);
$laporanImg = "C:/Users/RA/.gemini/antigravity/brain/7b9f0390-47de-4fe4-b1ac-cd5582c1ab9d/images/laporan.png";
if (file_exists($laporanImg)) {
    $section->addImage($laporanImg, ['width' => 480, 'alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER]);
}
$section->addText('Gambar 6. Contoh tampilan laporan bulanan', ['italic' => true], ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER]);
$section->addTextBreak(1);

$tScript3 = $section->addTable('TemplateTable');
$tScript3->addRow();
$tScript3->addCell(9000, ['bgColor' => 'F2F2F2'])->addText('SCRIPT IMPLEMENTASI', ['bold' => true]);
$tScript3->addRow();
$tScript3->addCell(3000)->addText('Nama File', ['bold' => true]);
$tScript3->addCell(6000)->addText('app/Http/Controllers/LaporanController.php');
$tScript3->addRow();
$tScript3->addCell(3000)->addText('Penjelasan File', ['bold' => true]);
$tScript3->addCell(6000)->addText('Menampilkan laporan transaksi berdasarkan bulan, termasuk nama pelanggan, layanan, total biaya, dan status pembayaran.');

$section->addTextBreak(1);
$code3 = <<<'CODE'
// app/Http/Controllers/LaporanController.php
namespace App\Http\Controllers;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class LaporanController extends Controller {
    public function index(Request $request) {
        $laporan = Transaksi::with(['pelanggan', 'layanan'])
            ->when($request->bulan, function ($query) use ($request) {
                $query->whereMonth('tgl_masuk', date('m', strtotime($request->bulan)))
                      ->whereYear('tgl_masuk', date('Y', strtotime($request->bulan)));
            })
            ->latest('id_transaksi')
            ->get();

        return view('laporan.index', compact('laporan'));
    }
}
CODE;
$cellCode3 = $section->addTable('TemplateTable')->addRow()->addCell(9000, ['bgColor' => '1E1E1E']);
foreach (explode("\n", $code3) as $line) {
    $cellCode3->addText($line, ['name' => 'Consolas', 'size' => 8.5, 'color' => 'D4D4D4']);
}
$section->addText('Gambar 7. Contoh kode Laravel laporan', ['italic' => true], ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER]);

$docx1 = "C:/laragon/www/laundryku/F-5_IMPLEMENTASI_LAUNDRYKU.docx";
$docx2 = "C:/Users/RA/.gemini/antigravity/brain/7b9f0390-47de-4fe4-b1ac-cd5582c1ab9d/F-5_IMPLEMENTASI_LAUNDRYKU.docx";

$writer = IOFactory::createWriter($phpWord, 'Word2007');
$writer->save($docx1);
$writer->save($docx2);

echo "Word document saved successfully to $docx1 and $docx2\n";
