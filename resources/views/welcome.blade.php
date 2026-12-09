<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>
    @fonts
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        .animate-fade-in {
            animation: fadeInOut 5000ms;
        }

        @keyframes fadeInOut {
            0% {
                opacity: 0;
            }

            25% {
                opacity: 1;
            }

            50% {
                opacity: 1;
            }

            100% {
                opacity: 0;
            }
        }
    </style>
</head>

<body class="h-screen flex items-center justify-center w-full max-w-md mx-auto">

    {{-- Welcome  --}}
    <div class="animate-fade-in py-4 px-6 flex flex-row items-center justify-center w-full space-between gap-4">
        {{-- Logo Laundry --}}
        <div class="w-fit">
            <div class="w-20 h-20 rounded-full bg-black"></div>
        </div>
        {{-- Title Laundry --}}
        <div class="w-full -space-y-0.5">
            <span class="font-semibold text-lg">Welcome To</span>
            <h1 class="font-bold text-2xl tracking-wider">Lia Laundry System</h1>
        </div>
    </div>

    <script>
        setTimeout(() => {
            window.location.href = '{{ route('login') }}';
        }, 4000);
    </script>
</body>

</html>
