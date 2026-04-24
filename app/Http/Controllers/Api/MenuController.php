<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    /**
     * Menampilkan semua data menu
     */
    public function index()
    {
        // ambil semua data dari database
        $menu = Menu::all();

        // mengecek data
        if ($menu->isEmpty()) {
            return response()->json([
                'message' => 'Data menu masih kosong',
                'data' => []
            ], 200);
        }

        // MEnampilkan data yang
        return response()->json([
            'message' => 'Berhasil mengambil data menu',
            'data' => $menu
        ], 200);
    }

    /**
     * Menambahkan menu baru
     */
    public function store(Request $request)
    {
        // validasi input
        $request->validate([
            'menu' => 'required', // nama wajib diisi
            'harga' => 'required|numeric' // harga harus angka
        ]);

        // simpan data ke database
        $menu = Menu::create([
            'menu' => $request->menu,
            'harga' => $request->harga
        ]);

        // response jika berhasil
        return response()->json([
            'message' => 'Menu berhasil ditambahkan',
            'data' => $menu
        ], 201);
    }

    /**
     * Menghapus menu berdasarkan ID
     */
    public function destroy($id)
    {
        $menu = Menu::find($id);

        //Mengecek apakah data ada
        if (!$menu) {
            return response()->json([
                'message' => 'Menu tidak ditemukan'
            ], 404);
        }

        $menu->delete();

        return response()->json([
            'message' => 'Menu berhasil dihapus'
        ], 200);
    }
}