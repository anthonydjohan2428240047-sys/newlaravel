<x-layout>
    <div class="container py-5">

        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-6">

                <!-- Card -->
                <div class="card border-0 shadow-sm rounded-4">

                    <!-- Header -->
                    <div class="card-header bg-warning py-3 rounded-top-4">
                        <h4 class="mb-0 fw-bold text-dark">
                            Edit Data Fakultas
                        </h4>
                    </div>

                    <!-- Body -->
                    <div class="card-body p-4">
   @if ($errors  -> any())
            <div class="Alert alert-danger">
                <ul>
                    @foreach ($errors ->all() as $error)
                    <li>{{ $error }}</li>

                     @endforeach
                </ul>
             </div>
             @endif
                        <form action="/fakultas/{{ $fakultas->id }}" method="POST">
                            @csrf
                            @method("PUT")

                            <!-- Nama Fakultas -->
                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    Nama Fakultas
                                </label>

                                <input
                                    name="nama_fakultas"
                                    type="text"
                                    placeholder="Masukkan nama fakultas"
                                    class="form-control form-control-lg"
                                    value="{{ $fakultas->nama_fakultas }}"
                                >
                            </div>

                            <!-- Nama Dekan -->
                            <div class="mb-4">
                                <label class="form-label fw-semibold">
                                    Nama Dekan
                                </label>

                                <input
                                    name="nama_dekan"
                                    type="text"
                                    placeholder="Masukkan nama dekan"
                                    class="form-control form-control-lg"
                                    value="{{ $fakultas->nama_dekan }}"
                                >
                            </div>

                            <!-- Action Button -->
                            <div class="d-flex gap-2">

                                <a href="/fakultas"
                                    class="btn btn-secondary btn-lg w-50">
                                    Kembali
                                </a>

                                <button type="submit"
                                    class="btn btn-warning btn-lg w-50 text-dark fw-semibold">
                                    Update Data
                                </button>

                            </div>

                        </form>

                    </div>
                </div>

            </div>
        </div>

    </div>
</x-layout>