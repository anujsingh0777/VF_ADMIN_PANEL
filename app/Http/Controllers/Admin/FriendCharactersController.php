<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FriendCharacter;
use Illuminate\Http\Request;
use App\Models\Form;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use App\Models\FriendCategory;

class FriendCharactersController extends Controller
{
    public function index()
    {
        //$admins = FriendCharacter::all();
        //dd($admins);
         $admins = FriendCharacter::with('category')->get();
        return view('admin.friend_characters.index', compact('admins'));
    }


    public function create()
    {
        $form = Form::where('category', 'adminpage')
            ->where('title', 'friend-character-add-edit')
            ->firstOrFail();
 // GET CATEGORY LIST
    $categories = FriendCategory::all();

    return view('admin.friend_characters.create', compact('form','categories'));
        return view('admin.friend_characters.create', compact('form'));
    }



    public function store(Request $request)
    {
        $form = Form::where('category', 'adminpage')
        ->where('title', 'friend-character-add-edit')
        ->firstOrFail();

    $rules = [];

    foreach ($form->schema as $section) {

        $field = Str::slug($section['section_label'], '_');
        if ($section['type'] === 'image' && $request->hasFile($field)) {
          $path = $request->file($field)
                        ->store('admin_users', 'public');
           $validated[$field] = $path;
        }else if(!empty($section['validation_rules'])) {
            $rules[$field] = explode('|', $section['validation_rules']);
        }
    }
    print_r($rules);
    $validated = $request->validate($rules);

    // ✅ Save Category
    $validated['category_id'] = $request->category_id;

    if (isset($validated['status'])) {
        $validated['is_active'] = strtolower($validated['status']);
    }

    FriendCharacter::create($validated);

    return redirect()->route('friend-characters.index')
        ->with('success', 'Friend character created successfully');

    // Password hash
    

    if (isset($validated['status'])) {
       $validated['is_active'] = strtolower($validated['status']);
    }

    print_r($validated);
    try {
        FriendCharacter::create($validated);
    } catch (\Exception $e) {
        dd($e->getMessage());
        return back()->withErrors(['unique_id' => 'Failed to generate unique ID']);
    }
    

    return redirect()->route('friend-characters.index')
        ->with('success', 'Friend character created successfully');
    }

    public function toggle($id)
    {
        $admin = FriendCharacter::find($id);
        if (!$admin) { return back()->with('error', 'Category not found'); }
        // $admin->is_active = strtolower($admin->is_active) === 'active' ? 'inactive' : 'active';
        // $admin->save();
        $admin->is_active = strtolower($admin->is_active) == 'active' ? 'inactive' : 'active'; $admin->save(); return back()->with('success', 'Status updated');

        return back();
    }

    public function destroy($id)
    {
        FriendCharacter::find($id)->delete();
        return redirect()->route('friend-characters.index')
        ->with('success', 'Friend character deleted successfully');
    }

    public function edit($id)
    {
        $form = Form::where('category', 'adminpage')
            ->where('title', 'friend-character-add-edit')
            ->firstOrFail();

        $user = FriendCharacter::findOrFail($id);
         $categories = FriendCategory::all();

        return view('admin.friend_characters.edit', compact('form','user','categories'));
    }

    public function update(Request $request, $id)
{
    $form = Form::where('category', 'adminpage')
        ->where('title', 'friend-character-add-edit')
        ->firstOrFail();

    $rules = [];

    foreach ($form->schema as $section) {
        $field = Str::slug($section['section_label'], '_');
        if(strtolower($section['section_label']) == 'password' && !$request->password ){
            continue;
        }

        if ($section['type'] === 'image' && $request->hasFile($field)) {

        // Old image delete
        if (!empty($user->$field)) {
            \Storage::disk('public')->delete($user->$field);
        }

        $path = $request->file($field)
                        ->store('admin_users', 'public');

        $validated[$field] = $path;

    }else if(!empty($section['validation_rules'])) {
            $rules[$field] = explode('|', $section['validation_rules']);
        }
    }

  
    
    $validated = $request->validate($rules);
    
    // update category
$validated['category_id'] = $request->category_id;

FriendCharacter::findOrFail($id)->update($validated);

    if (isset($validated['status'])) {
       $validated['is_active'] = strtolower($validated['status']);
    }

    FriendCharacter::findOrFail($id)->update($validated);

    return redirect()->route('friend-characters.index')
        ->with('success', 'Friend character updated successfully');
}
}