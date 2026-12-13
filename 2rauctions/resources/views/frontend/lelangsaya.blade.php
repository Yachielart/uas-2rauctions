@extends('frontend.layouts.app')

@section('title', 'Lelang Saya - 2RAuctions')

@section('content')
<section class="my-10">
    <div class="container">
        <!-- Header Halaman -->
        <div class="mb-6">
            <h1 class="text-2xl md:text-3xl font-bold text-gray-900">Aktivitas Lelang Saya</h1>
            <p class="text-gray-600 text-sm mt-1">Pantau barang yang Anda jual dan status penawaran lelang yang Anda ikuti.</p>
        </div>

        <!-- Navigasi 2 Tab -->
        <ul class="nav nav-pills gap-2 border-b border-gray-200 pb-4 mb-6" id="lelangSayaTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active px-5 py-2.5 rounded-lg font-medium" id="jual-tab"
                    data-bs-toggle="tab" data-bs-target="#tab-jual" type="button" role="tab"
                    aria-controls="tab-jual" aria-selected="true">
                    Barang yang Saya Jual (2)
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link px-5 py-2.5 rounded-lg font-medium" id="ikut-tab"
                    data-bs-toggle="tab" data-bs-target="#tab-ikut" type="button" role="tab"
                    aria-controls="tab-ikut" aria-selected="false">
                    Lelang yang Saya Ikuti (2)
                </button>
            </li>
        </ul>

        <!-- Konten Tab -->
        <div class="tab-content" id="lelangSayaTabsContent">

            <!-- TAB 1: BARANG YANG SAYA JUAL -->
            <div class="tab-pane fade show active" id="tab-jual" role="tabpanel" aria-labelledby="jual-tab">
                <div class="border border-gray-300 rounded-lg bg-white overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead class="bg-gray-100 text-gray-700 text-sm uppercase">
                                <tr>
                                    <th class="py-3.5 px-4">Barang</th>
                                    <th class="py-3.5 px-4">Harga Awal</th>
                                    <th class="py-3.5 px-4">Bid Tertinggi</th>
                                    <th class="py-3.5 px-4">Total Bid</th>
                                    <th class="py-3.5 px-4">Batas Waktu</th>
                                    <th class="py-3.5 px-4">Status</th>
                                    <th class="py-3.5 px-4 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 text-sm">
                                <!-- Item 1 -->
                                <tr class="hover:bg-gray-50">
                                    <td class="py-4 px-4">
                                        <div class="flex items-center gap-3">
                                            <img src="{{ asset('frontend/assets/images/products/product-img-1.jpg') }}"
                                                alt="Barang 1" class="w-14 h-14 rounded-lg object-cover border border-gray-200">
                                            <div>
                                                <div class="font-semibold text-gray-900">Kamera Mirrorless Sony A6000</div>
                                                <div class="text-xs text-gray-500">Elektronik & Gadget</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-4 px-4 text-gray-700">Rp 4.500.000</td>
                                    <td class="py-4 px-4 font-bold text-green-600">Rp 5.150.000</td>
                                    <td class="py-4 px-4">
                                        <span class="px-2.5 py-1 text-xs font-medium bg-gray-100 text-gray-800 rounded-full">
                                            8 Bid
                                        </span>
                                    </td>
                                    <td class="py-4 px-4 text-gray-600">15 Des 2026, 20:00</td>
                                    <td class="py-4 px-4">
                                        <span class="px-2.5 py-1 text-xs font-semibold bg-green-100 text-green-700 rounded-full">
                                            Berlangsung
                                        </span>
                                    </td>
                                    <td class="py-4 px-4 text-center">
                                        <div class="inline-flex gap-2">
                                            <button type="button" data-bs-toggle="modal" data-bs-target="#quickViewModal"
                                                class="btn btn-sm border border-gray-300 text-gray-700 hover:bg-gray-100">
                                                Detail
                                            </button>
                                            <button type="button" onclick="return confirm('Tutup lelang dan tetapkan penawar tertinggi sebagai pemenang?')"
                                                class="btn btn-sm bg-green-600 text-white hover:bg-green-700">
                                                Tutup Lelang
                                            </button>
                                        </div>
                                    </td>
                                </tr>

                                <!-- Item 2 -->
                                <tr class="hover:bg-gray-50">
                                    <td class="py-4 px-4">
                                        <div class="flex items-center gap-3">
                                            <img src="{{ asset('frontend/assets/images/products/product-img-2.jpg') }}"
                                                alt="Barang 2" class="w-14 h-14 rounded-lg object-cover border border-gray-200">
                                            <div>
                                                <div class="font-semibold text-gray-900">Jam Tangan Vintage Seiko</div>
                                                <div class="text-xs text-gray-500">Barang Koleksi & Antik</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-4 px-4 text-gray-700">Rp 1.200.000</td>
                                    <td class="py-4 px-4 font-bold text-gray-900">Rp 1.850.000</td>
                                    <td class="py-4 px-4">
                                        <span class="px-2.5 py-1 text-xs font-medium bg-gray-100 text-gray-800 rounded-full">
                                            11 Bid
                                        </span>
                                    </td>
                                    <td class="py-4 px-4 text-gray-600">12 Des 2026, 18:00</td>
                                    <td class="py-4 px-4">
                                        <span class="px-2.5 py-1 text-xs font-semibold bg-gray-200 text-gray-700 rounded-full">
                                            Selesai
                                        </span>
                                    </td>
                                    <td class="py-4 px-4 text-center">
                                        <span class="text-xs text-gray-500">Pemenang: <strong>Budi S.</strong></span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- TAB 2: LELANG YANG SAYA IKUTI -->
            <div class="tab-pane fade" id="tab-ikut" role="tabpanel" aria-labelledby="ikut-tab">
                <div class="border border-gray-300 rounded-lg bg-white overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead class="bg-gray-100 text-gray-700 text-sm uppercase">
                                <tr>
                                    <th class="py-3.5 px-4">Barang Lelang</th>
                                    <th class="py-3.5 px-4">Bid Anda</th>
                                    <th class="py-3.5 px-4">Bid Tertinggi Saat Ini</th>
                                    <th class="py-3.5 px-4">Sisa Waktu</th>
                                    <th class="py-3.5 px-4">Posisi Anda</th>
                                    <th class="py-3.5 px-4 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 text-sm">
                                <!-- Bid 1: Unggul -->
                                <tr class="hover:bg-gray-50">
                                    <td class="py-4 px-4">
                                        <div class="flex items-center gap-3">
                                            <img src="{{ asset('frontend/assets/images/products/product-img-3.jpg') }}"
                                                alt="Sepeda Lipat" class="w-14 h-14 rounded-lg object-cover border border-gray-200">
                                            <div>
                                                <div class="font-semibold text-gray-900">Sepeda Lipat Brompton M6L</div>
                                                <div class="text-xs text-gray-500">Penjual: Ahmad Fauzi</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-4 px-4 font-semibold text-gray-900">Rp 18.500.000</td>
                                    <td class="py-4 px-4 font-bold text-green-600">Rp 18.500.000</td>
                                    <td class="py-4 px-4 text-gray-600">14 Des 2026, 21:00</td>
                                    <td class="py-4 px-4">
                                        <span class="px-2.5 py-1 text-xs font-semibold bg-green-100 text-green-700 rounded-full">
                                            Unggul (Tertinggi)
                                        </span>
                                    </td>
                                    <td class="py-4 px-4 text-center">
                                        <button type="button" data-bs-toggle="modal" data-bs-target="#quickViewModal"
                                            class="btn btn-sm border border-gray-300 text-gray-700 hover:bg-gray-100">
                                            Lihat Lelang
                                        </button>
                                    </td>
                                </tr>

                                <!-- Bid 2: Tersalip -->
                                <tr class="hover:bg-gray-50">
                                    <td class="py-4 px-4">
                                        <div class="flex items-center gap-3">
                                            <img src="{{ asset('frontend/assets/images/products/product-img-4.jpg') }}"
                                                alt="Laptop Gaming" class="w-14 h-14 rounded-lg object-cover border border-gray-200">
                                            <div>
                                                <div class="font-semibold text-gray-900">Laptop ASUS ROG Zephyrus G14</div>
                                                <div class="text-xs text-gray-500">Penjual: Rina Kartika</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-4 px-4 font-semibold text-gray-700">Rp 11.200.000</td>
                                    <td class="py-4 px-4 font-bold text-red-600">Rp 11.500.000</td>
                                    <td class="py-4 px-4 text-gray-600">14 Des 2026, 19:30</td>
                                    <td class="py-4 px-4">
                                        <span class="px-2.5 py-1 text-xs font-semibold bg-yellow-100 text-yellow-800 rounded-full">
                                            Tersalip
                                        </span>
                                    </td>
                                    <td class="py-4 px-4 text-center">
                                        <button type="button" data-bs-toggle="modal" data-bs-target="#quickViewModal"
                                            class="btn btn-sm bg-green-600 text-white hover:bg-green-700">
                                            Naikkan Bid
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
@endsection

@push('styles')
<style>
    #lelangSayaTabs .nav-link {
        color: #374151;
        background-color: #f3f4f6;
        border: 1px solid #e5e7eb;
    }
    #lelangSayaTabs .nav-link.active {
        color: #ffffff;
        background-color: #0aad0a;
        border-color: #0aad0a;
    }
</style>
@endpush