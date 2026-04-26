<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\Peminjaman;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PeminjamanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $query = Peminjaman::with('barang', 'user')->latest();

        // Jika bukan super-admin, admin, atau staff, hanya lihat milik sendiri (Peminjam)
        if (!auth()->user()->hasAnyRole(['super-admin', 'admin', 'staff'])) {
            $query->where('user_id', auth()->id());
        }

        $peminjamen = $query->paginate(10);

        return view('peminjaman.index', compact('peminjamen'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // CEK: Hanya role peminjam yang boleh melihat form ini
        if (!auth()->user()->hasRole('peminjam')) {
            return redirect()->route('peminjaman.index')->with('error', 'Halaman ini hanya untuk Peminjam.');
        }

        // Hanya tampilkan barang yang stoknya > 0
        $barangs = Barang::where('stok', '>', 0)->get();
        return view('peminjaman.create', compact('barangs'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // CEK: Super Admin & Admin tidak boleh meminjam
        if (auth()->user()->hasAnyRole(['super-admin', 'admin'])) {
            return redirect()->back()->with('error', 'Role Anda (Admin/Super Admin) dilarang melakukan peminjaman barang. Silakan gunakan akun User.');
        }

        $request->validate([
            'barang_id' => 'required|exists:barangs,id',
        ]);

        $barang = Barang::findOrFail($request->barang_id);

        if ($barang->stok <= 0) {
            return redirect()->back()->with('error', 'Stok barang habis!');
        }

        DB::beginTransaction();
        try {
            $peminjaman = new Peminjaman();
            $peminjaman->barang_id = $request->barang_id;
            $peminjaman->user_id = Auth::id();
            $peminjaman->tanggal_pinjam = now();
            $peminjaman->status = 'dipinjam';
            $peminjaman->peminjam = Auth::user()->name;
            $peminjaman->save();

            $barang->stok -= 1;
            $barang->save();

            DB::commit();
            return redirect()->route('peminjaman.index')->with('success', 'Barang berhasil dipinjam. Silakan ambil di gudang.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $peminjaman = Peminjaman::with('barang', 'user')->findOrFail($id);
        return view('peminjaman.show', compact('peminjaman'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $barangs = Barang::all();
        return view('peminjaman.edit', compact('peminjaman', 'barangs'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'status' => 'required|in:dipinjam,dikembalikan',
        ]);

        DB::beginTransaction();

        try {
            // Jika barang berubah, update stok
            if ($peminjaman->barang_id != $request->barang_id) {
                // Kembalikan stok barang lama
                $oldBarang = Barang::findOrFail($peminjaman->barang_id);
                $oldBarang->stok += 1;
                $oldBarang->save();

                // Kurangi stok barang baru
                $newBarang = Barang::findOrFail($request->barang_id);

                if ($newBarang->stok <= 0) {
                    return redirect()
                        ->back()
                        ->with('error', 'Stok barang baru habis!');
                }

                $newBarang->stok -= 1;
                $newBarang->save();

                $peminjaman->barang_id = $request->barang_id;
            }

            // Update status
            $oldStatus = $peminjaman->status;
            $peminjaman->status = $request->status;

            // Jika status berubah dari dipinjam ke dikembalikan
            if ($oldStatus == 'dipinjam' && $request->status == 'dikembalikan') {
                $peminjaman->tanggal_kembali = now();

                // Tambah stok
                $barang = Barang::findOrFail($peminjaman->barang_id);
                $barang->stok += 1;
                $barang->save();
            }

            // Jika status berubah dari dikembalikan ke dipinjam (kembalikan lagi)
            if ($oldStatus == 'dikembalikan' && $request->status == 'dipinjam') {
                $peminjaman->tanggal_kembali = null;

                // Kurangi stok lagi
                $barang = Barang::findOrFail($peminjaman->barang_id);

                if ($barang->stok <= 0) {
                    return redirect()
                        ->back()
                        ->with('error', 'Stok tidak mencukupi!');
                }

                $barang->stok -= 1;
                $barang->save();
            }

            $peminjaman->save();

            DB::commit();

            return redirect()
                ->route('peminjaman.index')
                ->with('success', 'Data berhasil diupdate');
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()
                ->back()
                ->with('error', 'Gagal mengupdate: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        // HANYA Super Admin yang boleh menghapus data peminjaman
        if (!auth()->user()->hasRole('super-admin')) {
            return redirect()->back()->with('error', 'Hanya Super Admin yang dapat menghapus riwayat peminjaman!');
        }

        $peminjaman = Peminjaman::findOrFail($id);

        DB::beginTransaction();
        try {
            // Jika dihapus saat masih dipinjam, kembalikan stok
            if ($peminjaman->status == 'dipinjam' || $peminjaman->status == 'proses_kembali') {
                $barang = Barang::findOrFail($peminjaman->barang_id);
                $barang->stok += 1;
                $barang->save();
            }

            $peminjaman->delete();
            DB::commit();
            return redirect()->route('peminjaman.index')->with('success', 'Data peminjaman berhasil dihapus.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal menghapus: ' . $e->getMessage());
        }
    }

    /**
     * Return borrowed item (Konfirmasi atau Pengajuan)
     */
    public function kembalikan($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $user = auth()->user();

        // JIKA USER BIASA: Mengajukan pengembalian
        if ($user->hasRole('peminjam')) {
            if ($peminjaman->status !== 'dipinjam') {
                return redirect()->back()->with('error', 'Barang ini sudah dalam proses kembali atau sudah selesai.');
            }

            $peminjaman->status = 'proses_kembali';
            $peminjaman->save();

            return redirect()->route('peminjaman.index')->with('success', 'Pengembalian diajukan. Silakan serahkan barang ke Staff Gudang.');
        }

        // JIKA STAFF/ADMIN/SUPER-ADMIN: Mengonfirmasi pengembalian
        if ($user->hasAnyRole(['super-admin', 'admin', 'staff'])) {
            if ($peminjaman->status === 'dikembalikan') {
                return redirect()->back()->with('error', 'Barang ini sudah berstatus dikembalikan.');
            }

            DB::beginTransaction();
            try {
                $peminjaman->status = 'dikembalikan';
                $peminjaman->tanggal_kembali = now();
                $peminjaman->save();

                // Tambah stok kembali
                $barang = Barang::findOrFail($peminjaman->barang_id);
                $barang->stok += 1;
                $barang->save();

                DB::commit();
                return redirect()->route('peminjaman.index')->with('success', 'Pengembalian berhasil dikonfirmasi. Stok barang telah diperbarui.');
            } catch (\Exception $e) {
                DB::rollBack();
                return redirect()->back()->with('error', 'Gagal konfirmasi: ' . $e->getMessage());
            }
        }

        return redirect()->back()->with('error', 'Anda tidak memiliki akses untuk tindakan ini.');
    }

    /**
     * Tolak/Batal Pengembalian (Kembalikan status ke dipinjam)
     */
    public function tolakKembalikan($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        if ($peminjaman->status !== 'proses_kembali') {
            return redirect()->back()->with('error', 'Hanya pengajuan kembali yang bisa dibatalkan.');
        }

        $peminjaman->status = 'dipinjam';
        $peminjaman->save();

        return redirect()->route('peminjaman.index')->with('success', 'Pengajuan pengembalian telah dibatalkan. Status kembali menjadi Dipinjam.');
    }
}
