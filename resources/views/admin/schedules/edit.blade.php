@extends('layouts.admin')

@section('title', 'Edit Jadwal | Kos')

@section('content')
    <div class="flex">
        @include('components.sidebar') <!-- Sidebar -->

        <div class="w-full flex-grow p-6">
            <h1 class="text-3xl text-black pb-6">Edit Jadwal</h1>

            <div class="w-full mt-6">
                <div class="bg-white p-4 rounded-lg shadow-md">
                    <form action="{{ route('admin.schedules.update', $schedule->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
    <label for="field_id" class="block text-gray-700 text-sm font-bold mb-2">Pilih Kos:</label>
    <select name="field_id" id="field_id" required
        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">

        @foreach($fields as $field)
            <option value="{{ $field->id }}" {{ $schedule->field_id == $field->id ? 'selected' : '' }}>
                {{ $field->name }}
            </option>
        @endforeach
    </select>
</div>

<div class="mb-4">
    <label for="day" class="block text-gray-700 text-sm font-bold mb-2">Penyewaan</label>
    <select name="day" id="day" required
        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">

        <option value="Senin"  {{ $schedule->day == 'Senin' ? 'selected' : '' }}>1 Bulan</option>
        <option value="Selasa" {{ $schedule->day == 'Selasa' ? 'selected' : '' }}>6 Bulan</option>
        <option value="Rabu"   {{ $schedule->day == 'Rabu' ? 'selected' : '' }}>1 Tahun</option>

    </select>
</div>

<div class="mb-4">
    <label for="date" class="block text-gray-700 text-sm font-bold mb-2">Tanggal Pemesanan:</label>
    <input type="date" name="date" id="date"
           value="{{ old('date', $schedule->date) }}"
           required
           class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
</div>

<div class="mb-4">
    <label for="is_recurring">Jadwal Berulang:</label>
    <input type="checkbox" name="is_recurring" id="is_recurring" value="1"
           {{ $schedule->is_recurring ? 'checked' : '' }}>
</div>

<div class="mb-4">
    <label for="is_available" class="block text-gray-700 text-sm font-bold mb-2">Ketersediaan:</label>
    <select name="is_available" id="is_available" required
        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">

        <option value="1" {{ $schedule->is_available ? 'selected' : '' }}>Tersedia</option>
        <option value="0" {{ !$schedule->is_available ? 'selected' : '' }}>Tidak Tersedia</option>
    </select>
</div>


                        <div class="flex justify-end">
                            <button type="submit" class="inline-flex items-center bg-[#5ae8f2] text-white px-4 py-2 rounded hover:bg-[#5ae8f2]">
                                <i class="fas fa-save mr-2"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
