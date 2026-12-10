<?php

namespace App\Http\Controllers;

use App\Models\DiscussionChannel;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DiscussionChannelController extends Controller
{
    public function store(Request $request)
    {
        $channel = DiscussionChannel::create($this->validated($request) + ['is_active' => true]);

        return redirect()
            ->route('discussion.index', ['channel' => $channel->id])
            ->with('success', 'Grup berhasil dibuat.');
    }

    public function update(Request $request, DiscussionChannel $channel)
    {
        $channel->update($this->validated($request, $channel));

        return redirect()
            ->route('discussion.index', ['channel' => $channel->id])
            ->with('success', 'Grup berhasil diperbarui.');
    }

    /**
     * Grup diarsipkan, bukan dihapus, agar riwayat pesannya tetap ada.
     */
    public function destroy(DiscussionChannel $channel)
    {
        if (DiscussionChannel::query()->where('is_active', true)->whereKeyNot($channel->id)->doesntExist()) {
            return back()->with('error', 'Harus ada minimal satu grup aktif.');
        }

        $channel->update(['is_active' => false]);

        return redirect()->route('discussion.index')->with('success', 'Grup diarsipkan.');
    }

    private function validated(Request $request, ?DiscussionChannel $channel = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80', Rule::unique('discussion_channels', 'name')->ignore($channel?->id)],
            'description' => ['nullable', 'string', 'max:255'],
            'roles' => ['nullable', 'array'],
            'roles.*' => [Rule::in(DiscussionChannel::staffRoles())],
        ], [
            'name.required' => 'Nama grup wajib diisi.',
            'name.unique' => 'Nama grup sudah dipakai.',
        ]);

        // Tidak memilih role berarti grup terbuka untuk semua staf.
        $data['roles'] = empty($data['roles']) ? null : array_values($data['roles']);

        return $data;
    }
}
