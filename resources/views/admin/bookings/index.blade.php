@extends('layouts.admin')

@section('title', 'Data Booking | Kos')

@section('content')
<div class="flex bg-gray-100 min-h-screen p-6">
    @include('components.sidebar')

    <div class="w-full flex-grow">
        <h1 class="text-3xl text-gray-800 font-bold pb-6">Data Booking</h1>

        <div class="w-full mt-6">
            <div class="bg-white overflow-auto mx-auto rounded-xl shadow-lg" style="max-width: 1300px;">
                <table class="min-w-full text-center border-collapse">
                    <thead class="bg-gradient-to-r from-[#5ae8f2] to-[#3ac6b0] text-white">
                        <tr>
                            <th class="py-3 px-4 uppercase font-semibold text-sm">Kos</th>
                            <th class="py-3 px-4 uppercase font-semibold text-sm">Tanggal Mulai</th>
                            <th class="py-3 px-4 uppercase font-semibold text-sm">Harga</th>
                            <th class="py-3 px-4 uppercase font-semibold text-sm">Lama Sewa</th>
                            <th class="py-3 px-4 uppercase font-semibold text-sm">Total Harga</th>
                            <th class="py-3 px-4 uppercase font-semibold text-sm">Atas Nama</th>
                            <th class="py-3 px-4 uppercase font-semibold text-sm">Nomor Telepon</th>
                            <th class="py-3 px-4 uppercase font-semibold text-sm">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="text-gray-700">
                        @foreach($bookings as $booking)
                        <tr class="border-b hover:bg-[#d1f7f5] transition-colors duration-300">
                            <td class="py-3 px-4">{{ $booking->field->name }}</td>
                            <td class="py-3 px-4">{{ \Carbon\Carbon::parse($booking->date)->format('d/m/Y') }}</td>
                            <td class="py-3 px-4">Rp {{ number_format($booking->field->price_per_hour, 0, ',', '.') }} / hari</td>
                            <td class="py-3 px-4">
                                @if($booking->duration == 30)
                                    1 Bulan (30 Hari)
                                @elseif($booking->duration == 180)
                                    6 Bulan (180 Hari)
                                @elseif($booking->duration == 365)
                                    1 Tahun (365 Hari)
                                @else
                                    {{ $booking->duration }} Hari
                                @endif
                            </td>
                            <td class="py-3 px-4 font-bold text-green-600">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                            <td class="py-3 px-4">{{ $booking->booking_name }}</td>
                            <td class="py-3 px-4">{{ $booking->phone_number }}</td>
                            <td class="py-3 px-4 flex justify-center space-x-2">
                                <form action="{{ route('admin.bookings.destroy', $booking->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus booking ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900 font-semibold px-2 py-1 rounded-lg hover:bg-red-100 transition duration-200">
                                        <i class="fas fa-trash-alt mr-2"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                        @if($bookings->isEmpty())
                        <tr>
                            <td colspan="8" class="py-10 text-gray-500 font-semibold">Belum ada data booking.</td>
                        </tr>
                        @endif
                    </tbody>

                </table>
            </div>
        </div>
    </div>
</div>
@endsection
