<?php

namespace App\Http\Controllers;

use App\Services\WeatherService;
use Illuminate\Support\Facades\Http;


class WeatherController extends Controller
{
    public function showWeather()
    {
        // Ganti dengan API key yang kamu dapatkan dari OpenWeatherMap
        $apiKey = 'e4eef249a39532aff45411e08ed49442';
        $city = 'Jakarta'; // Ganti dengan kota yang diinginkan
        $units = 'metric'; // Untuk mendapatkan suhu dalam Celsius

        try {
            // Mengambil data cuaca dari OpenWeatherMap API dengan verifikasi SSL dinonaktifkan
            $response = Http::withoutVerifying()
                ->get("https://api.openweathermap.org/data/2.5/weather?q={$city}&units={$units}&appid={$apiKey}");

            if ($response->successful()) {
                $weatherData = $response->json();
                $weatherDescription = $weatherData['weather'][0]['description'];
                $weatherIcon = $weatherData['weather'][0]['icon']; // Menambahkan ikon cuaca
                $temperature = $weatherData['main']['temp'];
                
                // Mengembalikan data cuaca sebagai array
                return [
                    'weatherDescription' => $weatherDescription,
                    'temperature' => $temperature,
                    'weatherIcon' => $weatherIcon
                ];
            } else {
                return ['weatherDescription' => 'Data cuaca tidak tersedia', 'temperature' => '-', 'weatherIcon' => '04d']; // Default jika API gagal
            }
        } catch (\Exception $e) {
            // Return default weather jika ada error
            return [
                'weatherDescription' => 'Tidak dapat mengambil data cuaca',
                'temperature' => '-',
                'weatherIcon' => '04d'
            ];
        }
    }
}