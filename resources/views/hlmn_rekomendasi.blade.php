<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Karyawan</title>
    @vite('resources/css/app.css')
    @vite('resources/js/app.js')
</head>
<body class="bg-gray-100 min-h-screen font-sans">
    <div class="container mx-auto px-6 py-10">
        <!-- Judul -->
        <h1 class="text-3xl font-bold text-center text-gray-800 mb-8">Data Karyawan</h1>

        <!-- Form Data Karyawan -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden border border-gray-200">
            <!-- Header -->
            <div class="bg-blue-500 text-white px-4 py-3">
                <h2 class="font-semibold text-lg">Data Input Karyawan</h2>
            </div>

            <!-- Body -->
            <div class="p-6">
                <form action="{{ route('proses.rekomendasi') }}" method="POST" class="space-y-5">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="nama" class="block text-sm font-medium text-gray-700 mb-1">Nama</label>
                            <input type="text" id="nama" name="nama" class="w-full rounded-md border border-gray-300 shadow-sm p-2 focus:border-blue-400 focus:ring focus:ring-blue-200">
                        </div>
                        <div>
                            <label for="jabatan" class="block text-sm font-medium text-gray-700 mb-1">Jabatan</label>
                            <input type="text" id="jabatan" name="jabatan" class="w-full rounded-md border border-gray-300 shadow-sm p-2 focus:border-blue-400 focus:ring focus:ring-blue-200">
                        </div>
                        <div>
                            <label for="nip" class="block text-sm font-medium text-gray-700 mb-1">NIP</label>
                            <input type="text" id="nip" name="nip" class="w-full rounded-md border border-gray-300 shadow-sm p-2 focus:border-blue-400 focus:ring focus:ring-blue-200">
                        </div>
                        <div>
                            <label for="lama_bekerja" class="block text-sm font-medium text-gray-700 mb-1">Lama Bekerja</label>
                            <input type="text" id="lama_bekerja" name="lama_bekerja" class="w-full rounded-md border border-gray-300 shadow-sm p-2 focus:border-blue-400 focus:ring focus:ring-blue-200">
                        </div>
                        <div>
                            <label for="divisi" class="block text-sm font-medium text-gray-700 mb-1">Divisi</label>
                            <input type="text" id="divisi" name="divisi" class="w-full rounded-md border border-gray-300 shadow-sm p-2 focus:border-blue-400 focus:ring focus:ring-blue-200">
                        </div>
                        <div>
                            <label for="riwayat_pelatihan" class="block text-sm font-medium text-gray-700 mb-1">Riwayat Pelatihan</label>
                            <input type="text" id="riwayat_pelatihan" name="riwayat_pelatihan" class="w-full rounded-md border border-gray-300 shadow-sm p-2 focus:border-blue-400 focus:ring focus:ring-blue-200">
                        </div>
                    </div>

                    <!-- Tombol -->
                    <div class="flex justify-center gap-4 mt-4">
                        <button type="reset" class="bg-blue-500 text-white px-6 py-2 rounded-md shadow hover:bg-blue-600 transition">Reset</button>
                        <button type="submit" class="bg-yellow-400 text-black px-6 py-2 rounded-md shadow hover:bg-yellow-500 transition">Cek</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Hasil Rekomendasi -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden border border-gray-200 mt-8">
            <div class="bg-yellow-300 px-4 py-3">
                <h3 class="font-semibold text-gray-800 text-lg">Hasil Rekomendasi</h3>
            </div>
            <div class="p-6 min-h-[350px] text-gray-700">
                @isset($hasilRekomendasi)
                    <div>
                        {!! $hasilRekomendasi !!}
                    </div>
                @else
                    <p class="text-gray-400 italic">Belum ada hasil rekomendasi...</p>
                @endisset
            </div>
        </div>
    </div>
</body>
</html>
