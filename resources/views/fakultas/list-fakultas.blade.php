<x-layout>
    <div class="container py-4">

        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-0">List Fakultas</h2>
                <small class="text-muted">
                    Data seluruh fakultas
                </small>
            </div>

            <a href="/fakultas/create" class="btn btn-primary">
                + Tambah Fakultas
            </a>
        </div>

        <!-- Card -->
        <div class="card border-0 shadow-sm">
            <div class="card-body">

                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle">

                        <thead class="table-dark">
                            <tr>
                                <th width="5%">No</th>
                                <th>Fakultas</th>
                                <th>Dekan</th>
                                <th width="25%" class="text-center">
                                    Aksi
                                </th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($fakultas as $item)
                                <tr>
                                    <td>
                                        {{ $loop->iteration }}
                                    </td>

                                    <td class="fw-semibold">
                                        {{ $item->nama_fakultas }}
                                    </td>

                                    <td>
                                        {{ $item->nama_dekan }}
                                    </td>

                                    <td>
                                        <div class="d-flex gap-2 justify-content-center">

                                            <!-- Detail -->
                                            <a href="/fakultas/{{ $item->id }}"
                                                class="btn btn-info btn-sm text-white">
                                                Detail
                                            </a>

                                            <!-- Edit -->
                                            <a href="/fakultas/{{ $item->id }}/edit"
                                                class="btn btn-warning btn-sm">
                                                Edit
                                            </a>

                                            <!-- Hapus -->
                                            <form action="/fakultas/{{ $item->id }}"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus data ini?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                    class="btn btn-danger btn-sm">
                                                    Hapus
                                                </button>
                                            </form>

                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">
                                        Data fakultas belum tersedia
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

            </div>
        </div>

    </div>
</x-layout>