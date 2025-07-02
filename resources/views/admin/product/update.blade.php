<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
            {{ __('Edit Data') }}
        </h2>
    </x-slot>
    <script src="https://cdn.tailwindcss.com"></script>
    <div class="py-12 min-h-screen bg-gray-100">
        <div class="max-w-full mx-auto px-6 lg:px-16">
            <div class="bg-white shadow-lg rounded-lg">
                <div class="p-8 text-gray-800">
                    <h1 class="text-2xl font-bold mb-6 text-center">Edit Data</h1>
                    <hr class="mb-8" />
                    @if (session()->has('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                        {{ session('error') }}
                    </div>
                    @endif

                    <form action="{{ route('admin/products/update', $product->id) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div>
                                <label for="tanggal" class="block text-sm font-medium text-gray-700">Tanggal</label>
                                <input type="date" name="tanggal" id="tanggal"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-green-300"
                                    value="{{ $product->tanggal }}">
                                @error('tanggal')
                                <span class="text-sm text-red-600">{{ $message }}</span>
                                @enderror
                            </div>
                            <div>
                                <label for="lokasi" class="block text-sm font-medium text-gray-700">Lokasi</label>
                                <select name="lokasi" id="lokasi"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring focus:ring-green-300 pt-2 pb-2 ps-3">
                                    <option value="" disabled>Pilih Lokasi</option>
                                    <option value="Dusun Kopek"
                                        {{ $product->lokasi == 'Dusun Kopek' ? 'selected' : '' }}>Dusun Kopek</option>
                                    <option value="Dusun Slagreng"
                                        {{ $product->lokasi == 'Dusun Slagreng' ? 'selected' : '' }}>Dusun Slagreng
                                    </option>
                                    <option value="Dusun Sampung"
                                        {{ $product->lokasi == 'Dusun Sampung' ? 'selected' : '' }}>Dusun Sampung
                                    </option>
                                    <option value="Dusun Kwarigan"
                                        {{ $product->lokasi == 'Dusun Kwarigan' ? 'selected' : '' }}>Dusun Kwarigan
                                    </option>
                                </select>
                                @error('lokasi')
                                <span class="text-sm text-red-600">{{ $message }}</span>
                                @enderror
                            </div>

                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div>
                                <label for="petugas" class="block text-sm font-medium text-gray-700">Petugas</label>
                                <input type="text" name="petugas" id="petugas"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring focus:ring-green-300"
                                    value="{{ $product->petugas }}" placeholder="Petugas">
                                @error('petugas')
                                <span class="text-sm text-red-600">{{ $message }}</span>
                                @enderror
                            </div>
                            <div>
                                <label for="organik" class="block text-sm font-medium text-gray-700">Organik</label>
                                <input type="text" name="organik" id="organik"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring focus:ring-green-300"
                                    value="{{ $product->organik }}" placeholder="Organik">
                                @error('organik')
                                <span class="text-sm text-red-600">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div>
                                <label for="anorganik" class="block text-sm font-medium text-gray-700">Anorganik</label>
                                <input type="text" name="anorganik" id="anorganik"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring focus:ring-green-300"
                                    value="{{ $product->anorganik }}" placeholder="Anorganik">
                                @error('anorganik')
                                <span class="text-sm text-red-600">{{ $message }}</span>
                                @enderror
                            </div>
                            <div>
                                <label for="mix" class="block text-sm font-medium text-gray-700">Campur</label>
                                <input type="text" name="mix" id="mix"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring focus:ring-green-300"
                                    value="{{ $product->mix }}" placeholder="Campur">
                                @error('mix')
                                <span class="text-sm text-red-600">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="mt-6">
                            <button type="submit"
                                class="w-full bg-green-500 text-white px-6 py-3 rounded shadow hover:bg-green-600 transition">
                                Update Data
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>