<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Form;

class FormController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $forms = Form::latest()->get();
        return view('admin.form.index', compact('forms'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.form.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
           //dd($request->all());
        $sections = collect($request->sections)->map(function ($item) {

            return [
                'section_label' => $item['section_label'],
                'type' => $item['type'],
                'is_required' => isset($item['is_required']),
                'validation_rules' => $item['validation_rules'] ?? '',
                'options' => isset($item['options'])
                    ? explode(',', $item['options'])
                    : null,
                'unique_id'=>isset($item['unique_id'])
                    ? $item['unique_id']
                    : null,
                'icon_class'=>isset($item['icon_class'])
                    ? $item['icon_class']
                    : null,
                'uri'=>isset($item['uri'])
                    ? $item['uri']
                    : null,
            ];
        })->values()->toArray();
        //dd($sections);
        $formData = [
            'title' => $request->title,
            'category' => $request->category,
            'is_active'=>true,
            'schema' => $sections
        ];
       // dd($formData);
        Form::create($formData);

        return redirect()->route('forms.index');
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
    
        $form = Form::findOrFail($id);
        return view('admin.form.edit', compact('form'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Form $form)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'sections' => 'required|array|min:1'
        ]);

        $sections = collect($request->sections)->map(function ($item) {
            return [
                'section_label' => $item['section_label'] ?? '',
                'type' => $item['type'] ?? 'text',
                'validation_rules' => $item['validation_rules'] ?? '',
                'options' => isset($item['options']) && !empty($item['options'])
                    ? array_map('trim', explode(',', $item['options']))
                    : null,
                'unique_id'=>isset($item['unique_id'])
                    ? $item['unique_id']
                    : null,
                'icon_class'=>isset($item['icon_class'])
                    ? $item['icon_class']
                    : null,
                'uri'=>isset($item['uri'])
                    ? $item['uri']
                    : null,
            ];
        })->values()->toArray();

        $form->update([
            'title' => $request->title,
            'category'=>$request->category,
            'is_active'=>true,
            'schema' => $sections
        ]);

        return redirect()
                ->route('forms.index')
                ->with('success', 'Form updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $form = Form::findOrFail($id);
        $form->delete();
        return redirect()
                ->route('forms.index')
                ->with('success', 'Form deleted successfully');
    }


    public function toggle(Form $form)
    {
        $form->update([
            'is_active' => !$form->is_active
        ]);

        return back()->with('success', 'Status updated successfully');
    }
}
