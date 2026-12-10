<?php

namespace App\Http\Controllers\Asset;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AssetUnitController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:asset_units,name'],
        ], [
            'name.required' => 'Nama unit bisnis wajib diisi.',
            'name.unique' => 'Unit bisnis ini sudah ada.',
        ]);

        DB::table('asset_units')->insert(['name' => trim($data['name']), 'created_at' => now(), 'updated_at' => now()]);

        return back()->with('success', 'Unit bisnis berhasil ditambahkan.');
    }

    public function destroy(int $unit)
    {
        $name = DB::table('asset_units')->where('id', $unit)->value('name');
        abort_if($name === null, 404);

        if (DB::table('assets')->where('unit', $name)->exists()) {
            return back()->with('error', "Unit {$name} masih dipakai aset sehingga tidak bisa dihapus.");
        }

        DB::table('asset_units')->where('id', $unit)->delete();

        return back()->with('success', 'Unit bisnis berhasil dihapus.');
    }
}
