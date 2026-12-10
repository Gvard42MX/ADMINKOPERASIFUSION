@php($assetUnits = \Illuminate\Support\Facades\DB::table('asset_units')->orderBy('id')->get())

<div class="modal fade" id="asset-unit-modal" tabindex="-1" role="dialog" aria-labelledby="asset-unit-modal-title" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="asset-unit-modal-title">Unit Bisnis</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Tutup"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">
                <form method="POST" action="{{ route('asset-units.store') }}" class="d-flex mb-3">
                    @csrf
                    <input type="text" name="name" class="form-control mr-2" maxlength="100" placeholder="Nama unit baru, mis. SMP" required>
                    <button type="submit" class="btn btn-primary">Tambah</button>
                </form>
                <ul class="list-group">
                    @foreach($assetUnits as $assetUnit)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span>{{ $assetUnit->name }}</span>
                            <form method="POST" action="{{ route('asset-units.destroy', $assetUnit->id) }}" onsubmit="return confirm('Hapus unit ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</div>
