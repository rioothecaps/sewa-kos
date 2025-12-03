@extends('layouts.admin')

@section('title', 'Data Jadwal Kos | Kos')

@section('content')
<div class="flex bg-[#d1f7f5] min-h-screen p-6">
    @include('components.sidebar')

    <div class="w-full flex-grow">
        <h1 class="text-3xl text-gray-800 font-bold pb-6">Data Jadwal Kos</h1>

        <div class="mb-4">
            <a href="{{ route('admin.schedules.create') }}"
               class="inline-flex items-center bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600 transition-colors duration-300">
                <i class="fas fa-plus mr-2"></i> Tambah Jadwal
            </a>
        </div>

        <div class="w-full mt-6">
            <div class="overflow-auto mx-auto rounded-xl shadow-lg" style="max-width: 1200px;">

                <table class="min-w-full text-center border-collapse">
                    <thead class="bg-gradient-to-r from-green-300 to-green-400 text-white">
                        <tr>
                            <th class="py-3 px-4 uppercase font-semibold text-sm">Kos</th>
                            <th class="py-3 px-4 uppercase font-semibold text-sm">Durasi Sewa</th>
                            <th class="py-3 px-4 uppercase font-semibold text-sm">Tanggal Pemesanan</th>
                            <th class="py-3 px-4 uppercase font-semibold text-sm">Berulang</th>
                            <th class="py-3 px-4 uppercase font-semibold text-sm">Ketersediaan</th>
                            <th class="py-3 px-4 uppercase font-semibold text-sm">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="text-gray-700">
                        @foreach($schedules as $schedule)
                        <tr class="border-b hover:bg-green-100 transition-colors duration-300">

                            <!-- Nama Kos -->
                            <td class="py-3 px-4 font-medium">{{ $schedule->field->name }}</td>

                            <!-- Durasi Sewa -->
                            <td class="py-3 px-4">
                                @if($schedule->day == 'Senin')
                                    1 Bulan
                                @elseif($schedule->day == 'Selasa')
                                    6 Bulan
                                @elseif($schedule->day == 'Rabu')
                                    1 Tahun
                                @else
                                    -
                                @endif
                            </td>

                            <!-- Tanggal Pemesanan -->
                            <td class="py-3 px-4">
                                @if($schedule->date)
                                    {{ \Carbon\Carbon::parse($schedule->date)->format('d M Y') }}
                                @else
                                    <span class="text-red-500 font-semibold">Belum Ditetapkan</span>
                                @endif
                            </td>

                            <!-- Jadwal berulang -->
                            <td class="py-3 px-4">
                                @if($schedule->is_recurring)
                                    <span class="text-green-600 font-semibold">Ya</span>
                                @else
                                    <span class="text-red-500 font-semibold">Tidak</span>
                                @endif
                            </td>

                            <!-- Status Ketersediaan -->
                            <td class="py-3 px-4">
                                @if($schedule->is_available)
                                    <span class="text-green-600 font-semibold">Tersedia</span>
                                @else
                                    <span class="text-red-500 font-semibold">Tidak Tersedia</span>
                                @endif
                            </td>

                            <!-- Aksi -->
                            <td class="py-3 px-4 flex justify-center space-x-2">
                                <a href="{{ route('admin.schedules.show', $schedule->id) }}"
                                   class="text-white bg-blue-500 px-3 py-1 rounded hover:bg-blue-600 transition duration-200">
                                    <i class="fas fa-eye mr-1"></i> View
                                </a>

                                <a href="{{ route('admin.schedules.edit', $schedule->id) }}"
                                   class="text-white bg-yellow-400 px-3 py-1 rounded hover:bg-yellow-500 transition duration-200">
                                    <i class="fas fa-edit mr-1"></i> Edit
                                </a>

                                <form action="{{ route('admin.schedules.destroy', $schedule->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus jadwal ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-white bg-red-500 px-3 py-1 rounded hover:bg-red-600 transition duration-200">
                                        <i class="fas fa-trash-alt mr-1"></i> Hapus
                                    </button>
                                </form>
                            </td>

                        </tr>
                        @endforeach

                        @if($schedules->isEmpty())
                        <tr>
                            <td colspan="6" class="py-10 text-gray-600 font-semibold">Belum ada jadwal.</td>
                        </tr>
                        @endif

                    </tbody>

                </table>

            </div>
        </div>
    </div>
</div>
@endsection
