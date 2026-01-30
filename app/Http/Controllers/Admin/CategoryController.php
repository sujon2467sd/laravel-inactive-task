<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use Yajra\DataTables\Facades\DataTables;


class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Category::latest();

            return DataTables::of($data)
                ->addIndexColumn()

                ->addColumn('image', function ($row) {
                    if ($row->image) {
                        return '<img src="' . asset($row->image) . '" width="50">';
                    }
                    return 'No Image';
                })

                ->addColumn('action', function ($row) {
                    return '
                    <a href="' . route('admin.category.edit', $row->id) . '" class="btn btn-sm btn-primary">Edit</a>
                    <a href="' . route('admin.category.destroy', $row->id) . '" class="btn btn-sm btn-danger">Delete</a>
                ';
                })

                ->rawColumns(['image', 'action'])
                ->make(true);
        }

        return view('admin.category.index');
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // $items=Category::latest()->get();
        return view('admin.category.create_edit');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());
        return $this->update($request);
        // return $this->update($request);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $item = Category::findOrFail($id);
        return view('admin.category.create_edit', compact('item'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id = null)
    {

        // validation (keep this)
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // find or create model
        if ($id) {
            $item = Category::findOrFail($id);
            $message = 'Item updated successfully!';
        } else {
            $item = new Category();
            $message = 'Item created successfully!';
        }

        // manual assignment (this is what you want)
        $item->name = $request->name;
        $item->slug = \Str::slug($request->name);
        $item->description = $request->description;

        // image handling (your favorite logic ❤️)
        if ($request->hasFile('image')) {

            // delete old image (only on update)
            if ($id && $item->image && file_exists(public_path($item->image))) {
                unlink(public_path($item->image));
            }

            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $imagePath = 'admin/assets/images/';
            $image->move(public_path($imagePath), $imageName);

            $item->image = $imagePath . $imageName;
        }

        // dd($data)

        // save for both create & update
        $item->save();

        return redirect()
            ->route('admin.category.index')
            ->with('success', $message);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
