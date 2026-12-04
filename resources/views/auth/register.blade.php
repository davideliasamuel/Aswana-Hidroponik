@extends('layouts.app')
@section('title', 'Buat Akun Baru - Aswana Hidroponik')

@section('content')
<div class="fixed inset-0 bg-[#CFE2D4] flex items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white rounded-[36px] shadow-[0_12px_36px_rgba(4,57,39,0.08)] max-w-[390px] w-full px-7 pt-5 pb-7 my-auto flex flex-col items-center">
        
        <div class="w-9 h-[3.5px] bg-[#D1D8D4] rounded-full mb-4"></div>

        <div class="mb-2.5">
            <img src="{{ asset('images/logo.png') }}" alt="Logo Aswana Hidroponik" class="w-16 h-16 object-contain">
        </div>

        <h1 class="text-[22px] font-extrabold text-[#141716] text-center tracking-tight">
            Buat Akun Baru
        </h1>
        <p class="text-center text-[11.5px] text-[#646B68] mt-1 max-w-[260px] leading-[1.45]">
            Mulai kelola perkebunan hidroponik cerdas Anda bersama Aswana Hidroponik.
        </p>

        <div class="w-10 h-[1.5px] bg-[#E2E8E4] my-3.5 rounded-full"></div>

        <form action="{{ route('register') }}" method="POST" class="w-full space-y-3">
            @csrf

            <div>
                <label class="block text-[12px] font-bold text-[#262B28] mb-1">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                    class="w-full bg-[#F2F4F3] focus:bg-white px-4 py-2.5 text-[12.5px] text-[#1A1E1C] placeholder-[#949C98] rounded-[13px] border border-transparent focus:border-[#043927] focus:outline-none transition"
                    placeholder="Aswana Hidroponik">
                @error('name') <p class="text-red-500 text-[10.5px] mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-[12px] font-bold text-[#262B28] mb-1">Kategori Pengguna</label>
                <div class="relative">
                    <select name="role" required
                        class="w-full bg-[#F2F4F3] focus:bg-white px-4 py-2.5 text-[12.5px] text-[#262B28] rounded-[13px] border border-transparent focus:border-[#043927] focus:outline-none appearance-none transition">
                        <option value="" disabled {{ old('role') ? '' : 'selected' }}>Pilih Kategori</option>
                        <option value="owner" {{ old('role') === 'owner' ? 'selected' : '' }}>Owner Kebun</option>
                        <option value="pekerja" {{ old('role') === 'pekerja' ? 'selected' : '' }}>Pekerja Kebun</option>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-4 text-[#262B28]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </div>
                </div>
                @error('role') <p class="text-red-500 text-[10.5px] mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-[12px] font-bold text-[#262B28] mb-1">Kata Sandi</label>
                <input type="password" name="password" required
                    class="w-full bg-[#F2F4F3] focus:bg-white px-4 py-2.5 text-[12.5px] text-[#1A1E1C] placeholder-[#949C98] rounded-[13px] border border-transparent focus:border-[#043927] focus:outline-none transition"
                    placeholder="Buat kata sandi baru...">
                @error('password') <p class="text-red-500 text-[10.5px] mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-[12px] font-bold text-[#262B28] mb-1">Konfirmasi Kata Sandi</label>
                <input type="password" name="password_confirmation" required
                    class="w-full bg-[#F2F4F3] focus:bg-white px-4 py-2.5 text-[12.5px] text-[#1A1E1C] placeholder-[#949C98] rounded-[13px] border border-transparent focus:border-[#043927] focus:outline-none transition"
                    placeholder="Ulangi kata sandi Anda...">
            </div>

            <div class="pt-2">
                <button type="submit"
                    class="w-full bg-[#063B27] hover:bg-[#084D33] text-white text-[13px] font-bold py-3 rounded-[13px] shadow-[0_6px_16px_rgba(6,59,39,0.2)] active:scale-[0.99] transition">
                    Buat Akun
                </button>
            </div>
        </form>

        <div class="w-8 h-[1.5px] bg-[#E2E8E4] mt-3.5 mb-2.5 rounded-full"></div>

        <p class="text-[11.5px] text-center text-[#525855]">
            Sudah punya akun? <a href="{{ route('login') }}" class="text-[#141716] font-extrabold underline hover:text-[#063B27]">Masuk</a>
        </p>

        <div class="w-9 h-[3.5px] bg-[#DCE2DF] rounded-full mt-5"></div>
    </div>
</div>
@endsection