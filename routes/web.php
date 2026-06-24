<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\Article;
use App\Models\User;
use App\Models\CompanyProfile;
use App\Models\Service;
use Barryvdh\DomPDF\Facade\Pdf;

// =====================
// PUBLIC ROUTES
// =====================

Route::get('/', function () {
    return view('pages.home');
});

Route::get('/about', function () {
    $profile = CompanyProfile::first();
    return view('pages.about', compact('profile'));
});

Route::get('/services', function () {
    $services = Service::all();
    return view('pages.services', compact('services'));
});

Route::get('/contact', function () {
    return view('pages.contact');
});

Route::get('/articles', function () {
    $articles = Article::all();
    return view('pages.articles', compact('articles'));
});

Route::get('/articles/{id}', function ($id) {
    $article = Article::findOrFail($id);
    return view('pages.article-detail', compact('article'));
});

// =====================
// AUTH ROUTES
// =====================

Route::get('/admin/login', function () {
    if (session('admin_logged_in')) {
        return redirect('/admin/dashboard');
    }
    return view('auth.login');
});

Route::post('/admin/login', function (Request $request) {
    $request->validate([
        'email'    => 'required|email',
        'password' => 'required',
    ]);

    $user = User::where('email', $request->email)->first();

    if ($user && Hash::check($request->password, $user->password)) {
        session([
            'admin_logged_in' => true,
            'admin_name'      => $user->name,
            'admin_email'     => $user->email,
        ]);
        return redirect('/admin/dashboard');
    }

    return back()->with('error', 'Email atau password salah.');
});

Route::post('/admin/logout', function () {
    session()->flush();
    return redirect('/admin/login')->with('error', 'Berhasil logout.');
});

// =====================
// ADMIN ROUTES (protected)
// =====================

Route::middleware('is_admin')->prefix('admin')->group(function () {

    // Dashboard
    Route::get('/dashboard', function () {
        $totalArticles = Article::count();
        $totalServices = Service::count();
        return view('admin.dashboard', compact('totalArticles', 'totalServices'));
    });

    // ---- ARTIKEL ----
    Route::get('/articles', function () {
        $articles = Article::latest()->get();
        return view('admin.articles.index', compact('articles'));
    });

    Route::get('/articles/create', function () {
        return view('admin.articles.create');
    });

    Route::post('/articles', function (Request $request) {
        $request->validate([
            'title'    => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'content'  => 'required|string',
            'image'    => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('articles', 'public');
        }

        Article::create([
            'title'    => $request->title,
            'category' => $request->category,
            'content'  => $request->content,
            'image'    => $imagePath,
        ]);

        return redirect('/admin/articles')->with('success', 'Artikel berhasil ditambahkan!');
    });

    Route::get('/articles/{id}/edit', function ($id) {
        $article = Article::findOrFail($id);
        return view('admin.articles.edit', compact('article'));
    });

    Route::put('/articles/{id}', function (Request $request, $id) {
        $request->validate([
            'title'    => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'content'  => 'required|string',
            'image'    => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $article = Article::findOrFail($id);

        $imagePath = $article->image;
        if ($request->hasFile('image')) {
            if ($article->image) {
                Storage::disk('public')->delete($article->image);
            }
            $imagePath = $request->file('image')->store('articles', 'public');
        }

        $article->update([
            'title'    => $request->title,
            'category' => $request->category,
            'content'  => $request->content,
            'image'    => $imagePath,
        ]);

        return redirect('/admin/articles')->with('success', 'Artikel berhasil diupdate!');
    });

    Route::delete('/articles/{id}', function ($id) {
        $article = Article::findOrFail($id);
        if ($article->image) {
            Storage::disk('public')->delete($article->image);
        }
        $article->delete();
        return redirect('/admin/articles')->with('success', 'Artikel berhasil dihapus!');
    });

    // ---- PDF ARTIKEL ----
    Route::get('/articles/pdf', function () {
        $articles = Article::all();
        $pdf = Pdf::loadView('admin.articles.pdf', compact('articles'));
        return $pdf->download('laporan-artikel.pdf');
    });

    // ---- PROFIL PERUSAHAAN ----
    Route::get('/profile', function () {
        $profile = CompanyProfile::firstOrFail();
        return view('admin.profile.edit', compact('profile'));
    });

    Route::put('/profile', function (Request $request) {
        $request->validate([
            'name'    => 'required|string|max:255',
            'vision'  => 'required|string',
            'mission' => 'required|string',
            'history' => 'required|string',
            'address' => 'required|string|max:255',
        ]);

        $profile = CompanyProfile::firstOrFail();
        $profile->update($request->only('name', 'vision', 'mission', 'history', 'address'));

        return redirect('/admin/profile')->with('success', 'Profil perusahaan berhasil diupdate!');
    });

    // ---- LAYANAN ----
    Route::get('/services', function () {
        $services = Service::all();
        return view('admin.services.index', compact('services'));
    });

    Route::get('/services/create', function () {
        return view('admin.services.create');
    });

    Route::post('/services', function (Request $request) {
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'required|string',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('services', 'public');
        }

        Service::create([
            'name'        => $request->name,
            'description' => $request->description,
            'image'       => $imagePath,
        ]);

        return redirect('/admin/services')->with('success', 'Layanan berhasil ditambahkan!');
    });

    Route::get('/services/{id}/edit', function ($id) {
        $service = Service::findOrFail($id);
        return view('admin.services.edit', compact('service'));
    });

    Route::put('/services/{id}', function (Request $request, $id) {
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'required|string',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $service = Service::findOrFail($id);

        $imagePath = $service->image;
        if ($request->hasFile('image')) {
            if ($service->image) {
                Storage::disk('public')->delete($service->image);
            }
            $imagePath = $request->file('image')->store('services', 'public');
        }

        $service->update([
            'name'        => $request->name,
            'description' => $request->description,
            'image'       => $imagePath,
        ]);

        return redirect('/admin/services')->with('success', 'Layanan berhasil diupdate!');
    });

    Route::delete('/services/{id}', function ($id) {
        $service = Service::findOrFail($id);
        if ($service->image) {
            Storage::disk('public')->delete($service->image);
        }
        $service->delete();
        return redirect('/admin/services')->with('success', 'Layanan berhasil dihapus!');
    });

});