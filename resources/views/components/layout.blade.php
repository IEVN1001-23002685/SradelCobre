<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Sra. del Cobre') }}</title>
    <meta name="description"
        content="Servicios funerarios integrales en León, Guanajuato. Atención 24/7, velación, cremación, previsión funeraria y servicios para mascotas.">
    <link rel="canonical" href="{{ url()->current() }}">
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>

<body class="p-0 m-0 font-lexend">
    <header class="sticky top-0 z-50 w-full">
        <nav class="flex flex-row items-center justify-around bg-secondary-text rounded-b-3xl w-">
            <a href="{{ route('home') }}">
                <img src="{{ asset('icons/SraDelCobre-logo-horizontal-03.svg') }}" alt="Sra. del Cobre, funeraria"
                    class="w-[350px] h-[75px]">
            </a>
            <ul class="flex flex-row gap-4">
                <li><a href="{{ route('home') }}" class="text-base text-none text-primary-text">Inicio</a></li>
                <li><a href="#" class="text-base text-none text-primary-text">Servicios</a></li>
                <li><a href="#" class="text-base text-none text-primary-text">Paquetes</a></li>
                <li><a href="#" class="text-base text-none text-primary-text">Mascotas</a></li>
                <li><a href="#" class="text-base text-none text-primary-text">Convenios</a></li>
                <li><a href="#" class="text-base text-none text-primary-text">Contacto</a></li>
            </ul>
            <button
                class="flex items-center justify-center gap-4 p-4 m-4 text-base cursor-pointer bg-gradient-to-r from-primary to-secondary rounded-xl">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                    class="bi bi-telephone" viewBox="0 0 16 16">
                    <path
                        d="M3.654 1.328a.678.678 0 0 0-1.015-.063L1.605 2.3c-.483.484-.661 1.169-.45 1.77a17.6 17.6 0 0 0 4.168 6.608 17.6 17.6 0 0 0 6.608 4.168c.601.211 1.286.033 1.77-.45l1.034-1.034a.678.678 0 0 0-.063-1.015l-2.307-1.794a.68.68 0 0 0-.58-.122l-2.19.547a1.75 1.75 0 0 1-1.657-.459L5.482 8.062a1.75 1.75 0 0 1-.46-1.657l.548-2.19a.68.68 0 0 0-.122-.58zM1.884.511a1.745 1.745 0 0 1 2.612.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.68.68 0 0 0 .178.643l2.457 2.457a.68.68 0 0 0 .644.178l2.189-.547a1.75 1.75 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.6 18.6 0 0 1-7.01-4.42 18.6 18.6 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877z" />
                </svg>
                Llámanos
            </button>
        </nav>
    </header>
    <main>
        {{ $slot }}
    </main>
    <footer class="flex items-center justify-center w-full py-8">
        <section class="flex flex-col w-4/5 rounded-3xl bg-quaternary min-h-96">
            <div class="flex items-start justify-center">
                <nav aria-label="Enlaces útiles" class="w-full px-8 py-8">
                    <h2 class="py-2 text-2xl font-bold text-primary">Enlaces útiles</h2>
                    <ul>
                        <li class="pt-1">
                            <a href="#" class="text-base ">Inicio</a>
                        </li>
                        <li class="pt-1">
                            <a href="#" class="text-base ">Servicios</a>
                        </li>
                        <li class="pt-1">
                            <a href="#" class="text-base ">Paquetes</a>
                        </li>
                        <li class="pt-1">
                            <a href="#" class="text-base ">Mascotas</a>
                        </li>
                        <li class="pt-1">
                            <a href="#" class="text-base ">Convenios</a>
                        </li>
                    </ul>
                </nav>
                <nav aria-label="Nuestros servicios" class="w-full px-8 py-8">
                    <h2 class="py-2 text-2xl font-bold text-primary">Nuestros Servicios</h2>
                    <ul>
                        <li class="pt-1">
                            <a href="#" class="text-base">Velación y cremación</a>
                        </li>
                        <li class="pt-1">
                            <a href="#" class="text-base">Previsión funeraria</a>
                        </li>
                        <li class="pt-1">
                            <a href="#" class="text-base">Servicios para mascotas</a>
                        </li>
                        <li class="pt-1">
                            <a href="#" class="text-base">Trámites completos</a>
                        </li>
                        <li class="pt-1">
                            <a href="#" class="text-base">Convenios empresariales</a>
                        </li>
                    </ul>
                </nav>
                <nav aria-label="Contacto" class="w-full px-8 py-8">
                    <h2 class="py-2 text-2xl font-bold text-primary">Contacto</h2>
                    <ul>
                        {{-- Antes el telefono, la ciudad y el dominio eran texto
                             plano con href="#", es decir, no hacian nada. --}}
                        <li class="pt-1">
                            <a href="tel:+524774125822" class="text-base">477-412-58-22</a>
                        </li>
                        <li class="pt-1">
                            <span class="text-base">León, Guanajuato</span>
                        </li>
                        <li class="pt-1">
                            <a href="https://funerariasradelcobre.com.mx" class="text-base"
                                rel="noopener">funerariasradelcobre.com.mx</a>
                        </li>
                    </ul>
                </nav>
            </div>
            <img src="{{ asset('icons/SraDelCobre-logo-horizontal-03.svg') }}"
                alt="Sra. del Cobre, funeraria">
        </section>
    </footer>
</body>

</html>
