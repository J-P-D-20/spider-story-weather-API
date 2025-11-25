<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class WeatherController extends Controller
{
    public function history(){
        $apiKey = 'API_KEY';

        $city = 'Manila';

        //dates
        $endDate = date('Y-m-d');
        $startDate = date('Y-m-d', strtotime('-10 days'));


        $geo = Http::get("https://geocoding-api.open-meteo.com/v1/search?name=Manila&count=1")->json();



        if (empty($geo['results']) || !isset($geo['results'][0]['latitude'], $geo['results'][0]['longitude'])) {
            return response()->json(['error' => 'City not found'], 404);
        }

        $lat = $geo['results'][0]['latitude'];
        $lon = $geo['results'][0]['longitude'];


        $weather = Http::get("https://archive-api.open-meteo.com/v1/archive", [
            'latitude' => $lat,
            'longitude' => $lon,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'daily' => 'temperature_2m_max,temperature_2m_min,precipitation_sum',
            'timezone' => 'auto'
        ])->json();

            return response()->json([
            'city' => $city,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'latitude' => $lat,
            'longitude' => $lon,
            'weather' => $weather 
            ]);

    }
}
