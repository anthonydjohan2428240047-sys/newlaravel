<x-layout>

    <style>
        /* Animasi kedap-kedip */
        .blink-text {
            animation: blink 1s infinite;
        }

        @keyframes blink {
            0% {
                opacity: 1;
            }

            50% {
                opacity: 0.2;
            }

            100% {
                opacity: 1;
            }
        }
    </style>

    <div class="container py-5">

        <div class="row justify-content-center">
            <div class="col-md-8">

                <!-- Card -->
                <div class="card border-0 shadow-lg rounded-4">

                    <!-- Header -->
                    <div class="card-header bg-primary text-white text-center py-4 rounded-top-4">
                        <h1 class="fw-bold mb-0 blink-text">
                            Belajar Basic Laravel PAW
                        </h1>
                    </div>

                    <!-- Body -->
                    <div class="card-body text-center py-5">

                        <h3 class="text-secondary fw-semibold mb-3">
                            Selamat Datang 🚀
                        </h3>

                        <p class="text-muted fs-5">
                            Belajar CRUD Laravel menggunakan
                            Bootstrap 5 dengan tampilan modern.
                        </p>

                        <a href="/fakultas"
                            class="btn btn-primary btn-lg mt-3 px-4">
                            Lihat Data Fakultas
                        </a>

                    </div>

                </div>

            </div>
        </div>

    </div>

</x-layout>