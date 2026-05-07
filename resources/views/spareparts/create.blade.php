<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Tambah Sparepart Baru</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="max-w-xl bg-white p-6 shadow sm:rounded-lg">
                <form method="POST" action="{{ route('spareparts.store') }}" class="space-y-6">
                    @csrf
                    <div>
                        <x-input-label for="nama_part" value="Nama Part" />
                        <x-text-input id="nama_part" name="nama_part" type="text" class="mt-1 block w-full" :value="old('nama_part')" required />
                        <x-input-error :messages="$errors->get('nama_part')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="merk" value="Merk" />
                        <x-text-input id="merk" name="merk" type="text" class="mt-1 block w-full" :value="old('merk')" required />
                        <x-input-error :messages="$errors->get('merk')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="stok" value="Stok" />
                        <x-text-input id="stok" name="stok" type="number" class="mt-1 block w-full" :value="old('stok')" required />
                        <x-input-error :messages="$errors->get('stok')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="harga" value="Harga" />
                        <x-text-input id="harga" name="harga" type="number" class="mt-1 block w-full" :value="old('harga')" required />
                        <x-input-error :messages="$errors->get('harga')" class="mt-2" />
                    </div>

                    <div class="flex items-center gap-4">
                        <x-primary-button>Simpan Info Sparepart</x-primary-button>
                        <a href="{{ route('spareparts.index') }}" class="text-sm text-gray-600 hover:underline">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
