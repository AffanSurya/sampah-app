<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Grafik Sampah Masuk') }}
        </h2>
    </x-slot>
    <script src="https://cdn.tailwindcss.com"></script>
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

            <div class=" bg-white overflow-hidden shadow-sm sm:rounded-lg mb-4 p-2">
                <form action="{{ route('admin/dashboard') }}" method="GET">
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

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h1>Grafik Sampah Masuk</h1>
                    <div id="chart"></div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mt-4">
                <div class="p-6 text-gray-900">
                    <h1 class="text-2xl font-semibold">Data Sampah</h1>

                    @if(Session::has('success'))
                    <div class="mb-4 p-4 text-sm text-green-800 bg-green-100 border border-green-300 rounded-lg">
                        {{ Session::get('success') }}
                    </div>
                    @endif

                    <div class="overflow-x-auto mt-4">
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
    </div>

    <script>
    // Ambil data dari controller
    var labels = @json($labels); // Nama barang
    var jumlahMasuk = @json($jumlahMasuk); // Jumlah barang masuk
    var jumlahKeluar = @json($jumlahKeluar); // Jumlah barang keluar
    var mix = @json($mix); // Jumlah barang keluar

    var options = {
        series: [{
                name: 'Organik',
                data: jumlahMasuk, // Data jumlah masuk
            }, {
                name: 'Anorganik',
                data: jumlahKeluar, // Data jumlah keluar
            },
            {
                name: 'Mix',
                data: mix,
            },
        ],
        chart: {
            type: 'bar',
            height: 350,
        },
        plotOptions: {
            bar: {
                horizontal: false,
                columnWidth: '55%',
                endingShape: 'rounded',
            },
        },
        dataLabels: {
            enabled: false,
        },
        stroke: {
            show: true,
            width: 2,
            colors: ['transparent'],
        },
        xaxis: {
            categories: labels, // Nama barang
        },
        yaxis: {
            title: {
                text: 'Data Sampah',
            },
        },
        fill: {
            opacity: 1,
        },
        tooltip: {
            y: {
                formatter: function(val) {
                    return val + " Kg";
                },
            },
        },
    };

    var chart = new ApexCharts(document.querySelector("#chart"), options);
    chart.render();
    </script>


</x-app-layout>