@extends('layouts.admin')

@section('content')

<div class="container-fluid">

<h4 class="mb-4">Edit Friend Character</h4>

<form method="POST"
      action="{{ route('friend-characters.update', $user->_id ?? $user->id) }}"
      enctype="multipart/form-data">

    @csrf
    @method('PUT')

    @foreach($form->schema as $section)

        @php
            $name = Str::slug($section['section_label'], '_');
            $type = $section['type'] ?? 'text';
            $value = old($name, $user->$name ?? '');
        @endphp

        <div class="mb-3">

            <label class="form-label fw-bold">
                {{ $section['section_label'] }}
            </label>


            {{-- TEXT --}}
            @if($type == 'text')
                <input type="text"
                       name="{{ $name }}"
                       class="form-control"
                       value="{{ strtolower($section['section_label']) != 'password' ? $value : '' }}">
            @endif


            {{-- TEXTAREA --}}
            @if($type == 'textarea')
                <textarea name="{{ $name }}"
                          class="form-control"
                          rows="4">{{ $value }}</textarea>
            @endif


            {{-- RADIO --}}
            @if($type == 'radio' && !empty($section['options']))
                @foreach($section['options'] as $option)
                    <div class="form-check">
                        <input type="radio"
                               name="{{ $name }}"
                               value="{{ $option }}"
                               class="form-check-input"
                               {{ strtolower($value) == strtolower($option) ? 'checked' : '' }}>

                        <label class="form-check-label">
                            {{ $option }}
                        </label>
                    </div>
                @endforeach
            @endif


            {{-- DROPDOWN --}}
            @if($type == 'dropdown' && !empty($section['options']))
                <select name="{{ $name }}" class="form-select">

                    <option value="">Select {{ $section['section_label'] }}</option>

                    @foreach($section['options'] as $option)

                        <option value="{{ $option }}"
                            {{ $value == $option ? 'selected' : '' }}>
                            {{ $option }}
                        </option>

                    @endforeach

                </select>
            @endif


            {{-- CHECKBOX --}}
            @if($type == 'checkbox' && !empty($section['options']))

                @php
                    $selectedValues = is_array($value) ? $value : explode(',', $value);
                @endphp

                @foreach($section['options'] as $option)

                    <div class="form-check">

                        <input type="checkbox"
                               name="{{ $name }}[]"
                               value="{{ $option }}"
                               class="form-check-input"
                               {{ in_array($option, $selectedValues) ? 'checked' : '' }}>

                        <label class="form-check-label">
                            {{ $option }}
                        </label>

                    </div>

                @endforeach

            @endif


            {{-- FILE / IMAGE --}}
            @if($type == 'file')

                <input type="file"
                       name="{{ $name }}"
                       class="form-control">

                @if(!empty($value))
                    <div class="mt-2">
                        <img src="{{ asset('storage/'.$user->$name) }}"
                             width="80"
                             class="rounded">
                    </div>
                @endif

            @endif


            {{-- VALIDATION ERROR --}}
            @error($name)
                <small class="text-danger">
                    {{ $message }}
                </small>
            @enderror

        </div>

    @endforeach

    <button type="submit" class="btn btn-success">
        Update
    </button>

</form>


</div>

@endsection
