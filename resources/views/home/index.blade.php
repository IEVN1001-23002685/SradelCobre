<x-layout>
    <section class="flex items-center justify-center min-w-full bg-quaternary h-[91vh]">
        <div class="flex flex-row items-center justify-center w-4/5 gap-10">
            <article class="w-1/2">
                <span
                    class="inline-flex items-center gap-2 px-4 py-2 my-4 text-lg font-bold bg-orange-100 rounded-full text-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                        class="bi bi-heart" viewBox="0 0 16 16">
                        <path
                            d="m8 2.748-.717-.737C5.6.281 2.514.878 1.4 3.053c-.523 1.023-.641 2.5.314 4.385.92 1.815 2.834 3.989 6.286 6.357 3.452-2.368 5.365-4.542 6.286-6.357.955-1.886.838-3.362.314-4.385C13.486.878 10.4.28 8.717 2.01zM8 15C-7.333 4.868 3.279-3.04 7.824 1.143q.09.083.176.171a3 3 0 0 1 .176-.17C12.72-3.042 23.333 4.867 8 15" />
                    </svg>
                    Desde 2019 acompañándote
                </span>
                <div class="w-full">
                    <h1 class="text-5xl font-extrabold leading-tight text-primary-text">
                        Permítenos ayudarte a crear
                        <span class="text-primary">un adiós memorable y significativo.</span>
                    </h1>
                    <p class="my-4 text-xl leading-relaxed text-primary-text">
                        Servicios funerarios integrales en León, Guanajuato.
                        Atención 24/7 con espacios dignos, trámites completos y
                        el apoyo que tu familia necesita.
                    </p>
                </div>
                <div class="flex flex-col gap-4 mt-8 sm:flex-row">
                    <button
                        class="flex items-center justify-center gap-4 px-8 py-4 m-4 text-base font-bold cursor-pointer rounded-xl bg-gradient-to-r from-primary to-secondary text-secondary-text">
                        Conoce nuestros paquetes
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                            class="bi bi-arrow-right-short" viewBox="0 0 16 16">
                            <path fill-rule="evenodd"
                                d="M4 8a.5.5 0 0 1 .5-.5h5.793L8.146 5.354a.5.5 0 1 1 .708-.708l3 3a.5.5 0 0 1 0 .708l-3 3a.5.5 0 0 1-.708-.708L10.293 8.5H4.5A.5.5 0 0 1 4 8" />
                        </svg>
                    </button>
                    <button
                        class="flex items-center justify-center gap-4 px-8 py-4 m-4 text-base font-bold cursor-pointer rounded-xl bg-secondary-text">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                            class="bi bi-telephone" viewBox="0 0 16 16">
                            <path
                                d="M3.654 1.328a.678.678 0 0 0-1.015-.063L1.605 2.3c-.483.484-.661 1.169-.45 1.77a17.6 17.6 0 0 0 4.168 6.608 17.6 17.6 0 0 0 6.608 4.168c.601.211 1.286.033 1.77-.45l1.034-1.034a.678.678 0 0 0-.063-1.015l-2.307-1.794a.68.68 0 0 0-.58-.122l-2.19.547a1.75 1.75 0 0 1-1.657-.459L5.482 8.062a1.75 1.75 0 0 1-.46-1.657l.548-2.19a.68.68 0 0 0-.122-.58zM1.884.511a1.745 1.745 0 0 1 2.612.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.68.68 0 0 0 .178.643l2.457 2.457a.68.68 0 0 0 .644.178l2.189-.547a1.75 1.75 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.6 18.6 0 0 1-7.01-4.42 18.6 18.6 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877z" />
                        </svg>
                        Contáctanos ahora
                    </button>
                </div>
                <div class="flex flex-wrap items-center gap-6 mt-6 text-sm text-gray-600">
                    <span class="flex items-center gap-2">
                        <span class="w-2 h-2 bg-green-500 rounded-full"></span> Disponible 24/7
                    </span>
                    <span class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-primary"></span> León, Guanajuato
                    </span>
                </div>
            </article>
            <div class="relative w-1/2">
                <img src="{{ asset('images/pexels-ivan-samkov-8963947.jpg') }}" alt="Familia abrazándose"
                    class="w-full h-full shadow-lg rounded-2xl">
                <div class="absolute flex items-center gap-3 px-8 py-8 bg-white shadow-md -bottom-6 left-6 rounded-xl">
                    <div class="flex items-center justify-center w-12 h-12 text-white rounded-full bg-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor"
                            class="bi bi-heart" viewBox="0 0 16 16">
                            <path
                                d="m8 2.748-.717-.737C5.6.281 2.514.878 1.4 3.053c-.523 1.023-.641 2.5.314 4.385.92 1.815 2.834 3.989 6.286 6.357 3.452-2.368 5.365-4.542 6.286-6.357.955-1.886.838-3.362.314-4.385C13.486.878 10.4.28 8.717 2.01zM8 15C-7.333 4.868 3.279-3.04 7.824 1.143q.09.083.176.171a3 3 0 0 1 .176-.17C12.72-3.042 23.333 4.867 8 15" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-lg font-bold text-gray-900">+500 familias</p>
                        <p class="text-sm text-gray-600">han confiado en nosotros</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="flex flex-col items-center justify-center min-w-full min-h-screen py-12">
        <header class="flex flex-col items-center justify-start w-2/4 py-6 text-center h-1/4 ">
            <h2 class="text-5xl font-bold">Nuestros Servicios Funerarios</h2>
            <p class="py-4 text-lg font-light">
                Planes diseñados para honrar la memoria de tus seres queridos con la dignidad y respeto que merecen,
                adaptándose a tus necesidades y presupuesto.
            </p>
        </header>
        <article class="flex items-center justify-center w-4/5 gap-4 py-8 min-h-3/4">
            <div
                class="flex flex-col items-center justify-around w-1/3 h-full border-2 border-solid border-quaternary rounded-xl">
                <div class="flex items-center justify-center w-16 h-16 my-4 rounded-full bg-quaternary">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" class="w-8 h-8 text-primary"
                        fill="currentColor">
                        <path
                            d="M15 14s1 0 1-1-1-4-5-4-5 3-5 4 1 1 1 1zm-7.978-1L7 12.996c.001-.264.167-1.03.76-1.72C8.312 10.629 9.282 10 11 10c1.717 0 2.687.63 3.24 1.276.593.69.758 1.457.76 1.72l-.008.002-.014.002zM11 7a2 2 0 1 0 0-4 2 2 0 0 0 0 4m3-2a3 3 0 1 1-6 0 3 3 0 0 1 6 0M6.936 9.28a6 6 0 0 0-1.23-.247A7 7 0 0 0 5 9c-4 0-5 3-5 4q0 1 1 1h4.216A2.24 2.24 0 0 1 5 13c0-1.01.377-2.042 1.09-2.904.243-.294.526-.569.846-.816M4.92 10A5.5 5.5 0 0 0 4 13H1c0-.26.164-1.03.76-1.724.545-.636 1.492-1.256 3.16-1.275ZM1.5 5.5a3 3 0 1 1 6 0 3 3 0 0 1-6 0m3-2a2 2 0 1 0 0 4 2 2 0 0 0 0-4" />
                    </svg>
                </div>
                <h3 class="py-3 text-2xl font-semibold">Básico</h3>
                <ul class="flex flex-col items-start">
                    <li class="flex items-center justify-center gap-2 py-1 text-lg font-light">
                        <img src="{{ asset('icons/check.svg') }}" class="w-8 h-8" alt="check">
                        Ataúd de madera sencilla
                    </li>
                    <li class="flex items-center justify-center gap-2 py-1 text-lg font-light">
                        <img src="{{ asset('icons/check.svg') }}" class="w-8 h-8" alt="check">
                        Velación 12 horas
                    </li>
                    <li class="flex items-center justify-center gap-2 py-1 text-lg font-light">
                        <img src="{{ asset('icons/check.svg') }}" class="w-8 h-8" alt="check">
                        Transporte al cementerio
                    </li>
                    <li class="flex items-center justify-center gap-2 py-1 text-lg font-light">
                        <img src="{{ asset('icons/check.svg') }}" class="w-8 h-8" alt="check">
                        Trámites básicos
                    </li>
                    <li class="flex items-center justify-center gap-2 py-1 text-lg font-light">
                        <img src="{{ asset('icons/check.svg') }}" class="w-8 h-8" alt="check">
                        Flores naturales
                    </li>
                    <li class="flex items-center justify-center gap-2 py-1 text-lg font-light">
                        <img src="{{ asset('icons/check.svg') }}" class="w-8 h-8" alt="check">
                        Registro defunción
                    </li>
                </ul>
                <button
                    class="px-2 py-2 m-2 text-base border-2 border-solid cursor-pointer w-72 border-quaternary rounded-xl hover:bg-tertiary hover:border-tertiary">
                    Más detalles
                </button>
                <button
                    class="px-2 py-2 m-2 text-base cursor-pointer w-72 rounded-xl hover:bg-tertiary hover:border-tertiary">
                    Solicitar servicio
                </button>
            </div>
            <div
                class="flex flex-col items-center justify-around w-1/3 h-full border-2 border-solid border-primary rounded-xl">
                <div class="flex items-center justify-center w-20 h-20 my-4 rounded-full bg-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-secondary-text" fill="currentColor"
                        class="bi bi-star" viewBox="0 0 16 16">
                        <path
                            d="M2.866 14.85c-.078.444.36.791.746.593l4.39-2.256 4.389 2.256c.386.198.824-.149.746-.592l-.83-4.73 3.522-3.356c.33-.314.16-.888-.282-.95l-4.898-.696L8.465.792a.513.513 0 0 0-.927 0L5.354 5.12l-4.898.696c-.441.062-.612.636-.283.95l3.523 3.356-.83 4.73zm4.905-2.767-3.686 1.894.694-3.957a.56.56 0 0 0-.163-.505L1.71 6.745l4.052-.576a.53.53 0 0 0 .393-.288L8 2.223l1.847 3.658a.53.53 0 0 0 .393.288l4.052.575-2.906 2.77a.56.56 0 0 0-.163.506l.694 3.957-3.686-1.894a.5.5 0 0 0-.461 0z" />
                    </svg>
                </div>
                <h3 class="py-3 text-2xl font-semibold">Premium</h3>
                <ul class="flex flex-col items-start">
                    <li class="flex items-center justify-center gap-2 py-1 text-lg font-light">
                        <img src="{{ asset('icons/check.svg') }}" class="w-8 h-8" alt="check">
                        Ataúd de lujo personalizado
                    </li>
                    <li class="flex items-center justify-center gap-2 py-1 text-lg font-light">
                        <img src="{{ asset('icons/check.svg') }}" class="w-8 h-8" alt="check">
                        Velación 24 horas
                    </li>
                    <li class="flex items-center justify-center gap-2 py-1 text-lg font-light">
                        <img src="{{ asset('icons/check.svg') }}" class="w-8 h-8" alt="check">
                        Sala privada exclusiva
                    </li>
                    <li class="flex items-center justify-center gap-2 py-1 text-lg font-light">
                        <img src="{{ asset('icons/check.svg') }}" class="w-8 h-8" alt="check">
                        Transporte especializado
                    </li>
                    <li class="flex items-center justify-center gap-2 py-1 text-lg font-light">
                        <img src="{{ asset('icons/check.svg') }}" class="w-8 h-8" alt="check">
                        Trámites completos
                    </li>
                    <li class="flex items-center justify-center gap-2 py-1 text-lg font-light">
                        <img src="{{ asset('icons/check.svg') }}" class="w-8 h-8" alt="check">
                        Arreglos florales premium
                    </li>
                    <li class="flex items-center justify-center gap-2 py-1 text-lg font-light">
                        <img src="{{ asset('icons/check.svg') }}" class="w-8 h-8" alt="check">
                        Área de descanso familiar
                    </li>
                    <li class="flex items-center justify-center gap-2 py-1 text-lg font-light">
                        <img src="{{ asset('icons/check.svg') }}" class="w-8 h-8" alt="check">
                        Servicio de cafetería
                    </li>
                    <li class="flex items-center justify-center gap-2 py-1 text-lg font-light">
                        <img src="{{ asset('icons/check.svg') }}" class="w-8 h-8" alt="check">
                        Asesoría jurídica
                    </li>
                </ul>
                <button
                    class="px-2 py-2 m-2 text-base border-2 border-solid cursor-pointer w-72 border-primary rounded-xl bg-primary text-secondary-text">
                    Más detalles
                </button>
                <button
                    class="px-2 py-2 m-2 text-base border-2 border-solid cursor-pointer w-72 border-secondary rounded-xl bg-secondary text-secondary-text">
                    Solicitar servicio
                </button>
            </div>
            <div
                class="flex flex-col items-center justify-around w-1/3 h-full border-2 border-solid border-quaternary rounded-xl">
                <div class="flex items-center justify-center w-16 h-16 my-4 rounded-full bg-quaternary">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-primary" fill="currentColor"
                        class="bi bi-clock" viewBox="0 0 16 16">
                        <path d="M8 3.5a.5.5 0 0 0-1 0V9a.5.5 0 0 0 .252.434l3.5 2a.5.5 0 0 0 .496-.868L8 8.71z" />
                        <path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16m7-8A7 7 0 1 1 1 8a7 7 0 0 1 14 0" />
                    </svg>
                </div>
                <h3 class="py-3 text-2xl font-semibold">Express</h3>
                <ul class="flex flex-col items-start">
                    <li class="flex items-center justify-center gap-2 py-1 text-lg font-light">
                        <img src="{{ asset('icons/check.svg') }}" class="w-8 h-8" alt="check">
                        Servicio inmediato 24/7
                    </li>
                    <li class="flex items-center justify-center gap-2 py-1 text-lg font-light">
                        <img src="{{ asset('icons/check.svg') }}" class="w-8 h-8" alt="check">
                        Ataúd estándar disponible
                    </li>
                    <li class="flex items-center justify-center gap-2 py-1 text-lg font-light">
                        <img src="{{ asset('icons/check.svg') }}" class="w-8 h-8" alt="check">
                        Velación express 6 horas
                    </li>
                    <li class="flex items-center justify-center gap-2 py-1 text-lg font-light">
                        <img src="{{ asset('icons/check.svg') }}" class="w-8 h-8" alt="check">
                        Transporte incluido
                    </li>
                    <li class="flex items-center justify-center gap-2 py-1 text-lg font-light">
                        <img src="{{ asset('icons/check.svg') }}" class="w-8 h-8" alt="check">
                        Trámites urgentes
                    </li>
                    <li class="flex items-center justify-center gap-2 py-1 text-lg font-light">
                        <img src="{{ asset('icons/check.svg') }}" class="w-8 h-8" alt="check">
                        Atención preferencial
                    </li>
                </ul>
                <button
                    class="px-2 py-2 m-2 text-base border-2 border-solid cursor-pointer w-72 border-quaternary rounded-xl hover:bg-tertiary hover:border-tertiary">
                    Más detalles
                </button>
                <button
                    class="px-2 py-2 m-2 text-base cursor-pointer w-72 rounded-xl hover:bg-tertiary hover:border-tertiary">
                    Solicitar servicio
                </button>
            </div>
        </article>
        <article class="w-1/2 h-32 text-center">
            <p class="py-4 text-base text-center">
                ¿Necesitas un servicio personalizado? Contáctanos para una cotización especial.
            </p>
            <button
                class="px-2 py-2 m-2 text-base border-2 border-solid cursor-pointer w-72 border-quaternary rounded-xl bg-tertiary hover:border-tertiary text-secondary-text">
                Solicitar cotización personalizada
            </button>
        </article>
    </section>
    <section class="flex flex-col items-center justify-center min-w-full min-h-screen py-16 bg-quaternary">
        <header class="flex flex-col items-center justify-start w-2/4 py-6 text-center h-1/4 ">
            <h2 class="text-5xl font-bold">Tu tranquilidad, nuestra promesa</h2>
            <p class="py-4 text-lg font-light">
                Con más de 4 años de experiencia, hemos acompañado a cientos de familias en León, Guanajuato, brindando
                servicios con calidad humana y profesional.
            </p>
        </header>
        <article class="grid grid-cols-2 grid-rows-1 gap-16 place-items-center">
            <div class="grid max-w-2xl grid-cols-2 grid-rows-3 gap-4">
                <div class="flex flex-col items-center p-4 rounded-lg max-w-80 min-h-60 bg-secondary-text">
                    <div class="flex items-center justify-center w-16 h-16 my-4 bg-orange-100 rounded-full">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-primary" fill="currentColor"
                            class="bi bi-clock" viewBox="0 0 16 16">
                            <path d="M8 3.5a.5.5 0 0 0-1 0V9a.5.5 0 0 0 .252.434l3.5 2a.5.5 0 0 0 .496-.868L8 8.71z" />
                            <path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16m7-8A7 7 0 1 1 1 8a7 7 0 0 1 14 0" />
                        </svg>
                    </div>
                    <h3 class="font-bold">Atención 24/7</h3>
                    <p class="py-2 text-base font-light text-center">
                        Disponibles las 24 horas, los 365 días del año para apoyarte cuando más lo necesites.
                    </p>
                </div>
                <div class="flex flex-col items-center p-4 rounded-lg max-w-80 min-h-60 bg-secondary-text">
                    <div class="flex items-center justify-center w-16 h-16 my-4 bg-orange-100 rounded-full">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-primary" fill="currentColor"
                            class="bi bi-house-door" viewBox="0 0 16 16">
                            <path
                                d="M8.354 1.146a.5.5 0 0 0-.708 0l-6 6A.5.5 0 0 0 1.5 7.5v7a.5.5 0 0 0 .5.5h4.5a.5.5 0 0 0 .5-.5v-4h2v4a.5.5 0 0 0 .5.5H14a.5.5 0 0 0 .5-.5v-7a.5.5 0 0 0-.146-.354L13 5.793V2.5a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1.293zM2.5 14V7.707l5.5-5.5 5.5 5.5V14H10v-4a.5.5 0 0 0-.5-.5h-3a.5.5 0 0 0-.5.5v4z" />
                        </svg>
                    </div>
                    <h3 class="font-bold">Espacios Exclusivos</h3>
                    <p class="py-2 text-base font-light text-center">
                        Salas de velación privadas, cuartos de descanso y áreas infantiles para tu comodidad.
                    </p>
                </div>
                <div class="flex flex-col items-center p-4 rounded-lg max-w-80 min-h-60 bg-secondary-text">
                    <div class="flex items-center justify-center w-16 h-16 my-4 bg-orange-100 rounded-full">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-primary" fill="currentColor"
                            class="bi bi-file-earmark-text" viewBox="0 0 16 16">
                            <path
                                d="M5.5 7a.5.5 0 0 0 0 1h5a.5.5 0 0 0 0-1zM5 9.5a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1-.5-.5m0 2a.5.5 0 0 1 .5-.5h2a.5.5 0 0 1 0 1h-2a.5.5 0 0 1-.5-.5" />
                            <path
                                d="M9.5 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V4.5zm0 1v2A1.5 1.5 0 0 0 11 4.5h2V14a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1z" />
                        </svg>
                    </div>
                    <h3 class="font-bold">Trámites Completos</h3>
                    <p class="py-2 text-base font-light text-center">
                        Nos encargamos de todos los trámites legales y administrativos por ti.
                    </p>
                </div>
                <div class="flex flex-col items-center p-4 rounded-lg max-w-80 min-h-60 bg-secondary-text">
                    <div class="flex items-center justify-center w-16 h-16 my-4 bg-orange-100 rounded-full">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-primary" fill="currentColor"
                            class="bi bi-emoji-laughing" viewBox="0 0 16 16">
                            <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16" />
                            <path
                                d="M12.331 9.5a1 1 0 0 1 0 1A5 5 0 0 1 8 13a5 5 0 0 1-4.33-2.5A1 1 0 0 1 4.535 9h6.93a1 1 0 0 1 .866.5M7 6.5c0 .828-.448 0-1 0s-1 .828-1 0S5.448 5 6 5s1 .672 1 1.5m4 0c0 .828-.448 0-1 0s-1 .828-1 0S9.448 5 10 5s1 .672 1 1.5" />
                        </svg>
                    </div>
                    <h3 class="font-bold">Área Infantil</h3>
                    <p class="py-2 text-base font-light text-center">
                        Espacios especialmente diseñados para el cuidado y comodidad de los niños.
                    </p>
                </div>
                <div class="flex flex-col items-center p-4 rounded-lg max-w-80 min-h-60 bg-secondary-text">
                    <div class="flex items-center justify-center w-16 h-16 my-4 bg-orange-100 rounded-full">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-primary" fill="currentColor"
                            class="bi bi-buildings" viewBox="0 0 16 16">
                            <path
                                d="M14.763.075A.5.5 0 0 1 15 .5v15a.5.5 0 0 1-.5.5h-3a.5.5 0 0 1-.5-.5V14h-1v1.5a.5.5 0 0 1-.5.5h-9a.5.5 0 0 1-.5-.5V10a.5.5 0 0 1 .342-.474L6 7.64V4.5a.5.5 0 0 1 .276-.447l8-4a.5.5 0 0 1 .487.022M6 8.694 1 10.36V15h5zM7 15h2v-1.5a.5.5 0 0 1 .5-.5h2a.5.5 0 0 1 .5.5V15h2V1.309l-7 3.5z" />
                            <path
                                d="M2 11h1v1H2zm2 0h1v1H4zm-2 2h1v1H2zm2 0h1v1H4zm4-4h1v1H8zm2 0h1v1h-1zm-2 2h1v1H8zm2 0h1v1h-1zm2-2h1v1h-1zm0 2h1v1h-1zM8 7h1v1H8zm2 0h1v1h-1zm2 0h1v1h-1zM8 5h1v1H8zm2 0h1v1h-1zm2 0h1v1h-1zm0-2h1v1h-1z" />
                        </svg>
                    </div>
                    <h3 class="font-bold">Convenios Empresariales</h3>
                    <p class="py-2 text-base font-light text-center ">
                        Planes especiales para empresas con beneficios exclusivos para empleados.
                    </p>
                </div>
                <div class="flex flex-col items-center p-4 rounded-lg max-w-80 min-h-60 bg-secondary-text">
                    <div class="flex items-center justify-center w-16 h-16 my-4 bg-orange-100 rounded-full">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-primary" fill="currentColor"
                            class="bi bi-shield" viewBox="0 0 16 16">
                            <path
                                d="M5.338 1.59a61 61 0 0 0-2.837.856.48.48 0 0 0-.328.39c-.554 4.157.726 7.19 2.253 9.188a10.7 10.7 0 0 0 2.287 2.233c.346.244.652.42.893.533q.18.085.293.118a1 1 0 0 0 .101.025 1 1 0 0 0 .1-.025q.114-.034.294-.118c.24-.113.547-.29.893-.533a10.7 10.7 0 0 0 2.287-2.233c1.527-1.997 2.807-5.031 2.253-9.188a.48.48 0 0 0-.328-.39c-.651-.213-1.75-.56-2.837-.855C9.552 1.29 8.531 1.067 8 1.067c-.53 0-1.552.223-2.662.524zM5.072.56C6.157.265 7.31 0 8 0s1.843.265 2.928.56c1.11.3 2.229.655 2.887.87a1.54 1.54 0 0 1 1.044 1.262c.596 4.477-.787 7.795-2.465 9.99a11.8 11.8 0 0 1-2.517 2.453 7 7 0 0 1-1.048.625c-.28.132-.581.24-.829.24s-.548-.108-.829-.24a7 7 0 0 1-1.048-.625 11.8 11.8 0 0 1-2.517-2.453C1.928 10.487.545 7.169 1.141 2.692A1.54 1.54 0 0 1 2.185 1.43 63 63 0 0 1 5.072.56" />
                        </svg>
                    </div>
                    <h3 class="font-bold">Previsión Funeraria</h3>
                    <p class="py-2 text-base font-light text-center">
                        Planifica con anticipación y protege a tu familia con nuestros planes de previsión.
                    </p>
                </div>
            </div>
            <div class="relative">
                <img src="{{ asset('images/funeral-facilities-CbcxMmbv.jpg') }}" alt=""
                    class="w-full rounded-xl">
                <h3 class="absolute text-xl bottom-20 inset-x-8 text-secondary-text ">Instalaciones de Primera</h3>
                <p class="absolute text-base inset-x-8 bottom-8 text-secondary-text ">
                    Espacios dignos y confortables para honrar la memoria de tus seres queridos.
                </p>
            </div>
        </article>
    </section>
    <section class="min-w-full py-16">
        <header class="flex flex-col items-center justify-center">
        
        </header>
    </section>
    <section class="flex flex-col items-center justify-center min-w-full min-h-screen py-16">
        <header class="flex flex-col items-center justify-start w-2/4 py-6 text-center h-1/4 ">
            <h2 class="text-5xl font-bold">
                Honrando la memoria con
                <br>
                <span class="text-primary">
                    dignidad y respeto
                </span>
            </h2>
            <p class="py-4 text-lg font-light">
                Cada ceremonia es una oportunidad para celebrar la vida y honrar los recuerdos.
                <br>
                Nuestras instalaciones están diseñadas para brindar paz y confort en estos momentos especiales.
            </p>
        </header>
        <article class="grid grid-cols-3 grid-rows-2 gap-10 max-w-7xl ">
            <picture
                class="relative overflow-hidden transition-all duration-500 shadow-lg group rounded-2xl hover:shadow-2xl hover:scale-105">
                <img src="{{ asset('images/memorial-flowers-CzOryykX.jpg') }}"
                    alt="Arreglos florales conmemorativos para servicios funerarios"
                    class="object-cover w-full transition-transform duration-500 h-80 group-hover:scale-110">
                <div
                    class="absolute inset-0 transition-opacity duration-300 opacity-0 bg-gradient-to-t from-black/60 via-transparent to-transparent group-hover:opacity-100">
                    <div class="absolute bottom-6 left-6 right-6">
                        <h3 class="mb-2 text-lg font-semibold text-secondary-text">Arreglos Florales</h3>
                        <p class="text-sm leading-relaxed text-white/90">
                            Arreglos florales conmemorativos para servicios funerarios
                        </p>
                    </div>
                </div>
            </picture>
            <picture
                class="relative overflow-hidden transition-all duration-500 shadow-lg group rounded-2xl hover:shadow-2xl hover:scale-105">
                <img src="{{ asset('images/hero-funeral-home-BzWvpsNv.jpg') }}"
                    alt="Arreglos florales conmemorativos para servicios funerarios"
                    class="object-cover w-full transition-transform duration-500 h-80 group-hover:scale-110">
                <div
                    class="absolute inset-0 transition-opacity duration-300 opacity-0 bg-gradient-to-t from-black/60 via-transparent to-transparent group-hover:opacity-100">
                    <div class="absolute bottom-6 left-6 right-6">
                        <h3 class="mb-2 text-lg font-semibold text-secondary-text">Nuestras Instalaciones</h3>
                        <p class="text-sm leading-relaxed text-white/90">
                            Instalaciones elegantes y cómodas para velación
                        </p>
                    </div>
                </div>
            </picture>
            <picture
                class="relative overflow-hidden transition-all duration-500 shadow-lg group rounded-2xl hover:shadow-2xl hover:scale-105">
                <img src="{{ asset('images/pexels-mateo-servia-1668337269-27849826.jpg') }}"
                    alt="Arreglos florales conmemorativos para servicios funerarios"
                    class="object-cover w-full transition-transform duration-500 h-80 group-hover:scale-110">
                <div
                    class="absolute inset-0 transition-opacity duration-300 opacity-0 bg-gradient-to-t from-black/60 via-transparent to-transparent group-hover:opacity-100">
                    <div class="absolute bottom-6 left-6 right-6">
                        <h3 class="mb-2 text-lg font-semibold text-secondary-text">Momentos de Paz</h3>
                        <p class="text-sm leading-relaxed text-white/90">
                            Momento de paz y reflexión en memoria
                        </p>
                    </div>
                </div>
            </picture>
            <picture
                class="relative overflow-hidden transition-all duration-500 shadow-lg group rounded-2xl hover:shadow-2xl hover:scale-105">
                <img src="{{ asset('images/photo-1559827260-dc66d52bef19.jpeg') }}"
                    alt="Arreglos florales conmemorativos para servicios funerarios"
                    class="object-cover w-full transition-transform duration-500 h-80 group-hover:scale-110">
                <div
                    class="absolute inset-0 transition-opacity duration-300 opacity-0 bg-gradient-to-t from-black/60 via-transparent to-transparent group-hover:opacity-100">
                    <div class="absolute bottom-6 left-6 right-6">
                        <h3 class="mb-2 text-lg font-semibold text-secondary-text">Con Dignidad y Respeto</h3>
                        <p class="text-sm leading-relaxed text-white/90">
                            Servicios funerarios con dignidad y respeto
                        </p>
                    </div>
                </div>
            </picture>
            <picture
                class="relative overflow-hidden transition-all duration-500 shadow-lg group rounded-2xl hover:shadow-2xl hover:scale-105">
                <img src="{{ asset('images/pexels-shvetsa-11368519.jpg') }}"
                    alt="Arreglos florales conmemorativos para servicios funerarios"
                    class="object-cover w-full transition-transform duration-500 h-80 group-hover:scale-110">
                <div
                    class="absolute inset-0 transition-opacity duration-300 opacity-0 bg-gradient-to-t from-black/60 via-transparent to-transparent group-hover:opacity-100">
                    <div class="absolute bottom-6 left-6 right-6">
                        <h3 class="mb-2 text-lg font-semibold text-secondary-text">Acompañamiento Familiar</h3>
                        <p class="text-sm leading-relaxed text-white/90">
                            Acompañamiento familiar en momentos difíciles
                        </p>
                    </div>
                </div>
            </picture>
            <picture
                class="relative overflow-hidden transition-all duration-500 shadow-lg group rounded-2xl hover:shadow-2xl hover:scale-105">
                <img src="{{ asset('images/photo-1517331156700-3c241d2b4d83.jpeg') }}"
                    alt="Arreglos florales conmemorativos para servicios funerarios"
                    class="object-cover w-full transition-transform duration-500 h-80 group-hover:scale-110">
                <div
                    class="absolute inset-0 transition-opacity duration-300 opacity-0 bg-gradient-to-t from-black/60 via-transparent to-transparent group-hover:opacity-100">
                    <div class="absolute bottom-6 left-6 right-6">
                        <h3 class="mb-2 text-lg font-semibold text-secondary-text">Ceremonias Memoriales</h3>
                        <p class="text-sm leading-relaxed text-white/90">
                            Ceremonias memoriales significativas
                        </p>
                    </div>
                </div>
            </picture>
        </article>
    </section>
</x-layout>
