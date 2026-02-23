<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Form;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminUserController extends Controller
{
    public function index()
    {
        $admins = AdminUser::all();
        //dd($admins);
        return view('admin.admin_users.index', compact('admins'));
    }


    public function create()
    {
        $form = Form::where('category', 'adminpage')
            ->where('title', 'admin-user-add-edit')
            ->firstOrFail();

        return view('admin.admin_users.create', compact('form'));
    }



    public function store(Request $request)
    {
        $form = Form::where('category', 'adminpage')
        ->where('title', 'admin-user-add-edit')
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
    $rules['email'][] = Rule::unique('admin_users', 'email');
    $rules['username'][] = Rule::unique('admin_users', 'username');
    $validated = $request->validate($rules);

    // Password hash
    if (isset($validated['password'])) {
        $validated['password'] = bcrypt($validated['password']);
    }

    if (isset($validated['status'])) {
       $validated['is_active'] = strtolower($validated['status']) === 'active';
    }

    AdminUser::create($validated);

    return redirect()->route('admin.admin_users.index')
        ->with('success', 'Admin user created successfully');
    }

    public function toggle($id)
    {
        $admin = AdminUser::find($id);
        $admin->is_active = !$admin->is_active;
        $admin->save();

        return back();
    }

    public function destroy($id)
    {
        AdminUser::find($id)->delete();
        return back();
    }

    public function edit($id)
    {
        $form = Form::where('category', 'adminpage')
            ->where('title', 'admin-user-add-edit')
            ->firstOrFail();

        $user = AdminUser::findOrFail($id);

        return view('admin.admin_users.edit', compact('form','user'));
    }

    public function update(Request $request, $id)
{
    $form = Form::where('category', 'adminpage')
        ->where('title', 'admin-user-add-edit')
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

    $rules['email'][] = Rule::unique('admin_users', 'email')->ignore($id ?? $id, '_id');
    $rules['username'][] = Rule::unique('admin_users', 'username')->ignore($id ?? $id, '_id');
    
    $validated = $request->validate($rules);
    if (isset($validated['password']) && $validated['password']) {
        $validated['password'] = bcrypt($validated['password']);
    } else {
        unset($validated['password']);
    }
    

    if (isset($validated['status'])) {
       $validated['is_active'] = strtolower($validated['status']) === 'active';
    }

    AdminUser::findOrFail($id)->update($validated);

    return redirect()->route('admin.admin_users.index')
        ->with('success', 'Admin user updated successfully');
}
}