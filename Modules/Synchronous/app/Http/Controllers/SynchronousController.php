<?php

namespace Modules\Synchronous\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Synchronous\Models\Sync;

class SynchronousController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('synchronous::index');
    }
    public function getData()
    {
        $syncs = Sync::latest()->get();
        return response()->json($syncs);
    }
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'nim' => 'required',
            'prodi' => 'required',
            'fakultas' => 'required',
            'universitas' => 'required',
        ]);
        Sync::updateOrCreate(
            ['id' => $request->id],
            $request->all()
        );
        return response()->json(['success' => 'Data berhasil disimpan.']);
    }
    public function edit($id)
    {
        $syncs = Sync::find($id);
        return response()->json($syncs);
    }
    public function destroy($id)
    {
        Sync::find($id)->delete();
        return response()->json(['success' => 'Data berhasil dihapus.']);
    }

}
