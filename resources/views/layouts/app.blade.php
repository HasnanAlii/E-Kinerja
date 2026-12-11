<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monitoring Kehadiran Karyawan Pou Yuen</title>
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/logo.svg') }}">
    <link rel="apple-touch-icon" href="{{ asset('assets/logo.svg') }}">
    <script src="https://cdn.jsdelivr.net/npm/feather-icons/dist/feather.min.js"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100">

    <div class="min-h-screen flex">

        {{-- SIDEBAR --}}
        @include('layouts.sidebar')

        {{-- MAIN CONTENT --}}
        <div class="flex-1 min-w-0 flex flex-col">

            {{-- HEADER --}}
            @include('layouts.header')

            {{-- PAGE HEADER SLOT --}}
            @hasSection('page-header')
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-4 px-4">
                        @yield('page-header')
                    </div>
                </header>
            @endif

            {{-- PAGE CONTENT --}}
            <main class="p-4">
                {{ $slot }}
            </main>

            {{-- FOOTER --}}
            @include('layouts.footer')

        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @if(session('sweet_alert'))
    <script>
        Swal.fire({
            icon: 'warning',
            title: 'Informasi',
            text: '{{ session("sweet_alert") }}',
            confirmButtonColor: '#3b82f6',
            confirmButtonText: 'OK'
        });
    </script>
    @endif

    <script> feather.replace();</script>
    <script>
        async function copyReferralCode(button, code) {
            let copied = false;

            try {
                await navigator.clipboard.writeText(code);
                copied = true;
            } catch (error) {
                const textarea = document.createElement('textarea');
                textarea.value = code;
                textarea.setAttribute('readonly', '');
                textarea.style.position = 'fixed';
                textarea.style.opacity = '0';
                document.body.appendChild(textarea);
                textarea.select();
                copied = document.execCommand('copy');
                document.body.removeChild(textarea);
            }

            if (!copied) return;

            const label = button.querySelector('span');
            const originalText = label.textContent;
            label.textContent = 'Kode Tersalin';
            button.classList.remove('text-indigo-700', 'bg-indigo-50', 'border-indigo-200');
            button.classList.add('text-emerald-700', 'bg-emerald-50', 'border-emerald-200');

            window.setTimeout(() => {
                label.textContent = originalText;
                button.classList.remove('text-emerald-700', 'bg-emerald-50', 'border-emerald-200');
                button.classList.add('text-indigo-700', 'bg-indigo-50', 'border-indigo-200');
            }, 1800);
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

    <script src="https://cdn.jsdelivr.net/npm/moment@2.29.4/moment.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/moment@2.29.4/locale/id.js"></script>
    <script>moment.locale('id');</script>


</body>
</html>
