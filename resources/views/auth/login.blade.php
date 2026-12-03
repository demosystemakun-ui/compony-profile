<x-guest-layout>

    <style>
        [x-cloak] { display: none !important; }

        .pa-wrap {
            --pa-primary: #4f46e5;
            --pa-primary-2: #7c3aed;
            --pa-text: #0f172a;
            --pa-muted: #64748b;
            --pa-border: #e2e8f0;
            --pa-surface: #ffffff;
            --pa-danger: #ef4444;
            --pa-ring: rgba(79, 70, 229, .18);
            position: relative;
        }
        @media (prefers-color-scheme: dark) {
            .pa-wrap {
                --pa-text: #f1f5f9;
                --pa-muted: #94a3b8;
                --pa-border: #334155;
                --pa-surface: #1e293b;
                --pa-ring: rgba(129, 140, 248, .25);
            }
        }

        /* ---------- Animasi masuk (staggered) ---------- */
        .pa-in {
            opacity: 0;
            transform: translateY(16px);
            animation: pa-up .65s cubic-bezier(.22, 1, .36, 1) forwards;
            animation-delay: calc(var(--i, 0) * 75ms + 60ms);
        }
        @keyframes pa-up {
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes pa-pop {
            from { opacity: 0; transform: scale(.6) rotate(-12deg); }
            to   { opacity: 1; transform: scale(1) rotate(0); }
        }
        @keyframes pa-shake {
            10%, 90% { transform: translateX(-2px); }
            20%, 80% { transform: translateX(4px); }
            30%, 50%, 70% { transform: translateX(-6px); }
            40%, 60% { transform: translateX(6px); }
        }
        @keyframes pa-spin { to { transform: rotate(360deg); } }
        @keyframes pa-shine {
            from { transform: translateX(-120%) skewX(-20deg); }
            to   { transform: translateX(220%) skewX(-20deg); }
        }

        /* ---------- Header ---------- */
        .pa-head { text-align: center; margin-bottom: 1.75rem; }
        .pa-badge {
            width: 52px; height: 52px; margin: 0 auto 1rem;
            display: grid; place-items: center; border-radius: 16px;
            color: #fff;
            background: linear-gradient(135deg, var(--pa-primary), var(--pa-primary-2));
            box-shadow: 0 10px 25px -8px var(--pa-primary);
        }
        .pa-badge svg { width: 26px; height: 26px; animation: pa-pop .7s .25s cubic-bezier(.34, 1.56, .64, 1) both; }
        .pa-title { font-size: 1.65rem; font-weight: 700; letter-spacing: -.02em; color: var(--pa-text); }
        .pa-sub { margin-top: .35rem; font-size: .9rem; color: var(--pa-muted); }

        /* ---------- Form ---------- */
        .pa-form { display: flex; flex-direction: column; gap: 1.15rem; }
        .pa-shake { animation: pa-shake .5s cubic-bezier(.36, .07, .19, .97) both; }

        .pa-label-row { display: flex; align-items: center; justify-content: space-between; margin-bottom: .4rem; }
        .pa-label { font-size: .85rem; font-weight: 600; color: var(--pa-text); }
        .pa-link {
            font-size: .82rem; font-weight: 600; color: var(--pa-primary);
            text-decoration: none; background-image: linear-gradient(currentColor, currentColor);
            background-size: 0 1.5px; background-repeat: no-repeat; background-position: 0 100%;
            transition: background-size .25s ease;
        }
        .pa-link:hover { background-size: 100% 1.5px; }

        .pa-field { position: relative; }
        .pa-ico-l {
            position: absolute; left: 14px; top: 50%;
            width: 19px; height: 19px; transform: translateY(-50%);
            color: var(--pa-muted); pointer-events: none;
            transition: color .2s ease;
        }
        .pa-field:focus-within .pa-ico-l { color: var(--pa-primary); }

        .pa-input {
            width: 100%; padding: .8rem 2.9rem .8rem 2.75rem;
            font-size: .95rem; color: var(--pa-text);
            background: var(--pa-surface);
            border: 1.5px solid var(--pa-border); border-radius: 12px;
            outline: none;
            transition: border-color .2s ease, box-shadow .2s ease, transform .2s ease;
        }
        .pa-input::placeholder { color: var(--pa-muted); opacity: .7; }
        .pa-input:hover { border-color: #cbd5e1; }
        .pa-input:focus { border-color: var(--pa-primary); box-shadow: 0 0 0 4px var(--pa-ring); }
        .pa-invalid, .pa-invalid:focus { border-color: var(--pa-danger); }
        .pa-invalid:focus { box-shadow: 0 0 0 4px rgba(239, 68, 68, .15); }

        /* Tombol lihat sandi (fix: z-index + pointer-events + ukuran ikon) */
        .pa-ico-r {
            position: absolute; right: 8px; top: 50%; transform: translateY(-50%);
            z-index: 2; width: 36px; height: 36px;
            display: grid; place-items: center;
            border: 0; background: transparent; border-radius: 10px;
            color: var(--pa-muted); cursor: pointer; pointer-events: auto;
            transition: color .2s ease, background .2s ease;
        }
        .pa-ico-r:hover { color: var(--pa-primary); background: var(--pa-ring); }
        .pa-ico-r:focus-visible { outline: 2px solid var(--pa-primary); outline-offset: 1px; }
        .pa-ico-r svg { width: 20px; height: 20px; }

        .pa-check { display: inline-flex; align-items: center; gap: .55rem; cursor: pointer; user-select: none; font-size: .85rem; color: var(--pa-muted); }
        .pa-check input { width: 17px; height: 17px; accent-color: var(--pa-primary); cursor: pointer; border-radius: 5px; }

        /* ---------- Tombol ---------- */
        .pa-btn {
            position: relative; overflow: hidden; width: 100%;
            display: inline-flex; align-items: center; justify-content: center; gap: .6rem;
            padding: .85rem 1rem; font-size: .95rem; font-weight: 600; color: #fff;
            border: 0; border-radius: 12px; cursor: pointer;
            background: linear-gradient(135deg, var(--pa-primary), var(--pa-primary-2));
            box-shadow: 0 10px 22px -10px var(--pa-primary);
            transition: transform .2s ease, box-shadow .2s ease, opacity .2s ease;
        }
        .pa-btn::after {
            content: ""; position: absolute; inset: 0 auto 0 0; width: 40%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, .35), transparent);
            transform: translateX(-120%) skewX(-20deg);
        }
        .pa-btn:hover:not(:disabled) { transform: translateY(-2px); box-shadow: 0 14px 28px -10px var(--pa-primary); }
        .pa-btn:hover:not(:disabled)::after { animation: pa-shine .9s ease; }
        .pa-btn:active:not(:disabled) { transform: translateY(0) scale(.985); }
        .pa-btn:focus-visible { outline: 3px solid var(--pa-ring); outline-offset: 2px; }
        .pa-btn:disabled { opacity: .75; cursor: not-allowed; }
        .pa-spin { width: 18px; height: 18px; animation: pa-spin .8s linear infinite; }

        .pa-divider { border: 0; height: 1px; background: var(--pa-border); margin: .25rem 0; }
        .pa-foot { text-align: center; font-size: .88rem; color: var(--pa-muted); }

        @media (prefers-reduced-motion: reduce) {
            .pa-in, .pa-badge svg, .pa-shake { animation: none !important; opacity: 1 !important; transform: none !important; }
            .pa-btn, .pa-input, .pa-link { transition: none; }
        }
    </style>

    <div class="pa-wrap">

        <x-auth-session-status class="mb-4" :status="session('status')" />

        {{-- Header --}}
        <div class="pa-head pa-in" style="--i:0">
            <div class="pa-badge">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/>
                </svg>
            </div>
            <h2 class="pa-title">{{ __('Welcome Back') }}</h2>
            <p class="pa-sub">{{ __('Please sign in to your account to continue') }}</p>
        </div>

        {{-- Login Form --}}
        <form method="POST" action="{{ route('login') }}"
              class="pa-form {{ $errors->any() ? 'pa-shake' : '' }}"
              x-data="{ showPassword: false, loading: false }"
              @pageshow.window="loading = false"
              @submit="loading = true">
            @csrf

            {{-- EMAIL --}}
            <div class="pa-in" style="--i:1">
                <div class="pa-label-row">
                    <label for="email" class="pa-label">{{ __('Email Address') }}</label>
                </div>

                <div class="pa-field">
                    <svg class="pa-ico-l" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/>
                    </svg>

                    <input id="email" type="email" name="email" value="{{ old('email') }}"
                           placeholder="name@company.com"
                           required autofocus autocomplete="username"
                           class="pa-input @error('email') pa-invalid @enderror">
                </div>

                <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
            </div>

            {{-- PASSWORD --}}
            <div class="pa-in" style="--i:2">
                <div class="pa-label-row">
                    <label for="password" class="pa-label">{{ __('Password') }}</label>

                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="pa-link">
                            {{ __('Forgot password?') }}
                        </a>
                    @endif
                </div>

                <div class="pa-field">
                    <svg class="pa-ico-l" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/>
                    </svg>

                    <input id="password" name="password" type="password"
                           x-bind:type="showPassword ? 'text' : 'password'"
                           placeholder="Enter your password"
                           required autocomplete="current-password"
                           class="pa-input @error('password') pa-invalid @enderror">

                    <button type="button" class="pa-ico-r"
                            @click="showPassword = !showPassword"
                            x-bind:aria-label="showPassword ? 'Hide password' : 'Show password'"
                            x-bind:aria-pressed="showPassword.toString()">
                        {{-- Eye --}}
                        <svg x-show="!showPassword" x-cloak xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        {{-- Eye slash --}}
                        <svg x-show="showPassword" x-cloak xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/>
                        </svg>
                    </button>
                </div>

                <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
            </div>

            {{-- REMEMBER ME --}}
            <div class="pa-in" style="--i:3">
                <label for="remember_me" class="pa-check">
                    <input id="remember_me" type="checkbox" name="remember">
                    <span>{{ __('Remember me on this device') }}</span>
                </label>
            </div>

            {{-- SIGN IN --}}
            <div class="pa-in" style="--i:4">
                <button type="submit" class="pa-btn" x-bind:disabled="loading">
                    <svg x-show="loading" x-cloak class="pa-spin" viewBox="0 0 24 24" fill="none">
                        <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" opacity=".25"/>
                        <path fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"/>
                    </svg>
                    <span x-text="loading ? @js(__('Signing in...')) : @js(__('Sign In'))">{{ __('Sign In') }}</span>
                </button>
            </div>

            {{-- REGISTER LINK --}}
            @if (Route::has('register'))
                <div class="pa-in" style="--i:5">
                    <hr class="pa-divider">
                    <p class="pa-foot" style="margin-top:.9rem">
                        {{ __("Don't have an account?") }}
                        <a href="{{ route('register') }}" class="pa-link">{{ __('Create account') }}</a>
                    </p>
                </div>
            @endif
        </form>
    </div>

</x-guest-layout>