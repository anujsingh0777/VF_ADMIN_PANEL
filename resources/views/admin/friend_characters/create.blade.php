@extends('layouts.admin')

@section('content')

<div class="container-fluid">

    <h4 class="mb-4">Add Friend Character</h4>

    <form method="POST" action="{{ route('friend-characters.store') }}" enctype="multipart/form-data">
        @csrf

        {{-- CATEGORY DROPDOWN --}}
        <div class="mb-3">
            <label for="friend_category_id" class="form-label">Category <span class="text-danger">*</span></label>
            <select id="friend_category_id" name="category_id" class="form-control" required>
                <option value="">-- Select Category --</option>
                @foreach($categories as $category)
                    <option value="{{ $category->_id }}">{{ $category->name }}</option>
                @endforeach
            </select>
            @error('friend_category_id')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        @foreach($form->schema as $section)

            @php
                $name = Str::slug($section['section_label'], '_');
            @endphp

            <div class="mb-3">
                <label class="form-label">
                    {{ $section['section_label'] }}
                </label>
                <!-- Add this dropdown in your form -->

                {{-- TEXT / PASSWORD --}}
                @if($section['type'] == 'text')
                    <input type="text"
                           name="{{ $name }}"
                           class="form-control"
                           value="{{ old($name) }}">
                @endif


                 @if($section['type'] == 'textarea')
                    <textarea name="{{ $name }}" class="form-control">{{ old($name) }}</textarea>
                @endif

                {{-- IMAGE --}}
                    @if($section['type'] == 'image')

                        <input type="file"
                            name="{{ $name }}"
                            class="form-control">

                        {{-- Edit Page Preview --}}
                        @if(isset($user) && !empty($user->$name))
                            <div class="mt-2">
                                <img src="{{ asset('storage/'.$user->$name) }}"
                                    width="120"
                                    class="img-thumbnail">
                            </div>
                        @endif

                    @endif

                {{-- RADIO --}}
                @if($section['type'] == 'radio')
                    @foreach($section['options'] as $option)
                        <div class="form-check">
                            <input type="radio"
                                   name="{{ $name }}"
                                   value="{{ $option }}"
                                   class="form-check-input">
                            <label class="form-check-label">
                                {{ $option }}
                            </label>
                        </div>
                    @endforeach
                @endif

                {{-- DROPDOWN --}}
                @if($section['type'] == 'dropdown')
                    <select name="{{ $name }}" class="form-select">
                        @foreach($section['options'] as $option)
                            <option value="{{ $option }}">
                                {{ $option }}
                            </option>
                        @endforeach
                    </select>
                @endif

                @error($name)
                    <small class="text-danger">{{ $message }}</small>
                @enderror

            </div>

        @endforeach

        <button class="btn btn-success">
            Save
        </button>

    </form>

</div>

@endsection