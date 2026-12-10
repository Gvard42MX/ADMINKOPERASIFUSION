@php($staffRoles = \App\Models\DiscussionChannel::staffRoles())

@foreach(['create' => null, 'edit' => $activeChannel] as $mode => $channel)
    <div class="modal fade" id="dc-channel-{{ $mode }}" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form method="POST" action="{{ $channel ? route('discussion.channels.update', $channel) : route('discussion.channels.store') }}">
                    @csrf
                    @if($channel) @method('PUT') @endif
                    <div class="modal-header">
                        <h5 class="modal-title">{{ $channel ? 'Atur Grup' : 'Grup Baru' }}</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Tutup"><span aria-hidden="true">&times;</span></button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Nama grup</label>
                            <input type="text" name="name" class="form-control" maxlength="80" value="{{ $channel?->name }}" required>
                        </div>
                        <div class="form-group">
                            <label>Keterangan</label>
                            <input type="text" name="description" class="form-control" maxlength="255" value="{{ $channel?->description }}">
                        </div>
                        <label>Anggota grup (kosongkan semua = semua staf)</label>
                        <div class="row">
                            @foreach($staffRoles as $role)
                                <div class="col-6">
                                    <label class="font-weight-normal">
                                        <input type="checkbox" name="roles[]" value="{{ $role }}" @checked(in_array($role, $channel?->roles ?? [], true))>
                                        {{ $role }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                        <small class="text-muted">Superadmin selalu bisa melihat semua grup.</small>
                    </div>
                    <div class="modal-footer justify-content-between">
                        <div>
                            @if($channel)
                                <button type="submit" form="dc-channel-archive" class="btn btn-outline-danger" onclick="return confirm('Arsipkan grup ini?')">Arsipkan</button>
                            @endif
                        </div>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endforeach

<form id="dc-channel-archive" method="POST" action="{{ route('discussion.channels.destroy', $activeChannel) }}" hidden>
    @csrf
    @method('DELETE')
</form>
