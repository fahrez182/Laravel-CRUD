<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Sparepart: {{ $sparepart->nama_part }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="max-w-xl bg-white p-6 shadow sm:rounded-lg">
                <form method="POST" action="{{ route('spareparts.update', $sparepart) }}" class="space-y-6">
                    @csrf
                    @method('PATCH')

                    <div>
                        <x-input-label for="nama_part" value="Nama Part" />
                        <x-text-input id="nama_part" name="nama_part" type="text" class="mt-1 block w-full" :value="old('nama_part', $sparepart->nama_part)" required />
                    </div>

                    <div>
                        <x-input-label for="merk" value="Merk" />
                        <x-text-input id="merk" name="merk" type="text" class="mt-1 block w-full" :value="old('merk', $sparepart->merk)" required />
                    </div>

                    <div>
                        <x-input-label for="stok" value="Stok" />
                        <x-text-input id="stok" name="stok" type="number" class="mt-1 block w-full" :value="old('stok', $sparepart->stok)" required />
                    </div>

                    <div>
                        <x-input-label for="harga" value="Harga" />
                        <x-text-input id="harga" name="harga" type="number" class="mt-1 block w-full" :value="old('harga', $sparepart->harga)" required />
                    </div>

                    <div class="flex items-center gap-4">
                        <x-primary-button>Perbarui Info Sparepart</x-primary-button>
                        <a href="{{ route('spareparts.index') }}" class="text-sm text-gray-600 hover:underline">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
