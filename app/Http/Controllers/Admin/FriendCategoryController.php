<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FriendCategory;
use Illuminate\Http\Request;
use App\Models\Form;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class FriendcategoryController extends Controller
{
    public function index()
    {
        $admins = FriendCategory::all();
        //dd($admins);
        return view('admin.friend_categories.index', compact('admins'));
    }


    public function create()
    {
        $form = Form::where('category', 'adminpage')
            ->where('title', 'friend-category-add-edit')
            ->firstOrFail();

        return view('admin.friend_categories.create', compact('form'));
    }



    public function store(Request $request)
    {
        $form = Form::where('category', 'adminpage')
        ->where('title', 'friend-category-add-edit')
        ->firstOrFail();

    $rules = [];

    foreach ($form->schema as $section) {

        $field = Str::slug($section['section_label'], '_');
        if ($section['type'] === 'image' && $request->hasFile($field)) {
          $imageName = time().'_'.uniqid().'.'.$request->icon->extension();
          $path = $request->file($field)->storeAs('friend_categories', $imageName, 'public');
          
        }else if(!empty($section['validation_rules'])) {
            $rules[$field] = explode('|', $section['validation_rules']);
        }
    }
   
    $validated = $request->validate($rules);
    $validated['icon'] = $path;
    // Password hash
    

    if (isset($validated['status'])) {
       $validated['is_active'] = strtolower($validated['status']);
    }

    print_r($validated);
    try {
        FriendCategory::create($validated);
    } catch (\Exception $e) {
        dd($e->getMessage());
        return back()->withErrors(['unique_id' => 'Failed to generate unique ID']);
    }
    

    return redirect()->route('friend-categories.index')
        ->with('success', 'Friend category created successfully');
    }

    public function toggle($id)
    {
        $admin = FriendCategory::find($id);
        $admin->is_active = strtolower($admin->is_active) === 'active' ? 'inactive' : 'active';
        $admin->save();

        return back();
    }

    public function destroy($id)
    {
        FriendCategory::find($id)->delete();
        return redirect()->route('friend-categories.index')
        ->with('success', 'Friend category deleted successfully');
    }

    public function edit($id)
    {
        $form = Form::where('category', 'adminpage')
            ->where('title', 'friend-category-add-edit')
            ->firstOrFail();

        $user = FriendCategory::findOrFail($id);

        return view('admin.friend_categories.edit', compact('form','user'));
    }

    public function update(Request $request, $id)
{
    $form = Form::where('category', 'adminpage')
        ->where('title', 'friend-category-add-edit')
        ->firstOrFail();

    $rules = [];
    // dd($request->all());
    //dd($form->schema);
    foreach ($form->schema as $section) {
        $field = Str::slug($section['section_label'], '_');
        if(strtolower($section['section_label']) == 'password' && !$request->password ){
            continue;
        }

        if ($section['type'] === 'image' && $request->hasFile($field)) {
           $imageName = time().'_'.uniqid().'.'.$request->icon->extension();
           
            
            $validated[$field] = 'friend_categories/'.$imageName;

        // Old image delete
        if (!empty($user->$field)) {
            \Storage::disk('public')->delete($user->$field);
        }
        $path = $request->file($field)->storeAs('friend_categories', $imageName, 'public');

       
    }else if(!empty($section['validation_rules']) && $field != 'icon') {
            $rules[$field] = explode('|', $section['validation_rules']);
        }
    }

    $validated = $request->validate($rules);
    if(isset($path)) {
        $validated['icon'] = $path;
    }
    

    if (isset($validated['status'])) {
       $validated['is_active'] = strtolower($validated['status']);
    }
   
    FriendCategory::findOrFail($id)->update($validated);

    return redirect()->route('friend-categories.index')
        ->with('success', 'Friend category updated successfully');
}
}