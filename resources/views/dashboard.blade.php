<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard Inventori Barang') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">

                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100">
                    Halo, {{ Auth::user()->name }} 👋
                </h3>
                <p class="text-gray-600 dark:text-gray-400 mt-1">
                    Selamat datang di Sistem Manajemen Inventori.
                </p>

                @if(Auth::user()->role === 'admin')
                    <div class="mt-6">
                        <h4 class="font-semibold text-gray-700 dark:text-gray-200 mb-3">
                            📦 Statistik Data Barang
                        </h4>

                        @php
                            $totalBarang = \App\Models\Barang::count();
                        @endphp

                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                            <div class="p-4 bg-blue-50 dark:bg-gray-700 rounded-lg shadow">
                                <p class="text-sm text-gray-500 dark:text-gray-400">Total Barang</p>
                                <p class="text-2xl font-bold text-blue-600 dark:text-blue-300">{{ $totalBarang }}</p>
                            </div>

                            <div class="p-4 bg-green-50 dark:bg-gray-700 rounded-lg shadow">
                                <p class="text-sm text-gray-500 dark:text-gray-400">Role</p>
                                <p class="text-2xl font-bold text-green-600 dark:text-green-300">
                                    {{ ucfirst(Auth::user()->role) }}
                                </p>
                            </div>
                        </div>

                        <div class="mt-6">
                            <a href="{{ route('barang.index') }}"
                               class="inline-block px-5 py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-md">
                                Kelola Data Barang →
                            </a>
                        </div>
                    </div>
                @else
                    <div class="mt-6">
                        <h4 class="font-semibold text-gray-700 dark:text-gray-200 mb-3">
                            📋 Menu Pengguna
                        </h4>

                        <p class="text-gray-600 dark:text-gray-400 mb-4">
                            Kamu bisa melihat data barang yang tersedia di sistem.
                        </p>

                        <a href="{{ route('barang.index') }}"
                           class="inline-block px-5 py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-md">
                            Lihat Data Barang →
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

<a href="{{ route('barang.index') }}" class="btn btn-primary">Lihat Barang</a>

@if(auth()->user()->role === 'admin')
    <a href="{{ route('barang.create') }}" class="btn btn-success">Tambah Barang</a>
@endif

</x-app-layout>
