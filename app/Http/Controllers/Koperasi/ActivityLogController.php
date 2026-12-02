<?php

namespace App\Http\Controllers\Koperasi;

use App\Exports\Koperasi\ActivityLogExport;
use App\Http\Controllers\Controller;
use App\Models\Koperasi\ActivityLog;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $query = ActivityLog::with('user')->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('aktivitas', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('nama_lengkap', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('aktivitas')) {
            $query->where('aktivitas', $request->aktivitas);
        }

        $logs = $query->paginate(15)->withQueryString();
        $aktivitas = ActivityLog::query()->select('aktivitas')->distinct()->orderBy('aktivitas')->pluck('aktivitas');

        return view('koperasi.activity_logs.index', compact('logs', 'aktivitas'));
    }

    public function export(Request $request)
    {
        return ActivityLogExport::download($request->input('search'), $request->input('aktivitas'));
    }
}
