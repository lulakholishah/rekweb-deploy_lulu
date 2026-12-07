<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ProductClientController extends Controller
{
    protected string $baseUrl;

    public function __construct()
    {
        $this->baseUrl = rtrim(config('services.api.url'), '/');
    }

    // READ + SEARCH
    public function index(Request $request)
    {
        Log::info('Proses dimulai');
        $search = $request->query('search');

        // Praktik dump() (tanpa menghentikan proses; tambahkan die(); jika ingin berhenti)
        

        try {
            $response = Http::timeout(5)->acceptJson()
                ->get("{$this->baseUrl}/products", array_filter(['search' => $search]));

            if ($response->successful()) {
                $products = $response->json()['data'] ?? [];
                return view('products_client.index', compact('products', 'search'));
            }

            Log::error('Gagal mengambil data produk');
            return view('products_client.index', ['products' => [], 'search' => $search])
                ->with('error', 'Gagal memuat API: ' . $response->status());
        } catch (\Exception $e) {
            Log::error('Gagal mengambil data produk: ' . $e->getMessage());
            return view('products_client.index', ['products' => [], 'search' => $search])
                ->with('error', 'Koneksi ke API gagal: ' . $e->getMessage());
        }
    }

    public function create()
    {
        return view('products_client.create');
    }

    // CREATE
    public function store(Request $request)
    {
        try {
            $response = Http::timeout(5)->acceptJson()
                ->post("{$this->baseUrl}/products", $request->only(['name', 'description', 'price', 'stock']));

            if ($response->successful()) {
                return redirect()->route('client.products.index')
                    ->with('success', $response->json()['message']);
            }

            // Error validasi dari API (status 422)
            if ($response->status() === 422) {
                return back()->withInput()->withErrors($response->json('errors') ?? []);
            }

            return back()->withInput()->with('error', 'Gagal simpan ke API: ' . $response->status());
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Koneksi ke API gagal: ' . $e->getMessage());
        }
    }

    public function edit(string $id)
    {
        Log::debug('Data user:', ['id' => $id]);

        // Praktik dd() (menampilkan isi variabel dan langsung menghentikan eksekusi program)
        

        try {
            $response = Http::timeout(5)->acceptJson()->get("{$this->baseUrl}/products/{$id}");

            if ($response->successful()) {
                $product = $response->json()['data'];
                return view('products_client.edit', compact('product'));
            }

            return redirect()->route('client.products.index')
                ->with('error', 'Produk tidak ditemukan di API.');
        } catch (\Exception $e) {
            return redirect()->route('client.products.index')
                ->with('error', 'Koneksi ke API gagal: ' . $e->getMessage());
        }
    }

    // UPDATE
    public function update(Request $request, string $id)
    {
        try {
            $response = Http::timeout(5)->acceptJson()
                ->put("{$this->baseUrl}/products/{$id}", $request->only(['name', 'description', 'price', 'stock']));

            if ($response->successful()) {
                return redirect()->route('client.products.index')
                    ->with('success', $response->json()['message']);
            }

            if ($response->status() === 422) {
                return back()->withInput()->withErrors($response->json('errors') ?? []);
            }

            return back()->withInput()->with('error', 'Gagal update: ' . $response->status());
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Koneksi ke API gagal: ' . $e->getMessage());
        }
    }

    // DELETE
    public function destroy(string $id)
    {
        try {
            $response = Http::timeout(5)->acceptJson()->delete("{$this->baseUrl}/products/{$id}");

            if ($response->successful()) {
                return redirect()->route('client.products.index')
                    ->with('success', 'Produk berhasil dihapus dari API.');
            }

            return back()->with('error', 'Gagal menghapus data di API.');
        } catch (\Exception $e) {
            return back()->with('error', 'Koneksi ke API gagal: ' . $e->getMessage());
        }
    }
}