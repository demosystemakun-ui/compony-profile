<x-guest-layout>

    <style>
        /* ---------- Animasi masuk (staggered, mulai setelah splash) ---------- */
        .pa-in {
            opacity: 0;
            transform: translateY(18px);
            animation: pa-up .7s cubic-bezier(.22, 1, .36, 1) forwards;
            animation-delay: calc(var(--i, 0) * 90ms + 1.15s);
        }
        @keyframes pa-up { to { opacity: 1; transform: translateY(0); } }
        @keyframes pa-pop {
            from { opacity: 0; transform: scale(.5) rotate(-15deg); }
            to   { opacity: 1; transform: scale(1) rotate(0); }
        }
        @keyframes pa-shake {
            10%, 90% { transform: translateX(-2px); }
            20%, 80% { transform: translateX(4px); }
            30%, 50%, 70% { transform: translateX(-6px); }
            40%, 60% { transform: translateX(6px); }
        }
        @keyframes pa-shine {
            from { transform: translateX(-120%) skewX(-20deg); }
            to   { transform: translateX(260%) skewX(-20deg); }
        }
        .pa-shake { animation: pa-shake .5s cubic-bezier(.36, .07, .19, .97) 1.2s both; }

        /* ---------- Badge gembok ---------- */
        .pa-badge {
            width: 52px; height: 52px; margin: 0 auto 16px;
            display: grid; place-items: center; border-radius: 16px; color: #fff;
            background: linear-gradient(135deg, var(--pa-navy-800), var(--pa-navy-700));
            box-shadow: 0 10px 24px -8px rgba(30, 42, 90, .65);
        }
        .pa-badge svg { width: 26px; height: 26px; animation: pa-pop .7s 1.4s cubic-bezier(.34, 1.56, .64, 1) both; }

        /* ---------- Tombol mata ---------- */
        .pa-ico-r { z-index: 5; pointer-events: auto; cursor: pointer; }
        .pa-ico-r svg { pointer-events: none; }
        .pa-hide { display: none !important; }

        /* ---------- Link & tombol ---------- */
        .pa-link {
            text-decoration: none !important;
            background-image: linear-gradient(currentColor, currentColor);
            background-size: 0 1.5px; background-repeat: no-repeat; background-position: 0 100%;
            transition: background-size .25s ease, color .15s;
        }
        .pa-link:hover { background-size: 100% 1.5px; }

        .pa-btn { overflow: hidden; }
        .pa-btn::after {
            content: ""; position: absolute; inset: 0 auto 0 0; width: 35%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,.28), transparent);
            transform: translateX(-120%) skewX(-20deg);
            pointer-events: none;
        }
        .pa-btn:hover:not(:disabled)::after { animation: pa-shine .9s ease; }

        @media (prefers-reduced-motion: reduce) {
            .pa-in, .pa-badge svg, .pa-shake { animation: none !important; opacity: 1 !important; transform: none !important; }
        }
    </style>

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
    <form id="loginForm" method="POST" action="{{ route('login') }}"
          class="pa-form {{ $errors->any() ? 'pa-shake' : '' }}">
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
                       placeholder="Enter your password"
                       required autocomplete="current-password"
                       class="pa-input @error('password') pa-invalid @enderror">

                <button type="button" id="togglePassword" class="pa-ico-r"
                        aria-label="Show password" aria-pressed="false">
                    {{-- Eye --}}
                    <svg id="iconEye" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    {{-- Eye slash --}}
                    <svg id="iconEyeOff" class="pa-hide" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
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
            <button type="submit" id="loginBtn" class="pa-btn">
                <svg id="loginSpin" class="pa-spin pa-hide" viewBox="0 0 24 24" fill="none">
                    <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" opacity=".25"/>
                    <path fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"/>
                </svg>
                <span id="loginLabel">{{ __('Sign In') }}</span>
            </button>
        </div>

        {{-- REGISTER LINK --}}
        @if (Route::has('register'))
            <div class="pa-in" style="--i:5">
                <hr class="pa-divider">
                <p class="pa-foot" style="margin-top:14px">
                    {{ __("Don't have an account?") }}
                    <a href="{{ route('register') }}" class="pa-link">{{ __('Create account') }}</a>
                </p>
            </div>
        @endif
    </form>

    <script>
        (function () {
            var input   = document.getElementById('password');
            var toggle  = document.getElementById('togglePassword');
            var eye     = document.getElementById('iconEye');
            var eyeOff  = document.getElementById('iconEyeOff');
            var form    = document.getElementById('loginForm');
            var btn     = document.getElementById('loginBtn');
            var spin    = document.getElementById('loginSpin');
            var label   = document.getElementById('loginLabel');
            var textIdle    = @js(__('Sign In'));
            var textLoading = @js(__('Signing in...'));

            // Tombol lihat sandi
            toggle.addEventListener('click', function (e) {
                e.preventDefault();
                var show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                eye.classList.toggle('pa-hide', show);
                eyeOff.classList.toggle('pa-hide', !show);
                toggle.setAttribute('aria-pressed', show ? 'true' : 'false');
                toggle.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
                input.focus();
            });

            // Status loading saat submit
            form.addEventListener('submit', function () {
                btn.disabled = true;
                spin.classList.remove('pa-hide');
                label.textContent = textLoading;
            });

            // Reset kalau pengguna menekan tombol Back
            window.addEventListener('pageshow', function () {
                btn.disabled = false;
                spin.classList.add('pa-hide');
                label.textContent = textIdle;
            });
        })();
    </script>

</x-guest-layout>