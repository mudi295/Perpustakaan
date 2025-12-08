<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Perpustakaan Digital</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

    <style>
        :root {
            --alert-bg: rgba(16, 185, 129, 0.1);
            --alert-border: rgba(45, 212, 191, 0.8);
            --alert-text: #A7F3D0;
        }

        body {
            background-color: #76153C;
        }

        .alert-modern-wrapper {
            display: flex;
            justify-content: center;
            margin-top: 1.2rem;
        }

        .alert-modern {
            position: relative;
            max-width: 680px;
            width: 100%;
            border-radius: 999px;
            padding: 10px 18px;
            background: var(--alert-bg);
            border: 1px solid var(--alert-border);
            color: var(--alert-text);
            font-size: 0.88rem;
            display: flex;
            align-items: center;
            gap: 10px;
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.4);
            overflow: hidden;
        }

        .alert-modern::before {
            content: "";
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at left,
                        rgba(45, 212, 191, 0.18),
                        transparent 60%);
            pointer-events: none;
        }

        .alert-icon {
            z-index: 1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 30px;
            height: 30px;
            border-radius: 999px;
            background: rgba(16, 185, 129, 0.15);
        }

        .alert-icon i {
            font-size: 0.9rem;
        }

        .alert-text {
            z-index: 1;
            flex: 1;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .alert-close-btn {
            z-index: 1;
            border: none;
            background: transparent;
            color: var(--alert-text);
            cursor: pointer;
            padding: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.9rem;
            opacity: 0.75;
            transition: opacity 0.2s ease;
        }

        .alert-close-btn:hover {
            opacity: 1;
        }

        @media (max-width: 576px) {
            .alert-modern {
                border-radius: 18px;
                font-size: 0.8rem;
                padding: 9px 12px;
            }
            .alert-text {
                white-space: normal;
            }
        }
    </style>
</head>
<body>

    @include('template.nav')

    {{-- ALERT STATUS MODERN --}}
    @if (Session::has('status'))
        <div class="alert-modern-wrapper">
            <div id="alert-status" class="alert-modern">
                <div class="alert-icon">
                    <i class="fas fa-circle-check"></i>
                </div>
                <div class="alert-text">
                    {{ Session::get('status') }}
                </div>
                <button type="button" class="alert-close-btn" id="alert-close-btn">
                    <i class="fas fa-xmark"></i>
                </button>
            </div>
        </div>
    @endif

    @include('template.spotlight')
    @include('template.card')
    @include('template.footer')

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto fade + close button
        const alertBox = document.getElementById('alert-status');
        const closeBtn = document.getElementById('alert-close-btn');

        if (alertBox) {
            // auto fade setelah 3 detik
            setTimeout(() => {
                alertBox.style.transition = "opacity 0.5s ease, transform 0.5s ease";
                alertBox.style.opacity = "0";
                alertBox.style.transform = "translateY(-4px)";
                setTimeout(() => alertBox.remove(), 400);
            }, 3000);

            // manual close
            if (closeBtn) {
                closeBtn.addEventListener('click', () => {
                    alertBox.style.transition = "opacity 0.3s ease, transform 0.3s ease";
                    alertBox.style.opacity = "0";
                    alertBox.style.transform = "translateY(-4px)";
                    setTimeout(() => alertBox.remove(), 300);
                });
            }
        }
    </script>

</body>
</html>
