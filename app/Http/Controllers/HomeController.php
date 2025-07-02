<?php
 
 namespace App\Http\Controllers;

 use App\Models\Product;
 use Illuminate\Http\Request;
 
 class HomeController extends Controller
 {
    public function index(Request $request)
    {
        // Query awal
        $query = Product::query();
    
        // Filter berdasarkan rentang tanggal (created_at)
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('tanggal', [
                $request->start_date,
                $request->end_date,
            ]);
        }
    
        // Filter berdasarkan bulan
        if ($request->filled('month')) {
            $query->whereMonth('tanggal', $request->month);
        }
    
        // Filter berdasarkan tahun
        if ($request->filled('year')) {
            $query->whereYear('tanggal', $request->year);
        }
    
        // Ambil data setelah filter
        $product = $query->get();
    
        // Pisahkan data untuk grafik
        $labels = $product->pluck('lokasi'); // Nama barang
        $jumlahMasuk = $product->pluck('organik'); // Jumlah barang masuk
        $jumlahKeluar = $product->pluck('anorganik'); // Jumlah barang keluar
        $mix = $product->pluck('mix');
        $created = $product->pluck('tanggal'); // Tanggal dibuat
    
        // Return ke view dengan data
        return view('admin/dashboard', compact('labels', 'jumlahMasuk', 'jumlahKeluar', 'mix', 'created'));
    }
    
    

     public function indexes(Request $request)
    {
        $query = Product::query();

        // Filter berdasarkan bulan
        if ($request->filled('month')) {
            $query->whereMonth('created_at', $request->month);
        }

        // Filter berdasarkan tahun
        if ($request->filled('year')) {
            $query->whereYear('created_at', $request->year);
        }

        $data = $query->get();

        return view('admin/dashboard', compact('data'));
    }
    
 }
 