<?php

namespace App\Http\Controllers;

use App\Http\Requests\CookieRequest;
use App\Mail\CookieCreated;
use App\Models\Cookie;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;

class CookieController extends Controller
{
    public function index(): View
    {
        $cookies = Cookie::latest('production_date')
            ->latest('id')
            ->paginate(15);

        return view('cookies.index', compact('cookies'));
    }

    public function create(): View
    {
        return view('cookies.create');
    }

    public function store(CookieRequest $request): RedirectResponse
    {
        $cookie = Cookie::create($request->validated());

        Mail::to(config('app.admin_email'))->send(new CookieCreated($cookie));

        return redirect()->route('cookies.index')->with('success', 'Cookie created successfully.');
    }

    public function show(Cookie $cookie): View
    {
        return view('cookies.show', compact('cookie'));
    }

    public function edit(Cookie $cookie): View
    {
        return view('cookies.edit', compact('cookie'));
    }

    public function update(CookieRequest $request, Cookie $cookie): RedirectResponse
    {
        $cookie->update($request->validated());

        return redirect()->route('cookies.index')->with('success', 'Cookie updated successfully.');
    }

    public function destroy(Cookie $cookie): RedirectResponse
    {
        $cookie->delete();

        return redirect()->route('cookies.index')->with('success', 'Cookie deleted successfully.');
    }
}
