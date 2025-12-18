<?php

namespace App\Http\Controllers;

use App\Models\Promo;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PromoExport;
use Yajra\DataTables\Facades\DataTables;

class PromoController extends Controller
{
    public function index()
    {
        return view('staff.promo.index');
    }

    public function home()
    {
        $promos = Promo::where('active', 1)->orderBy('created_at', 'DESC')->limit(4)->get();
        return view('home', compact('promos'));
    }

    public function homeAllpromos()
    {
        $promos = Promo::where('active', 1)->orderBy('created_at', 'DESC')->get();
        return view('home_promos', compact('promos'));
    }

    public function create()
    {
        $menus = \App\Models\Menu::where('status', 'active')->get();
        return view('staff.promo.create', compact('menus'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'menu_id' => 'required|exists:menus,id',
            'promo_name' => 'required|string|max:255',
            'discount_type' => 'required|in:percentage,nominal',
            'discount_value' => 'required|numeric|min:0',
            'status' => 'required|in:active,inactive',
        ]);

        Promo::create($validated);

        return redirect()->route('staff.promo.index')->with('success', 'Promo berhasil dibuat.');
    }

    public function edit($id)
    {
        $promo = Promo::find($id);
        $menus = \App\Models\Menu::where('status', 'active')->get();
        return view('staff.promo.edit', compact('promo', 'menus'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'menu_id' => 'required|exists:menus,id',
            'promo_name' => 'required|string|max:255',
            'discount_type' => 'required|in:percentage,nominal',
            'discount_value' => 'required|numeric|min:0',
            'status' => 'required|in:active,inactive',
        ]);

        $promo = Promo::findOrFail($id);
        $promo->update($request->only(['menu_id', 'promo_name', 'discount_type', 'discount_value', 'status']));

        return redirect()->route('staff.promo.index')->with('success', 'Promo berhasil diperbarui.');
    }

    public function destroy(Promo $promo)
    {
        $promo->delete();
        return redirect()->route('staff.promo.index')->with('success', 'Promo berhasil dihapus.');
    }

    public function toggle($id)
    {
        $promo = Promo::findOrFail($id);
        $promo->status = $promo->status == 'active' ? 'inactive' : 'active';
        $promo->save();

        return redirect()->route('staff.promo.index')->with('success', 'Status promo berhasil diubah!');
    }

    public function export()
    {
        return Excel::download(new PromoExport, 'data-promo.xlsx');
    }

    public function trash()
    {
        $promoTrash = Promo::onlyTrashed()->get();
        return view('staff.promo.trash', compact('promoTrash'));
    }

    public function restore($id)
    {
        $promo = Promo::onlyTrashed()->find($id);
        $promo->restore();
        return redirect()->route('staff.promo.index')->with('success', 'Berhasil mengembalikan data!');
    }

    public function deletePermanent($id)
    {
        $promo = Promo::onlyTrashed()->find($id);
        $promo->forceDelete();
        return redirect()->back()->with('success', 'Berhasil menghapus data secara permanen!');
    }
 public function datatables()
    {
        $promos = Promo::with('menu');

        return DataTables::of($promos)
    ->addIndexColumn()
    ->addColumn('menu_name', function ($promos) {
        return $promos->menu->name ?? '-';
    })
    ->addColumn('actived_badge', function ($promos) {
        if ($promos->status == 'active') {
            return '<span class="badge bg-success">Aktif</span>';
        } else {
            return '<span class="badge bg-danger">Non Aktif</span>';
        }
    })
    ->addColumn('action', function($promos){
        $btDetail = '<button type="button" class="btn btn-secondary me-1"
            onclick=\'showModal(' . json_encode($promos) . ')\'>Detail</button>';

        $btnEdit = '<a href="' . route('staff.promo.edit', $promos->id) . '" class="btn btn-primary me-1">Edit</a>';

        $btDelete = '<form action="' . route('staff.promo.delete', $promos->id) . '" method="POST" style="display:inline-block">'
            . csrf_field() . method_field('DELETE') . '
            <button type="submit" class="btn btn-danger me-1">Hapus</button>
        </form>';

        $btnToggle = '
            <form action="' . route('staff.promo.toggle', $promos->id) . '" method="POST" style="display:inline-block">'
            . csrf_field() . method_field('PUT') . '
            <button type="submit" class="btn btn-warning">'
            . ($promos->status == 'active' ? 'Nonaktifkan' : 'Aktifkan') . '</button>
            </form>';

        return '<div class="d-flex justify-content-center align-items-center flex-wrap">'
            . $btnEdit . $btDelete . $btnToggle . '</div>';
    })
    ->rawColumns(['menu_name', 'actived_badge', 'action'])
    ->make(true);

    }

}
