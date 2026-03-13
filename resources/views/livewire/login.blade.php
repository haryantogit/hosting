<div>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap');

        .login-page {
            font-family: 'Inter', sans-serif;
            display: flex;
            min-height: 100vh;
            margin: 0;
        }

        /* LEFT SIDE - White with illustration */
        .login-left {
            width: 50%;
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 60px;
        }

        .login-left img {
            max-width: 420px;
            width: 100%;
            height: auto;
            object-fit: contain;
        }

        /* RIGHT SIDE - Blue background */
        .login-right {
            width: 50%;
            background: #1565D8;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 60px;
            position: relative;
            overflow: hidden;
        }

        /* Decorative circles */
        .login-right::before {
            content: '';
            position: absolute;
            bottom: -80px;
            right: -80px;
            width: 350px;
            height: 350px;
            border: 2px solid rgba(255, 255, 255, 0.15);
            border-radius: 50%;
        }

        .login-right::after {
            content: '';
            position: absolute;
            bottom: -40px;
            right: -40px;
            width: 250px;
            height: 250px;
            border: 2px solid rgba(255, 255, 255, 0.1);
            border-radius: 50%;
        }

        /* Form Card */
        .login-card {
            background: #fff;
            border-radius: 20px;
            padding: 50px 40px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
            position: relative;
            z-index: 10;
        }

        .login-card h1 {
            font-size: 32px;
            font-weight: 900;
            color: #1a1a1a;
            margin: 0 0 8px 0;
        }

        .login-card .subtitle {
            font-size: 14px;
            color: #888;
            margin: 0 0 35px 0;
            font-weight: 500;
        }

        /* Input Groups with Icons */
        .input-group {
            position: relative;
            margin-bottom: 20px;
        }

        .input-group .icon {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            width: 20px;
            height: 20px;
            color: #aaa;
        }

        .input-group input {
            width: 100%;
            padding: 16px 18px 16px 50px;
            border: 2px solid #e8e8e8;
            border-radius: 14px;
            font-size: 14px;
            font-family: 'Inter', sans-serif;
            color: #333;
            background: #fff;
            outline: none;
            transition: border-color 0.3s;
            box-sizing: border-box;
        }

        .input-group input:focus {
            border-color: #1565D8;
        }

        .input-group input::placeholder {
            color: #bbb;
            font-weight: 400;
        }

        .login-error {
            font-size: 11px;
            color: #e74c3c;
            margin-top: 4px;
            padding-left: 18px;
            font-weight: 600;
        }

        /* Login Button */
        .login-btn {
            width: 100%;
            padding: 16px;
            background: #1565D8;
            color: #fff;
            border: none;
            border-radius: 14px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            font-family: 'Inter', sans-serif;
            transition: background 0.3s, transform 0.1s;
            margin-top: 10px;
        }

        .login-btn:hover {
            background: #1255b5;
        }

        .login-btn:active {
            transform: scale(0.98);
        }

        /* Forgot Password */
        .forgot-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            font-size: 13px;
            color: #555;
            text-decoration: none;
            font-weight: 600;
        }

        .forgot-link:hover {
            color: #1565D8;
        }

        /* Spinner */
        .spinner {
            display: inline-block;
            width: 18px;
            height: 18px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-top-color: #fff;
            border-radius: 50%;
            animation: spin 0.6s linear infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        /* Responsive */
        @media (max-width: 900px) {
            .login-page {
                flex-direction: column;
            }

            .login-left,
            .login-right {
                width: 100%;
            }

            .login-left {
                padding: 40px 20px;
            }

            .login-left img {
                max-width: 280px;
            }

            .login-right {
                padding: 40px 20px;
            }
        }
    </style>

    <div class="login-page">
        <!-- LEFT: White side with illustration -->
        <div class="login-left">
            <img src="{{ asset('images/work_illustration.png') }}" alt="Work Illustration">
        </div>

        <!-- RIGHT: Blue side with form card -->
        <div class="login-right">
            <div class="login-card">
                <h1>Hello!</h1>
                <p class="subtitle">Login to Get Started</p>

                <form wire:submit="login">
                    <!-- Email -->
                    <div class="input-group">
                        <svg class="icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                        </svg>
                        <input type="email" wire:model="email" placeholder="Email Address">
                        @error('email') <div class="login-error">{{ $message }}</div> @enderror
                    </div>

                    <!-- Password -->
                    <div class="input-group">
                        <svg class="icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                        </svg>
                        <input type="password" wire:model="password" placeholder="Password">
                        @error('password') <div class="login-error">{{ $message }}</div> @enderror
                    </div>

                    <!-- Login Button -->
                    <button type="submit" class="login-btn">
                        <span wire:loading.remove wire:target="login">Login</span>
                        <span wire:loading wire:target="login" class="spinner"></span>
                    </button>
                </form>

                <a href="#" class="forgot-link">Forgot Password</a>
            </div>
        </div>
    </div>
</div>