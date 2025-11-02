<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\Service;
use App\Models\Visitor;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Http\Middleware\AdminMiddleware;

class AdminController extends Controller
{
    // Middleware auth dan admin untuk semua method
    public function __construct()
    {
        $this->middleware(['auth', AdminMiddleware::class]);
    }

    // =======================
    // DASHBOARD ADMIN
    // =======================
    public function dashboard(Request $request)
    {
        $month = $request->get('month');
        $year = $request->get('year');

        $visitors = Visitor::query();
        if ($month) $visitors->whereMonth('created_at', $month);
        if ($year) $visitors->whereYear('created_at', $year);
        $visitors = $visitors->orderBy('created_at', 'desc')->paginate(20);

        $pages = Page::all();
        $services = Service::all();

        return view('admin.dashboard', compact('visitors', 'pages', 'services'));
    }

    // =======================
    // PAGE CRUD
    // =======================
    public function listPages()
    {
        $pages = Page::all();
        return view('admin.pages.index', compact('pages'));
    }

    public function createPage()
    {
        return view('admin.pages.create');
    }

    public function storePage(Request $request)
    {
        $data = $request->only(['title', 'content']);
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('images', 'public');
        }
        Page::create($data);
        return redirect()->route('admin.page.index')->with('success', 'Halaman baru dibuat');
    }

    public function editPage(int $id)
    {
        $page = Page::findOrFail($id);
        return view('admin.pages.edit', compact('page'));
    }

    public function updatePage(Request $request, int $id)
    {
        $page = Page::findOrFail($id);
        $data = $request->only(['title', 'content']);
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('images', 'public');
            if ($page->image) Storage::disk('public')->delete($page->image);
            $data['image'] = $path;
        }
        $page->update($data);
        return redirect()->route('admin.page.index')->with('success', 'Halaman diperbarui');
    }

    // =======================
    // SERVICE CRUD
    // =======================
    public function listServices()
    {
        $services = Service::all();
        return view('admin.services.index', compact('services'));
    }

    public function createService()
    {
        return view('admin.services.create');
    }

    public function storeService(Request $request)
    {
        $data = $request->only(['name', 'description', 'price']);
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('images', 'public');
        }
        Service::create($data);
        return redirect()->route('admin.service.index')->with('success', 'Service dibuat');
    }

    public function editService(int $id)
    {
        $service = Service::findOrFail($id);
        return view('admin.services.edit', compact('service'));
    }

    public function updateService(Request $request, int $id)
    {
        $service = Service::findOrFail($id);
        $data = $request->only(['name', 'description', 'price']);
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('images', 'public');
            if ($service->image) Storage::disk('public')->delete($service->image);
            $data['image'] = $path;
        }
        $service->update($data);
        return redirect()->route('admin.service.index')->with('success', 'Service diperbarui');
    }

    public function destroyService(int $id)
    {
        $service = Service::findOrFail($id);
        if ($service->image) Storage::disk('public')->delete($service->image);
        $service->delete();
        return back()->with('success', 'Service dihapus');
    }

    // =======================
    // VISITOR CRUD DENGAN FILTER
    // =======================
    public function listVisitors(Request $request)
    {
        $filter_date  = $request->get('filter_date');  // YYYY-MM-DD
        $filter_month = $request->get('filter_month'); // YYYY-MM
        $filter_year  = $request->get('filter_year');  // YYYY

        $visitors = Visitor::query();

        if ($filter_date) {
            $visitors->whereDate('created_at', $filter_date);
        }

        if ($filter_month) {
            $exploded = explode('-', $filter_month);
            $year  = $exploded[0] ?? null;
            $month = $exploded[1] ?? null;
            if ($year && $month) {
                $visitors->whereYear('created_at', $year)->whereMonth('created_at', $month);
            }
        }

        if ($filter_year) {
            $visitors->whereYear('created_at', $filter_year);
        }

        $visitors = $visitors->orderBy('created_at', 'desc')->paginate(20);

        return view('admin.visitors.index', compact('visitors', 'filter_date', 'filter_month', 'filter_year'));
    }
}
