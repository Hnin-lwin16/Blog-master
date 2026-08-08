<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminCategoryController extends Controller
{
    public function index(){
        return view('admin.categories.index',[
            'categories'=> Category::latest()->paginate(10)
        ]);
    }
    public function create(){
    
    return view('admin.categories.create');
}
public function store(){
    
    $formData = request()->validate([
        "name" => ['required'],
        'slug'=>['required',Rule::unique('categories','slug')],
  

    ]);
//    $formData['user_id']=auth()->id();
   
   Category::create($formData);

   return redirect('/');
}
public function destroy(Category $category){
    $category->delete();
    return back();
}
public function edit(Category $category){
    return view('admin.categories.edit',[
        'categories'=>Category::all(),
        'category'=>$category
    ]);
}
public function update(Category $category){
     $formData = request()->validate([
        "name" => ['required'],
        'slug'=>['required',Rule::unique('categories','slug')->ignore($category->id)],
  

    ]);
//    $formData['user_id']=auth()->id();
 
    $category->update($formData);
    return redirect('/admin/categories');
}
}
