<section class="bg-white py-20">
    <div id="partner" class="max-w-7xl mx-auto px-6" x-data="{ open: false }">

        <h2 class="text-3xl lg:text-4xl font-extrabold text-[#14B8A6] mb-12 text-center font-manrope">
            Laundry yang Telah Bergabung
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-10">

            @forelse ($laundries as $laundry)
                {{-- 4 pertama tampil langsung --}}
                <template x-if="{{ $loop->index }} < 4">
                    <a href="{{ route('user.laundry.detail', $laundry->id) }}"
                        class="group border border-[#E5E7EB] rounded-xl overflow-hidden hover:shadow-lg transition duration-300">

                        <img src="{{ $laundry->foto_laundry ? asset('storage/' . $laundry->foto_laundry) : asset('images/TempatLaundry.jpeg') }}"
                            alt="{{ $laundry->nama_laundry }}" class="w-full h-56 object-cover">

                        <div class="p-6">
                            <div class="flex items-center mb-2 text-[#F97316]">
                                @php $fullStar = floor($laundry->rating); @endphp
                                @for ($i = 1; $i <= 5; $i++)
                                    {{ $i <= $fullStar ? '★' : '☆' }}
                                @endfor
                            </div>

                            <h3 class="text-xl font-semibold text-[#14B8A6] mb-1">
                                {{ $laundry->nama_laundry }}
                            </h3>

                            <p class="text-sm text-[#111827]">
                                {{ $laundry->nama_jalan }}
                            </p>
                        </div>
                    </a>
                </template>

                {{-- Sisanya masuk dropdown --}}
                <template x-if="{{ $loop->index }} >= 4">
                    <div x-show="open" x-transition>
                        <a href="{{ route('user.laundry.detail', $laundry->id) }}"
                            class="group border border-[#E5E7EB] rounded-xl overflow-hidden hover:shadow-lg transition duration-300 block">

                            <img src="{{ $laundry->foto_laundry ? asset('storage/' . $laundry->foto_laundry) : asset('images/TempatLaundry.jpeg') }}"
                                alt="{{ $laundry->nama_laundry }}" class="w-full h-56 object-cover">

                            <div class="p-6">
                                <div class="flex items-center mb-2 text-[#F97316]">
                                    @php $fullStar = floor($laundry->rating); @endphp
                                    @for ($i = 1; $i <= 5; $i++)
                                        {{ $i <= $fullStar ? '★' : '☆' }}
                                    @endfor
                                </div>

                                <h3 class="text-xl font-semibold text-[#14B8A6] mb-1">
                                    {{ $laundry->nama_laundry }}
                                </h3>

                                <p class="text-sm text-[#111827]">
                                    {{ $laundry->nama_jalan }}
                                </p>
                            </div>
                        </a>
                    </div>
                </template>
            @empty
                <p class="col-span-2 text-center text-gray-500">
                    Belum ada laundry yang terdaftar.
                </p>
            @endforelse
        </div>

        {{-- Button Dropdown --}}
        @if ($laundries->count() > 4)
            <div class="text-center mt-10">
                <button @click="open = !open"
                    class="px-6 py-3 bg-[#14B8A6] text-white font-semibold rounded-lg hover:bg-[#0d9488] transition">

                    <span x-show="!open">Lihat Laundry Lainnya</span>
                    <span x-show="open">Sembunyikan</span>
                </button>
            </div>
        @endif

    </div>
</section>
