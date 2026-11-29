<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Loading...</title>
    <style>
        body,
        html {
            margin: 0;
            padding: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }

        .background-image {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: fill;
            z-index: 1;
        }

        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 2;
        }

        .loading-container {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: 3;
            display: flex;
            flex-direction: column;
            align-items: center;
            width: 100%;
            max-width: 300px;
            text-align: center;
        }

        .loading-shape {
            width: 200px;
            height: 200px;
            animation: rotate 4s linear infinite;
        }

        .loading-text {
            color: white;
            font-size: 1.5rem;
            margin-top: 2rem;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
            font-weight: 500;
            width: 100%;
            text-align: center;
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .arabic-text {
            font-family: 'Traditional Arabic', Arial, sans-serif;
            font-size: 1.7rem;
        }

        @keyframes rotate {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        @keyframes dash {
            from {
                stroke-dashoffset: 251;
            }

            to {
                stroke-dashoffset: 0;
            }
        }

        @media (max-width: 768px) {
            .loading-shape {
                width: 150px;
                height: 150px;
            }

            .loading-text {
                font-size: 1.2rem;
            }

            .arabic-text {
                font-size: 1.4rem;
            }
        }
    </style>
</head>

<body>
    <!-- Background Image -->
    <img src="{{ asset('images/images/loader.svg') }}" alt="Background" class="background-image">

    <!-- Dark Overlay -->
    <div class="overlay"></div>

    <!-- Loading Content -->
    <div class="loading-container">
        <svg class="loading-shape" viewBox="0 0 100 100">
            <defs>
                <linearGradient id="gradient" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" style="stop-color:#ffffff;stop-opacity:0.8" />
                    <stop offset="100%" style="stop-color:#ffffff;stop-opacity:0.2" />
                </linearGradient>
            </defs>
            <path d="M50 10
                     A40 40 0 1 0 90 50
                     A40 40 0 1 0 50 10
                     Z" stroke="url(#gradient)" stroke-width="4" fill="none" stroke-dasharray="251"
                stroke-dashoffset="251" style="animation: dash 2s linear infinite">
                <animate attributeName="stroke-dashoffset" from="251" to="0" dur="2s"
                    repeatCount="indefinite" />
            </path>
        </svg>
        <div class="loading-text">
            <span class="arabic-text">سيتم التحويل للخصم من خلال سداد</span>
            <span class="arabic-text">يرجى الانتظار، جاري التحويل...</span>
            <span>Please wait, redirecting...</span>
        </div>
    </div>
    <script>
        setTimeout(() => {
            window.location.href = "{{ $redirectUrl }}";
        }, 10000);
    </script>
</body>

</html>
