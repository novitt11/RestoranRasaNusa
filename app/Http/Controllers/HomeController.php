<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Category;
use App\Models\Reservation;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredMenus = Menu::where('status', 'active')->take(6)->get();
        return view('home', compact('featuredMenus'));
    }

    public function userHome()
    {
        $featuredMenus = Menu::where('status', 'active')->take(6)->get();
        return view('user.home', compact('featuredMenus'));
    }

    public function menu(Request $request)
    {
        $query = Menu::with('category')->where('status', 'active');

        if ($request->has('category') && $request->category) {
            $query->where('category_id', $request->category);
        }

        $menus = $query->paginate(perPage: 12);
        $categories = Category::where('status', 'active')->get();

        return view('user.menu', compact('menus', 'categories'));
    }

    public function menuDetail(Menu $menu)
    {
        $promos = $menu->promos()->where('status', 'active')->get();
        return view('user.menu-detail', compact('menu', 'promos'));
    }

    public function order(Request $request, Menu $menu)
    {

        return redirect()->route('user.transaction.store');
    }

    public function staffDashboard()
    {
        $recentReservations = Reservation::with('user')->latest()->take(5)->get();
        return view('staff.dashboard', compact('recentReservations'));
    }

    public function adminDashboard()
    {
        // Data for Menu Terlaris Chart (by category)
        $menuStats = Menu::selectRaw('categories.name as category_name, COUNT(menus.id) as count')
            ->join('categories', 'menus.category_id', '=', 'categories.id')
            ->groupBy('categories.name')
            ->get();

        $menuLabels = $menuStats->pluck('category_name')->toArray();
        $menuData = $menuStats->pluck('count')->toArray();

        // Data for Reservation Status Chart
        $reservationStats = Reservation::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->get();

        $reservationLabels = $reservationStats->pluck('status')->toArray();
        $reservationData = $reservationStats->pluck('count')->toArray();

        return view('admin.dashboard', compact('menuLabels', 'menuData', 'reservationLabels', 'reservationData'));
    }
}
