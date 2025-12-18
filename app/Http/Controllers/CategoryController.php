<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use App\Exports\CategoryExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Yajra\DataTables\DataTables;

class CategoryController extends Controller
{
    public function index()
    {
        return view('admin.category.index');
    }

    public function create()
    {
        return view('admin.category.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'status' => 'required|in:active,inactive',
        ]);

        Category::create($request->all());

        return redirect()->route('admin.category.index')->with('success', 'Category created successfully.');
    }

    public function edit(Category $category)
    {
        return view('admin.category.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'status' => 'required|in:active,inactive',
        ]);

        $category->update($request->all());

        return redirect()->route('admin.category.index')->with('success', 'Category updated successfully.');
    }

    public function destroy(Category $category)
    {
        $category->delete();
        return redirect()->route('admin.category.index')->with('success', 'Category deleted successfully.');
    }

    public function trash()
    {
        $categories = Category::onlyTrashed()->get() ?? collect();
        return view('admin.category.trash', compact('categories'));
    }

    public function restore($id)
    {
        $category = Category::withTrashed()->findOrFail($id);
        $category->restore();
        return redirect()->route('admin.category.trash')->with('success', 'Category restored successfully.');
    }

    public function forceDelete($id)
    {
        $category = Category::withTrashed()->findOrFail($id);
        $category->forceDelete();
        return redirect()->route('admin.category.trash')->with('success', 'Category permanently deleted.');
    }

    public function exportExcel()
    {
        return Excel::download(new CategoryExport, 'categories.xlsx');
    }

    public function exportPdf()
    {
        $categories = Category::all();
        $pdf = Pdf::loadView('admin.category.export-pdf', compact('categories'));
        return $pdf->download('categories.pdf');
    }

    public function datatables()
    {
        $categories = Category::select('categories.*');

        return DataTables::of($categories)
            ->addIndexColumn()
            ->addColumn('status', function ($category) {
                return '<span class="badge bg-' . ($category->status == 'active' ? 'success' : 'secondary') . '">' . ucfirst($category->status) . '</span>';
            })
            ->addColumn('action', function ($category) {
                return '<a href="' . route('admin.category.edit', $category->id) . '" class="btn btn-info btn-sm">Edit</a>
                        <form action="' . route('admin.category.delete', $category->id) . '" method="POST" style="display:inline;">
                            ' . csrf_field() . '
                            ' . method_field('DELETE') . '
                            <button class="btn btn-danger btn-sm" onclick="return confirm(\'Are you sure?\')">Hapus</button>
                        </form>';
            })
            ->rawColumns(['status', 'action'])
            ->make(true);
    }
}
