@extends('layouts.SuperAdmin.app')

@section('title', 'Manajemen Admin Laundry')

@section('content')

    @include('partials.SuperAdmin.Navbar')
    @include('partials.SuperAdmin.Sidebar')

    <main class="pt-[72px] pl-64 min-h-screen bg-[#F9FAFB]">
        <div class="p-10 space-y-8">

            {{-- ================= HEADER ================= --}}
            <div>
                <h1 class="text-4xl font-extrabold text-[#14B8A6]">
                    Admin Laundry
                </h1>
                <p class="text-gray-600 mt-1">
                    Kelola status akun admin laundry yang terdaftar
                </p>
            </div>

            {{-- ================= TABLE ================= --}}
            <section class="bg-white rounded-2xl shadow-md overflow-hidden">

                <table class="w-full text-sm">
                    <thead class="bg-[#E0F2FE] text-[#0F766E]">
                        <tr>
                            <th class="px-6 py-4 text-left font-semibold">No</th>
                            <th class="px-6 py-4 text-left font-semibold">Nama Admin</th>
                            <th class="px-6 py-4 text-left font-semibold">Email</th>
                            <th class="px-6 py-4 text-left font-semibold">Nama Laundry</th>
                            <th class="px-6 py-4 text-center font-semibold">Status</th>
                            <th class="px-6 py-4 text-center font-semibold">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y">
                        {{-- Loop dinamis --}}
                        @foreach ($admins as $index => $admin)
                            <tr>
                                <td class="px-6 py-4">{{ $index + 1 }}</td>
                                <td class="px-6 py-4 font-semibold">{{ $admin->nama_layanan }}</td>
                                <td class="px-6 py-4">{{ $admin->email }}</td>
                                <td class="px-6 py-4">{{ $admin->nama_layanan }}</td>
                                <td class="px-6 py-4 text-center">
                                    @if ($admin->status)
                                        <span
                                            class="px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                                            Nonaktif
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <form method="POST"
                                        action="{{ route('superadmin.admin-laundry.update-status', $admin->id) }}"
                                        class="flex items-center justify-center gap-4">
                                        @csrf
                                        @method('PUT')

                                        <label class="flex items-center gap-2 cursor-pointer">
                                            <input type="radio" name="status" value="aktif"
                                                {{ $admin->status ? 'checked' : '' }}
                                                class="text-[#14B8A6] focus:ring-[#14B8A6]">
                                            <span class="text-sm font-medium text-gray-700">Aktif</span>
                                        </label>

                                        <label class="flex items-center gap-2 cursor-pointer">
                                            <input type="radio" name="status" value="nonaktif"
                                                {{ !$admin->status ? 'checked' : '' }}
                                                class="text-red-600 focus:ring-red-600">
                                            <span class="text-sm font-medium text-red-600">Nonaktif</span>
                                        </label>

                                        <button type="submit"
                                            class="ml-4 px-4 py-2 rounded-lg bg-[#14B8A6] text-white text-sm font-semibold hover:bg-[#0F766E] transition">
                                            Simpan
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

            </section>

        </div>
    </main>

@endsection
