<x-layout>
    <div class="container py-5">

        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-6">

                <!-- Card Form -->
                <div class="card border-0 shadow-sm rounded-4">

                    <!-- Header -->
                    <div class="card-header bg-primary text-white py-3 rounded-top-4">
                        <h4 class="mb-0 fw-bold">
                            Tambah Data Fakultas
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
                        <form action="/fakultas" method="POST">
                            @csrf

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
                                >
                            </div>

                            <!-- Button -->
                            <div class="d-grid">
                                <button type="submit"
                                    class="btn btn-primary btn-lg">
                                    Simpan Data
                                </button>
                            </div>

                        </form>

                    </div>
                </div>

            </div>
        </div>

    </div>
</x-layout>