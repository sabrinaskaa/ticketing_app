<x-layouts.guest title="Login | WBK Ticketing">
    <div class="ticketing-auth-wrap grid place-items-center px-4 py-10">
        <div class="card bg-base-100 ticketing-auth-card w-full max-w-md">
            <div class="card-body gap-5 ticketing-auth-body">
                <div class="text-center mb-3">
                    <img src="{{ asset('images/logo-bengkot.png') }}" alt="Logo Bengkot" class="ticketing-auth-logo mx-auto mb-3 rounded-2xl">
                    <h1 class="ticketing-auth-title">WBK Ticketing</h1>
                    <p class="text-sm font-semibold text-slate-700 mt-2">Masuk ke akun</p>
                    <p class="text-sm text-slate-500 mt-1">Masuk ke akun Anda</p>
                </div>
                @if ($errors->any())
                    <div class="alert alert-error text-sm">{{ $errors->first() }}</div>
                @endif
                <form method="POST" action="{{ route('login') }}" class="space-y-4">
                    @csrf
                    <label class="form-control block"><span class="label-text font-medium block mb-2">Email</span><input required autofocus type="email" name="email" value="{{ old('email') }}" autocomplete="username" class="input input-bordered w-full" placeholder="email@example.com"></label>
                    <label class="form-control block"><span class="label-text font-medium block mb-2">Password</span><input required type="password" name="password" autocomplete="current-password" class="input input-bordered w-full" placeholder="••••••••"></label>
                    <label class="label cursor-pointer justify-start gap-3"><input type="checkbox" name="remember" class="checkbox checkbox-sm checkbox-primary"><span class="label-text">Ingat saya</span></label>
                    <button type="submit" class="btn btn-primary ticketing-gradient-btn w-full">Login</button>
                </form>
                <p class="text-sm text-center">Belum memiliki akun? <a href="{{ route('register') }}" class="link link-primary font-bold no-underline">Register</a></p>
            </div>
        </div>
    </div>
</x-layouts.guest>
