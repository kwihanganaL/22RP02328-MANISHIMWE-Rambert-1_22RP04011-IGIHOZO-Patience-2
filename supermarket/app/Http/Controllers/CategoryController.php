<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
class CategoryController extends Controller
{
    // public function index(){
    //     return view('category.dashboard');
    // }

    public function index()
{
    $category = Category::first(); // Or any logic to fetch a category
    return view('category.dashboard', compact('category'));
}


    public function create(){

        return view('category.add');
    }


    public function store(Request $request){


        $request->validate([

            'name' => 'required|max:255',
            'description' => 'required|max:1000',
        ],
        [

            'name.required' => 'ugomba kuba ufite izina',
            'name.max' => 'izina rigomba kuba rifite nibura inyuguti 255',
            'description.required' => 'ugomba kuba ufite ibisobanuro',
            'description.max' => 'ibisobanuro bigomba kuba bifite nibura inyuguti 1000',
        ]);

        $category= Category::create([

            'name' => $request->name,
            'description' => $request->description,

        ]);

        if ($category) {
           return back()->with('success','Category inserted well');
        }

        return back()->with('error','failed to insert category');


    }

    public function show(){

        $category= Category::all();
        return view('category.view')->with(['category'=>$category]);
    }


    public function destroy($id){

        $category = Category::findOrFail($id);
        $category->delete();
        return redirect()->route('category.index');

    }

    public function edit($id){

        $category = Category::findOrFail($id);
        return view('category.edit')->with(['category' => $category]);

    }


    public function update(Request $request, $id){


        $request->validate([
            'name' => 'required|max:255',
            'description' => 'required|max:1000',
        ],
        [
            'name.required' => 'ugomba kuba ufite izina',
            'name.max' => 'izina rigomba kuba rifite nibura inyuguti 255',
            'description.required' => 'ugomba kuba ufite ibisobanuro',
            'description.max' => 'ibisobanuro bigomba kuba bifite nibura inyuguti 1000',
        ]);

        $category = Category::findOrFail($id);


        $update = $category->update([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        if ($update) {
            return back()->with('success', 'Category Updated successfully');
        }

        return back()->with('error', 'Failed to update');

    }

}
