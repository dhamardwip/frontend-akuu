<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ProductController extends Controller
{
    public function index()
    {
        $baseUrl = env('API_BASE_URL');
        $token = env('API_TOKEN');

        $url = $baseUrl . '/products';

        $response = Http::withToken($token)->get($url);
        $products = $response->json()['data'];
        return view('welcome', compact('products'));
    }
}
