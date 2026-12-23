<x-layouts.guest title="Register | WBK Ticketing">
    <div class="ticketing-auth-wrap grid place-items-center px-4 py-10">
        <div class="card bg-base-100 ticketing-auth-card w-full max-w-md">
            <div class="card-body gap-4 ticketing-auth-body">
                <div class="text-center mb-3">
                    <img src="{{ asset('images/logo-bengkot.png') }}" alt="Logo Bengkot" class="ticketing-auth-logo mx-auto mb-3 rounded-2xl">
                    <h1 class="ticketing-auth-title">WBK Ticketing</h1>
                    <p class="text-sm font-semibold text-slate-700 mt-2">Daftar akun</p>
                    <p class="text-sm text-slate-500 mt-1">Akun baru otomatis berperan sebagai pembeli.</p>
                </div>
                @if ($errors->any()) <div class="alert alert-error text-sm"><ul class="list-disc pl-4">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div> @endif
                <form method="POST" action="{{ route('register') }}" class="space-y-3">
                    @csrf
                    <label class="block"><span class="label-text block mb-2">Nama lengkap</span><input name="name" value="{{ old('name') }}" required autofocus autocomplete="name" class="input input-bordered w-full" placeholder="Nama lengkap"></label>
                    <label class="block"><span class="label-text block mb-2">Email</span><input name="email" value="{{ old('email') }}" type="email" required autocomplete="username" class="input input-bordered w-full" placeholder="email@example.com"></label>
                    <label class="block"><span class="label-text block mb-2">No. HP (opsional)</span><input name="no_hp" value="{{ old('no_hp') }}" class="input input-bordered w-full" placeholder="0812..."></label>
                    <label class="block"><span class="label-text block mb-2">Password</span><input name="password" type="password" required autocomplete="new-password" class="input input-bordered w-full"></label>
                    <label class="block"><span class="label-text block mb-2">Konfirmasi password</span><input name="password_confirmation" type="password" required autocomplete="new-password" class="input input-bordered w-full"></label>
                    <button type="submit" class="btn btn-primary ticketing-gradient-btn w-full">Register</button>
                </form>
                <p class="text-sm text-center">Sudah punya akun? <a href="{{ route('login') }}" class="link link-primary font-bold no-underline">Login</a></p>
            </div>
        </div>
    </div>
</x-layouts.guest>
