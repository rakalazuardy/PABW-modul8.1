<?php

namespace Modules\Asynchronous\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Asynchronous\Models\Async;

class AsynchronousController extends Controller
{

    public function index(){
        $async = Async::latest()->paginate(5);
        return view('asynchronous::async.index', compact('async'));
    }

    public function create(){
        return view('asynchronous::async.create');// memanggil views
    }

    public function store(Request $request){
        $request->validate([
            'nama' => 'required',
            'nim' => 'required',
            'prodi' => 'required',
            'fakultas' => 'required',
            'universitas' => 'required',
        ]);

        Async::create($request->all());

        return redirect()->route('async.index')
            ->with('success', 'sync berhasil ditambahkan.');
    }

    public function show(Async $async){
        return view('asynchronous::async.show', compact('async'));
    }

    public function edit(Async $async){
        return view('asynchronous::async.edit', compact('async'));
    }

    public function update(Request $request, Async $async){
        $request->validate([
            'nama' => 'required',
            'nim' => 'required',
            'prodi' => 'required',
            'fakultas' => 'required',
            'universitas' => 'required',
        ]);

        $async->update($request->all());
        return redirect()->route('async.index')->with('success', 'Async berhasil diperbarui.');

    }
    public function destroy(Async $async){
        $async->delete();
        return redirect()->route('async.index')->with('success', 'Async berhasil dihapus.');
    }


    // public function index()
    // {
    //     return view('asynchronous::index');
    // }
    // public function getData()
    // {
    //     $asyncs = Async::latest()->get();
    //     return response()->json($asyncs);
    // }
    // public function store(Request $request)
    // {
    //     $request->validate([
            // 'nama' => 'required',
            // 'nim' => 'required',
            // 'prodi' => 'required',
            // 'fakultas' => 'required',
            // 'universitas' => 'required',
    //     ]);
    //     Async::updateOrCreate(
    //         ['id' => $request->id],
    //         $request->all()
    //     );
    //     return response()->json(['success' => 'Data berhasil disimpan.']);
    // }
    // public function edit($id)
    // {
    //     $asyncs = Async::find($id);
    //     return response()->json($asyncs);
    // }
    // public function destroy($id)
    // {
    //     Async::find($id)->delete();
    //     return response()->json(['success' => 'Data berhasil dihapus.']);
    // }
}
