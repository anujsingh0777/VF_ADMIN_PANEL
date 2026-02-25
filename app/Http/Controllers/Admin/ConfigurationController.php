<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Configuration;
use Illuminate\Http\Request;
use App\Models\Form;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ConfigurationController extends Controller
{
    public function index()
    {
        $admins = Configuration::all();
        //dd($admins);
        return view('admin.configurations.index', compact('admins'));
    }


    public function create()
    {
        $form = Form::where('category', 'adminpage')
            ->where('title', 'configurations-add-edit')
            ->firstOrFail();

        return view('admin.configurations.create', compact('form'));
    }



    public function store(Request $request)
    {
        $form = Form::where('category', 'adminpage')
        ->where('title', 'configurations-add-edit')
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

    // Password hash
    

    
       $validated['is_active'] = isset($validated['status'])?strtolower($validated['status']):'active';
    

    print_r($validated);
    try {
        Configuration::create($validated);
    } catch (\Exception $e) {
        dd($e->getMessage());
        return back()->withErrors(['unique_id' => 'Failed to generate unique ID']);
    }
    

    return redirect()->route('configurations.index')
        ->with('success', 'Configuration created successfully');
    }

    public function toggle($id)
    {
        $admin = Configuration::find($id);
        $admin->is_active = strtolower($admin->is_active) === 'active' ? 'inactive' : 'active';
        $admin->save();

        return back();
    }

    public function destroy($id)
    {
        Configuration::find($id)->delete();
        return redirect()->route('configurations.index')
        ->with('success', 'Configuration deleted successfully');
    }

    public function edit($id)
    {
        $form = Form::where('category', 'adminpage')
            ->where('title', 'configurations-add-edit')
            ->firstOrFail();

        $user = Configuration::findOrFail($id);

        return view('admin.configurations.edit', compact('form','user'));
    }

    public function update(Request $request, $id)
{
    $form = Form::where('category', 'adminpage')
        ->where('title', 'configurations-add-edit')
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
    
    

   

    Configuration::findOrFail($id)->update($validated);

    return redirect()->route('configurations.index')
        ->with('success', 'Configuration updated successfully');
}
}