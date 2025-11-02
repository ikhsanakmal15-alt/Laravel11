<?php
namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\Service;
use App\Models\Contact;
use App\Models\Visitor;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $req){
        $this->logVisitor($req);
        $about = Page::where('slug','about')->first();
        $services = Service::all();
        $contact = Page::where('slug','contact')->first();
        return view('landing', compact('about','services','contact'));
    }

    // Method untuk menampilkan halaman berdasarkan slug
    public function showPage($slug, Request $req){
        $this->logVisitor($req);
        $page = Page::where('slug', $slug)->firstOrFail();
        return view($slug, compact('page'));
    }

    // Method untuk menyimpan pesan kontak
    public function storeContact(Request $req){
        $req->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email',
            'phone' => 'nullable|string|max:20',
            'message' => 'required|string|max:500',
        ]);

        Contact::create($req->only(['name','email','phone','message']));

        return back()->with('success','Pesan terkirim');
    }

    // Method internal untuk log visitor
    protected function logVisitor(Request $req){
        Visitor::create([
            'ip' => $req->ip(),
            'user_agent' => $req->userAgent(),
            'path' => $req->path(),
            'visited_at' => now(),
        ]);
    }
}
