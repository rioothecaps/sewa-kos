<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\Field;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    /**
     * Tampilkan semua jadwal (admin).
     */
    public function index()
    {
        $schedules = Schedule::with('field')->get();
        return view('admin.schedules.index', compact('schedules'));
    }

    /**
     * Tampilkan form pembuatan jadwal.
     */
    public function create()
    {
        $fields = Field::all();
        return view('admin.schedules.create', compact('fields'));
    }

    /**
     * Simpan jadwal baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'field_id'    => 'required|exists:fields,id',
            // Karena kamu memakai value day sebagai "Penyewaan" (Senin, Selasa, Rabu)
            'day'         => 'required|in:Senin,Selasa,Rabu',
            'date'        => 'required|date',
            'is_available'=> 'required|boolean',
            // is_recurring boleh tidak dikirim => cek has
        ]);

        Schedule::create([
            'field_id'    => $request->field_id,
            'day'         => $request->day,
            'date'        => $request->date,
            'is_available'=> $request->is_available ? 1 : 0,
            'is_recurring'=> $request->has('is_recurring') ? 1 : 0,
        ]);

        return redirect()->route('admin.schedules.index')->with('success', 'Jadwal berhasil ditambahkan.');
    }

    /**
     * Tampilkan detail jadwal.
     */
    public function show(Schedule $schedule)
    {
        $schedule->load('field');
        return view('admin.schedules.show', compact('schedule'));
    }

    /**
     * Tampilkan form edit jadwal.
     */
    public function edit(Schedule $schedule)
    {
        $fields = Field::all();
        return view('admin.schedules.edit', compact('schedule', 'fields'));
    }

    /**
     * Update jadwal.
     */
    public function update(Request $request, Schedule $schedule)
    {
        $request->validate([
            'field_id'    => 'required|exists:fields,id',
            'day'         => 'required|in:Senin,Selasa,Rabu',
            'date'        => 'nullable|date',
            'is_available'=> 'required|boolean',
        ]);

        $schedule->update([
            'field_id'    => $request->field_id,
            // 'day'         => $request->day,
            'date'        => $request->date,
            'is_available'=> $request->is_available ? 1 : 0,
            'is_recurring'=> $request->has('is_recurring') ? 1 : 0,
        ]);

        return redirect()->route('admin.schedules.index')->with('success', 'Jadwal berhasil diperbarui.');
    }

    /**
     * Hapus jadwal.
     */
    public function destroy(Schedule $schedule)
    {
        $schedule->delete();
        return redirect()->route('admin.schedules.index')->with('success', 'Jadwal berhasil dihapus.');
    }
}
