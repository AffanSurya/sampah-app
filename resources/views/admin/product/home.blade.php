<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Data Sampah Masuk') }}
        </h2>
    </x-slot>
    <!-- Tailwind CSS via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/apexcharts/4.0.0/apexcharts.min.js"
        integrity="sha512-f82EGNY/Wwa6E9g6tKFHoyiaytlgfd0g5gfaOJjSIF6k5T7vqmWrP83iXZdUZoc0DvO3kR4jRpmAZUBt5MhBbA=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/apexcharts/4.0.0/apexcharts.min.css"
        integrity="sha512-e3RSvqXJCnockRd9S0Qe7D2g3Gld0+6Sks/tpU2SGsJrvVHyfTopEf01UHhpGMaoTWqcepzRBKhFqAWJcD8guA=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
    .btn-custom-green {
        background-color: #28a745;
        /* Warna hijau */
        border-color: #28a745;
        /* Warna border */
        color: white;
        /* Warna teks */
    }

    .btn-custom-green:hover {
        background-color: #218838;
        /* Warna hijau lebih gelap untuk efek hover */
        border-color: #1e7e34;
        /* Warna border untuk efek hover */
    }
    </style>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class=" bg-white overflow-hidden shadow-sm sm:rounded-lg mb-4 p-2">
                        <form action="{{ route('admin/products') }}" method="GET">
                            <!-- Filter Bulan -->
                            <label for="month">Pilih Bulan:</label>
                            <select name="month" id="month" class="pt-2 pb-2 rounded"
                                style="padding-right: 35px; padding-left: 25px">
                                <option value="">-- Semua Bulan -- </option>
                                @for ($i = 1; $i <= 12; $i++) <option value="{{ $i }}"
                                    {{ request('month') == $i ? 'selected' : '' }}>
                                    {{ \Carbon\Carbon::create()->month($i)->format('F') }}
                                    </option>
                                    @endfor
                            </select>

                            <!-- Filter Tahun -->
                            <label for="year">Pilih Tahun:</label>
                            <select name="year" id="year" class="pt-2 pb-2 rounded"
                                style="padding-right: 35px; padding-left: 25px">
                                <option value="">-- Semua Tahun --</option>
                                @for ($y = now()->year; $y >= 2000; $y--)
                                <option value="{{ $y }}" {{ request('year') == $y ? 'selected' : '' }}>
                                    {{ $y }}
                                </option>
                                @endfor
                            </select>
                            <button type="submit" class="btn btn-custom-green ps-3 pe-3 rounded p-2">Filter</button>
                        </form>
                    </div>

                    <div class="flex items-center mb-4">
                        <h1 class="text-2xl font-semibold text-gray-700"></h1>
                        <a href="{{ route('admin/products/create') }}"
                            class="px-4 py-2 bg-green-600 text-white rounded shadow hover:bg-green-500 transition mr-4">
                            Sampah Masuk
                        </a>
                        <a href="{{ route('pdf_generator', ['month' => request('month'), 'year' => request('year')]) }}"
                            class="px-4 py-2 bg-red-600 text-white rounded shadow hover:bg-red-400 transition">
                            <i class="fa-solid fa-print"></i> Cetak PDF
                        </a>

                    </div>

                    @if(Session::has('success'))
                    <div class="mb-4 p-4 text-sm text-green-800 bg-green-100 border border-green-300 rounded-lg">
                        {{ Session::get('success') }}
                    </div>
                    @endif

                    <div class="overflow-x-auto">
                        <table class="w-full table-auto border-collapse bg-white shadow-md rounded-lg">
                            <thead class="bg-green-600 text-white text-center">
                                <tr>
                                    <th class="px-4 py-2 text-center">No</th>
                                    <th class="px-4 py-2 text-center">Tanggal</th>
                                    <th class="px-4 py-2 text-center">Lokasi</th>
                                    <th class="px-4 py-2 text-center">Petugas</th>
                                    <th class="px-4 py-2 text-center">Organik</th>
                                    <th class="px-4 py-2 text-center">Anorganik</th>
                                    <th class="px-4 py-2 text-center">Belum Terpilah</th>
                                    <th class="px-4 py-2 text-center">Total</th>
                                    <th class="px-4 py-2 text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($products as $product)
                                <tr class="border-b hover:bg-gray-100">
                                    <td class="px-4 py-2 text-gray-700 text-center">{{ $loop->iteration }}</td>
                                    <td class="px-4 py-2 text-gray-700 text-center">{{ $product->tanggal }}</td>
                                    <td class="px-4 py-2 text-gray-700 text-center">{{ $product->lokasi }}</td>
                                    <td class="px-4 py-2 text-gray-700 text-center">{{ $product->petugas }}</td>
                                    <td class="px-4 py-2 text-gray-700 text-center">{{ $product->organik }} kg</td>
                                    <td class="px-4 py-2 text-gray-700 text-center">{{ $product->anorganik }} kg</td>
                                    <td class="px-4 py-2 text-gray-700 text-center">{{ $product->mix }} kg</td>
                                    <td class="px-4 py-2 text-gray-700 text-center">
                                        {{ $product->organik + $product->anorganik + $product->mix }} kg
                                    </td>

                                    <td class="px-4 py-2 text-center">
                                        <div class="flex justify-center space-x-2">
                                            <a href="{{ route('admin/products/edit', ['id' => $product->id]) }}"
                                                class="px-3 py-1 bg-green-500 text-white rounded shadow hover:bg-green-400 transition">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>
                                            <a href="{{ route('admin/products/delete', ['id' => $product->id]) }}"
                                                class="px-3 py-1 bg-red-600 text-white rounded shadow hover:bg-red-500 transition"
                                                onclick="return confirm('Are you sure?')">
                                                <i class="fas fa-trash"></i> Delete
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="px-4 py-2 text-center text-gray-500">No products found</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>