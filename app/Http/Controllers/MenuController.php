<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Category;
use App\Exports\MenuExport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Yajra\DataTables\DataTables;

class MenuController extends Controller
{
    public function index()
    {
        $menus = Menu::with('category')->get();
        return view('admin.menu.index', compact('menus'));
    }

    public function create()
    {
        $categories = Category::where('status', 'active')->get();
        return view('admin.menu.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|in:active,inactive',
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('menus', 'public');
        }

        Menu::create($data);

        return redirect()->route('admin.menus.index')->with('success', 'Menu created successfully.');
    }

    public function edit(Menu $menu)
    {
        $categories = Category::where('status', 'active')->get();
        return view('admin.menu.edit', compact('menu', 'categories'));
    }

    public function update(Request $request, Menu $menu)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|in:active,inactive',
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            if ($menu->image) {
                Storage::disk('public')->delete($menu->image);
            }
            $data['image'] = $request->file('image')->store('menus', 'public');
        }

        $menu->update($data);

        return redirect()->route('admin.menus.index')->with('success', 'Menu updated successfully.');
    }

    public function destroy(Menu $menu)
    {
        $menu->delete();

        return redirect()->route('admin.menus.index')->with('success', 'Menu deleted successfully.');
    }

    public function exportExcel()
    {
        return Excel::download(new MenuExport, 'menus.xlsx');
    }

    public function exportPdf()
    {
        $menus = Menu::with('category')->get();
        $pdf = Pdf::loadView('admin.menu.export-pdf', compact('menus'));
        return $pdf->download('menus.pdf');
    }

    public function export(Request $request)
    {
        $format = $request->get('format', 'xlsx');

        switch ($format) {
            case 'xlsx':
                return $this->exportExcel();
            case 'csv':
                return Excel::download(new MenuExport, 'menus.csv');
            case 'pdf':
                return $this->exportPdf();
            default:
                return $this->exportExcel();
        }
    }

    public function trash()
    {
        $menuTrash = Menu::onlyTrashed()->get();
        return view('admin.menu.trash', compact('menuTrash'));
    }

    public function restore($id)
    {
        $menu = Menu::withTrashed()->findOrFail($id);
        $menu->restore();

        return redirect()->route('admin.menus.trash')->with('success', 'Menu restored successfully.');
    }

    public function deletePermanent($id)
    {
        try {
            $menu = Menu::withTrashed()->findOrFail($id);
            if ($menu->image) {
                Storage::disk('public')->delete($menu->image);
            }
            $menu->forceDelete();

            return redirect()->route('admin.menus.trash')->with('success', 'Menu permanently deleted.');
        } catch (\Exception $e) {
            return redirect()->route('admin.menus.trash')->with('error', 'Failed to delete menu: ' . $e->getMessage());
        }
    }

    public function datatables()
    {
        $menus = Menu::with('category')->select('menus.*');

        return DataTables::of($menus)
            ->addIndexColumn()
            ->addColumn('category_name', function ($menu) {
                return $menu->category ? $menu->category->name : '-';
            })
            ->addColumn('image', function ($menu) {
                return $menu->image ? '<img src="' . asset('storage/' . $menu->image) . '" width="100" height="100" class="img-thumbnail">' : '-';
            })
            ->addColumn('status', function ($menu) {
                return '<span class="badge bg-' . ($menu->status == 'active' ? 'success' : 'secondary') . '">' . ucfirst($menu->status) . '</span>';
            })
            ->addColumn('action', function ($menu) {
                return '<div class="d-flex gap-1">
                            <a href="' . route('admin.menus.edit', $menu->id) . '" class="btn btn-info btn-sm">Edit</a>
                            <form action="' . route('admin.menus.delete', $menu->id) . '" method="POST" style="display:inline;">
                                ' . csrf_field() . '
                                ' . method_field('DELETE') . '
                                <button class="btn btn-danger btn-sm" onclick="return confirm(\'Are you sure?\')">Hapus</button>
                            </form>
                        </div>';
            })
            ->rawColumns(['image', 'status', 'action'])
            ->make(true);
    }

    public function chartData()
    {
        $menuStats = Menu::selectRaw('categories.name as category_name, COUNT(menus.id) as count')
            ->join('categories', 'menus.category_id', '=', 'categories.id')
            ->groupBy('categories.name')
            ->get();

        $reservationStats = \App\Models\Reservation::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->get();

        return response()->json([
            'menuStats' => $menuStats,
            'reservationStats' => $reservationStats,
        ]);
    }
}
