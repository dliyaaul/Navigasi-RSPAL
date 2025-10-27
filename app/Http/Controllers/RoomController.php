<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Room;
use App\Models\Category;

class RoomController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Mengambil semua ruangan beserta nama kategorinya
        $rooms = Room::with('category')->orderBy('name', 'asc')->paginate(15);
        return view('admin.rooms.index', compact('rooms'));
    }

    /**
     * Menampilkan form untuk membuat ruangan baru.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function create()
    {
        // Ambil semua kategori untuk dropdown
        $categories = Category::orderBy('name', 'asc')->pluck('name', 'id');
        return view('admin.rooms.create', compact('categories'));
    }

    /**
     * Menyimpan ruangan baru ke database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'nullable|string|max:500',
            'maps_url' => 'required|url',
            'category_id' => 'required|exists:categories,id', // Pastikan kategori ada
        ]);

        // Simpan data
        Room::create($request->all());

        return redirect()->route('admin.rooms.index')->with('success', 'Ruangan berhasil ditambahkan!');
    }

    /**
     * Menampilkan detail satu ruangan (opsional).
     *
     * @param  \App\Models\Room  $room
     * @return \Illuminate\Contracts\View\View
     */
    public function show(Room $room)
    {
        return view('admin.rooms.show', compact('room'));
    }

    /**
     * Menampilkan form untuk mengedit ruangan.
     *
     * @param  \App\Models\Room  $room
     * @return \Illuminate\Contracts\View\View
     */
    public function edit(Room $room)
    {
        // Ambil semua kategori untuk dropdown
        $categories = Category::orderBy('name', 'asc')->pluck('name', 'id');
        return view('admin.rooms.edit', compact('room', 'categories'));
    }

    /**
     * Memperbarui data ruangan di database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Room  $room
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Room $room)
    {
        // Validasi input
        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'nullable|string|max:500',
            'maps_url' => 'required|url',
            'category_id' => 'required|exists:categories,id',
        ]);

        // Update data
        $room->update($request->all());

        return redirect()->route('admin.rooms.index')->with('success', 'Ruangan berhasil diperbarui!');
    }

    /**
     * Menghapus ruangan dari database.
     *
     * @param  \App\Models\Room  $room
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Room $room)
    {
        $room->delete();

        return redirect()->route('admin.rooms.index')->with('success', 'Ruangan berhasil dihapus!');
    }
}
