<x-layout>
    <div class="container py-5">

        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-7">

                <!-- Card -->
                <div class="card border-0 shadow-sm rounded-4">

                    <!-- Header -->
                    <div class="card-header bg-info text-white py-3 rounded-top-4">
                        <h3 class="mb-0 fw-bold">
                            Detail Fakultas
                        </h3>
                    </div>

                    <!-- Body -->
                    <div class="card-body p-4">

                        <div class="table-responsive">
                            <table class="table table-striped table-hover align-middle">

                                <tbody>

                                    <tr>
                                        <th width="35%" class="fw-semibold">
                                            Nama Fakultas
                                        </th>

                                        <td width="5%">:</td>

                                        <td class="fw-bold text-primary">
                                            {{ $fakultas->nama_fakultas }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <th class="fw-semibold">
                                            Nama Dekan
                                        </th>

                                        <td>:</td>

                                        <td>
                                            {{ $fakultas->nama_dekan }}
                                        </td>
                                    </tr>

                                </tbody>

                            </table>
                        </div>

                        <!-- Button -->
                        <div class="mt-4 d-flex gap-2">

                            <a href="/fakultas"
                                class="btn btn-secondary">
                                Kembali
                            </a>

                            <a href="/fakultas/{{ $fakultas->id }}/edit"
                                class="btn btn-warning">
                                Edit Data
                            </a>

                        </div>

                    </div>
                </div>

            </div>
        </div>

    </div>
</x-layout>