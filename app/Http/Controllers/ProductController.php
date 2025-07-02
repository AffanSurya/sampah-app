<?php
 
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use PDF;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        // Inisialisasi query untuk mengambil data produk
        $query = Product::query();
    
        // Filter berdasarkan bulan jika ada
        if ($request->filled('month')) {
            $query->whereMonth('tanggal', $request->month);
        }
    
        // Filter berdasarkan tahun jika ada
        if ($request->filled('year')) {
            $query->whereYear('tanggal', $request->year);
        }
    
        // Ambil data setelah filter
        $products = $query->get();  // Perbaikan nama variabel: gunakan $products, bukan $product
        
        // Jika Anda ingin menghitung total jumlah produk berdasarkan filter
        $total = $products->count();
    
        // Kembalikan ke view dengan data yang telah difilter
        return view('admin.product.home', compact('products', 'total'));
    }

    public function create()
    {
        return view('admin/product/create');
    }

    public function save(Request $request)
{
    $validation = $request->validate([
        'tanggal' => 'required|date',
        'lokasi' => 'required',
        'petugas' => 'required',
        'organik' => 'required',
        'anorganik' => 'required',
        'mix' => 'required',
    ]);

    $data = Product::create($validation);

    if ($data) {
        session()->flash('success', 'Data berhasil ditambahkan.');
        return redirect()->route('admin/products'); // Gunakan rute admin/products
    } else {
        session()->flash('error', 'Terjadi masalah saat menyimpan data.');
        return redirect()->route('admin/products/create');
    }
}

public function edit($id)
{
    // Mengambil data produk berdasarkan id
    $product = Product::findOrFail($id);

    // Mengirimkan data produk ke view dengan nama variabel 'product'
    return view('admin.product.update', compact('product'));
}

    public function delete($id)
    {
        $product = Product::findOrFail($id);
        $deleted = $product->delete();

        if ($deleted) {
            session()->flash('success', 'Data berhasil dihapus.');
        } else {
            session()->flash('error', 'Data gagal dihapus.');
        }

        return redirect()->route('admin/products');
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $product->update($request->validate([
            'tanggal' => 'required|date',
            'lokasi' => 'required',
            'petugas' => 'required',
            'organik' => 'required',
            'anorganik' => 'required',
            'mix' => 'required',
        ]));

        session()->flash('success', 'Data berhasil diperbarui.');
        return redirect()->route('admin/products');
    }

    public function chart(Request $request)
{
    // Inisialisasi query
    $query = Product::query();

    // Filter berdasarkan bulan
    if ($request->filled('month')) {
        $query->whereMonth('tanggal', $request->month);
    }

    // Filter berdasarkan tahun
    if ($request->filled('year')) {
        $query->whereYear('tanggal', $request->year);
    }

    // Ambil data produk setelah filter
    $products = $query->get();

    // Pisahkan data untuk grafik
    $labels = $products->pluck('lokasi');
    $jumlahMasuk = $products->pluck('organik');
    $jumlahKeluar = $products->pluck('anorganik');
    $mix = $products->pluck('mix');

    // Kembalikan view dengan data
    return view('admin.dashboard', compact('labels', 'jumlahMasuk', 'jumlahKeluar', 'mix', 'products'));
}

public function pdf_generator_get(Request $request)
{
    // Inisialisasi query untuk mengambil data produk
    $query = Product::query();

    // Variabel untuk menyimpan informasi filter
    $filterInfo = '';

    // Filter berdasarkan bulan jika ada
    if ($request->filled('month')) {
        $month = (int) $request->month; // Konversi ke integer
        $query->whereMonth('tanggal', $month);
        $filterInfo .= 'Bulan: ' . \Carbon\Carbon::create()->month($month)->translatedFormat('F') . ' ';
    }

    // Filter berdasarkan tahun jika ada
    if ($request->filled('year')) {
        $query->whereYear('tanggal', $request->year);
        $filterInfo .= 'Tahun: ' . $request->year;
    }

    // Ambil data setelah filter
    $products = $query->get();

    // Data untuk PDF
    $data = [
        'title' => 'Laporan Data Manajemen Sampah',
        'date' => date('d-m-Y'),
        'products' => $products,
        'filterInfo' => $filterInfo ?: 'Semua Data',
    ];

    // Generate PDF
    $pdf = PDF::loadView('admin.myPDF', $data);

    // Unduh file PDF
    return $pdf->download('Laporan-Data-Sampah.pdf');
}
    
}