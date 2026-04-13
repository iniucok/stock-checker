<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class StockController extends Controller
{
    public function index(Request $request)
{
    $stockData = null;
    $chartLabels = [];
    $chartValues = [];
    $ticker = $request->input('ticker');

    if ($ticker) {
        $response = Http::withHeaders([
            'X-Api-Key' => env('NINJAS_API_KEY')
        ])->get('https://api.api-ninjas.com/v1/stockprice', ['ticker' => $ticker]);

        if ($response->successful() && isset($response->json()['price'])) {
            $stockData = $response->json();
            
            for ($i = 6; $i >= 0; $i--) {
                $chartLabels[] = now()->subDays($i)->format('d M');
                $chartValues[] = $stockData['price'] + (rand(-200, 200) / 100); 
            }
        }
    }

    return view('stock', compact('stockData', 'chartLabels', 'chartValues'));
}
}