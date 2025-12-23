<?php

namespace App\Http\Controllers;

use App\Models\Blogs;
use App\Http\Requests\StoreBlogsRequest;
use App\Http\Requests\UpdateBlogsRequest;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class BlogsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index() : View
    {
        return view('blogs.index', [
            'blogs' => Blogs::latest()->paginate(4)
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create() : View
    {
        return view('blogs.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreBlogsRequest $request) : RedirectResponse
    {
        Blogs::create($request->validated());

        return redirect()->route('blogs.index')
                ->withSuccess('New blog is added successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Blogs $blog) : View
    {
        return view('blogs.show', compact('blog'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Blogs $blog) : View
    {
        return view('blogs.edit', compact('blog'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreBlogsRequest $request, Blogs $blog) : RedirectResponse
    {
        $product->update($request->validated());

        return redirect()->back()
                ->withSuccess('Blog is updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Blogs $blog) : RedirectResponse
    {
        $blog->delete();

        return redirect()->route('blogs.index')
                ->withSuccess('Blog is deleted successfully.');
    }
}
