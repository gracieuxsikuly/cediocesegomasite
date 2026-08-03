<div class="auth-eucharist-bg min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 px-4">
    <style>
        .auth-eucharist-bg {
            position: relative;
            background-image:
                linear-gradient(rgba(8, 12, 24, 0.62), rgba(8, 12, 24, 0.72)),
                url("{{ asset('asset_frontend/images/login-eucharist-bg.jpg') }}");
            background-size: cover;
            background-position: center center;
            background-repeat: no-repeat;
            background-attachment: fixed;
        }

        .auth-eucharist-card {
            backdrop-filter: blur(8px);
            background: rgba(255, 255, 255, 0.94) !important;
            border: 1px solid rgba(255, 255, 255, 0.35);
            box-shadow: 0 18px 50px rgba(0, 0, 0, 0.35);
        }
    </style>

    <div>
        {{ $logo }}
    </div>

    <div class="auth-eucharist-card w-full sm:max-w-md mt-6 px-6 py-4 bg-white dark:bg-gray-800 shadow-md overflow-hidden sm:rounded-lg">
        {{ $slot }}
    </div>
</div>
