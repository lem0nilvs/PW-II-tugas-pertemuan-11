<?php
 
namespace App\Http\Controllers;
 
use Illuminate\Http\Request;
use App\Models\Buku;
use App\Models\Kategori;
 
class BukuController extends Controller
{
    /**
     * Menampilkan daftar resource.
     */
    public function index()
    {
        // Ambil semua data buku dari database
        $bukus = Buku::latest()->get();
        $kategori = Kategori::all();
        
        // Statistik untuk card
        $totalBuku = Buku::count();
        $bukuTersedia = Buku::where('stok', '>', 0)->count();
        $bukuHabis = Buku::where('stok', 0)->count();

        $tahunList = Buku::select('tahun_terbit')
        ->distinct()
        ->orderBy('tahun_terbit', 'desc')
        ->get();
        
        // Return view dengan data
        return view('buku.index', compact(
        'bukus',
        'totalBuku',
        'bukuTersedia',
        'bukuHabis',
        'kategori',
        'tahunList'
        ));
    }
 
    /**
     * Menampilkan form untuk membuat resource baru.
     */
    public function create()
    {
        // Akan diimplementasi di pertemuan 12
        return view('buku.create');
    }
 
    /**
     * Menyimpan resource baru ke database.
     */
    public function store(Request $request)
    {
        // Akan diimplementasi di pertemuan 12
    }
 
    /**
     * Menampilkan resource yang dipilih.
     */
    public function show(string $id)
    {
        // Cari buku berdasarkan ID, jika tidak ditemukan tampilkan 404
        $buku = Buku::findOrFail($id);
        
        // Kembalikan view detail buku
        return view('buku.show', compact('buku'));
    }
 
    /**
     * Menampilkan form untuk mengedit resource.
     */
    public function edit(string $id)
    {
        // Akan diimplementasi di pertemuan 12
        $buku = Buku::findOrFail($id);
        return view('buku.edit', compact('buku'));
    }
 
    /**
     * Memperbarui resource yang dipilih di database.
     */
    public function update(Request $request, string $id)
    {
        // Akan diimplementasi di pertemuan 12
    }
 
    /**
     * Menghapus resource yang dipilih dari database.
     */
    public function destroy(string $id)
    {
        // Akan diimplementasi di pertemuan 12
    }
    
    /**
     * Filter buku berdasarkan kategori.
     */
    public function filterKategori($kategoriNama)
    {
    $bukus = Buku::where('kategori', $kategoriNama)->latest()->get();

    $totalBuku = $bukus->count();
    $bukuTersedia = $bukus->where('stok', '>', 0)->count();
    $bukuHabis = $bukus->where('stok', 0)->count();

    $kategori = Kategori::all(); 

    $tahunList = Buku::select('tahun_terbit')
        ->distinct()
        ->orderBy('tahun_terbit', 'desc')
        ->get();

    return view('buku.index', compact(
        'bukus',
        'totalBuku',
        'bukuTersedia',
        'bukuHabis',
        'kategori',
        'tahunList',
        'kategoriNama' 
    ));
    }

    public function search(Request $request)
    {
    $query = Buku::query();

    if ($request->keyword) {
        $query->where(function ($q) use ($request) {
            $q->where('judul', 'like', "%{$request->keyword}%")
              ->orWhere('pengarang', 'like', "%{$request->keyword}%")
              ->orWhere('penerbit', 'like', "%{$request->keyword}%");
        });
    }

    if ($request->kategori_id) {
        $query->where('kategori_id', $request->kategori_id);
    }

    if ($request->tahun) {
        $query->where('tahun_terbit', $request->tahun);
    }

    if ($request->ketersediaan == 'tersedia') {
        $query->where('stok', '>', 0);
    } elseif ($request->ketersediaan == 'habis') {
        $query->where('stok', 0);
    }

    $allQuery = clone $query;

    $bukus = $query->latest()->get();

    $totalBuku = $allQuery->count();
    $bukuTersedia = (clone $allQuery)->where('stok', '>', 0)->count();
    $bukuHabis = (clone $allQuery)->where('stok', 0)->count();

    $kategori = Kategori::all();

    $tahunList = Buku::select('tahun_terbit')
        ->distinct()
        ->orderBy('tahun_terbit', 'desc')
        ->get();

    return view('buku.index', compact(
        'bukus',
        'totalBuku',
        'bukuTersedia',
        'bukuHabis',
        'kategori',
        'tahunList'
    ));
    }
}