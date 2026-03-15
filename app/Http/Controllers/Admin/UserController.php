<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Form;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        $admins = User::all();
        //dd($admins);
        return view('admin.app_users.index', compact('admins'));
    }


    public function create()
    {
        $form = Form::where('category', 'adminpage')
            ->where('title', 'user-add-edit')
            ->firstOrFail();

        return view('admin.app_users.create', compact('form'));
    }



    public function store(Request $request)
    {
        $form = Form::where('category', 'adminpage')
        ->where('title', 'user-add-edit')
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
   
    $validated = $request->validate($rules);

    // Password hash
    if (isset($validated['password'])) {
        $validated['password'] = bcrypt($validated['password']);
    }

    if (isset($validated['is_logged_in'])) {
       $validated['is_logged_in'] = strtolower($validated['is_logged_in']) === 'active';
    }

    User::create($validated);

    return redirect()->route('admin.app_users.index')
        ->with('success', 'App user created successfully');
    }

    public function toggle($id)
    {
        $admin = User::find($id);
        $admin->is_logged_in = !$admin->is_logged_in;
        $admin->save();

        return back();
    }

    public function destroy($id)
    {
        User::find($id)->delete();
        return back();
    }

    public function edit($id)
    {
        $form = Form::where('category', 'adminpage')
            ->where('title', 'user-add-edit')
            ->firstOrFail();

        $user = User::findOrFail($id);

        return view('app-users.edit', compact('form','user'));
    }

    public function update(Request $request, $id)
{
    $form = Form::where('category', 'adminpage')
        ->where('title', 'user-add-edit')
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
    if (isset($validated['password']) && $validated['password']) {
        $validated['password'] = bcrypt($validated['password']);
    } else {
        unset($validated['password']);
    }
    

    if (isset($validated['is_logged_in'])) {
       $validated['is_logged_in'] = strtolower($validated['is_logged_in']) === 'active';
    }

    User::findOrFail($id)->update($validated);

    return redirect()->route('admin.app_users.index')
        ->with('success', 'App user updated successfully');
}
}