@extends('layouts.admin')

@section('content')
 
<div class="container-fluid">

    <h4 class="mb-4">Edit Form</h4>

    <form method="POST" action="{{ route('forms.update', $form->id) }}">
        @csrf
        @method('PUT')

        <!-- Form Title -->
        <div class="row mb-4">
            <div class="col-md-2 fw-bold">
                Form Title
            </div>
            <div class="col-md-8">
                <input type="text"
                       name="title"
                       class="form-control"
                       value="{{ $form->title }}"
                       required>
            </div>
        </div>
        <div class="row mb-4">
            <div class="col-md-2 fw-bold">
                Category
            </div>
            <div class="col-md-8">
                <select name="category" class="form-select type-select {{$form->category}}">
                    <option value="adminpage" @selected($form->category == 'adminpage')>Admin Page</option>
                    <option value="menulist" @selected($form->category == 'menulist')>Menu List</option>
                </select>
            </div>
        </div>

        <hr>

        <div id="sections-container"></div>

        <div class="text-end mt-3">
            <button type="button" class="btn btn-primary" id="add-section-btn">
                Add New Section
            </button>
        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-success">
                Update Form
            </button>
        </div>

    </form>

</div>


<script>

let sectionIndex = 0;
const container = document.getElementById('sections-container');
const addBtn = document.getElementById('add-section-btn');

function createSection(data = null) {

    let currentIndex = sectionIndex;

    let label = data?.section_label ?? '';
    let type = data?.type ?? 'text';
    let validation = data?.validation_rules ?? '';
    let options = data?.options ? data.options.join(', ') : '';
    let unique_id = data?.unique_id ? data.unique_id : '';
    let icon_class = data?.icon_class ? data.icon_class : '';
    let uri = data?.uri ? data.uri : '';


    let section = document.createElement('div');
    section.classList.add('section-block','border','p-4','mb-4','position-relative');

    section.innerHTML = `
        <button type="button"
                class="btn btn-sm btn-danger delete-btn position-absolute"
                style="right:10px; top:10px;">
            X
        </button>

        <h6 class="mb-4 section-title">
            Section ${currentIndex + 1}
        </h6>

        <div class="row mb-3">
            <div class="col-md-2">Label</div>
            <div class="col-md-8">
                <input type="text"
                       name="sections[${currentIndex}][section_label]"
                       class="form-control"
                       value="${label}"
                       required>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-2">Type</div>
            <div class="col-md-8">
                <select name="sections[${currentIndex}][type]"
                        class="form-select type-select">
                    <option value="text">Text</option>
                    <option value="textarea">Textarea</option>
                    <option value="dropdown">Dropdown</option>
                    <option value="radio">Radio</option>
                    <option value="checkbox">Checkbox</option>
                    <option value="menulist">Menu List</option>
                    <option value="image">Image</option>
                </select>
            </div>
        </div>

        <div class="row mb-3 options-field" style="display:none;">
            <div class="col-md-2">Options</div>
            <div class="col-md-8">
                <input type="text"
                       name="sections[${currentIndex}][options]"
                       class="form-control"
                       value="${options}"
                       placeholder="Option1, Option2">
            </div>
        </div>

        <div class="row mb-3 menu-list-field" style="display:none;">
            <div class="col-md-2">Unique Id</div>
            <div class="col-md-8">
                <input type="text"
                       name="sections[${currentIndex}][unique_id]"
                       class="form-control"
                       placeholder="unique id"
                       value="${unique_id}"
                       >
            </div>
        </div>

        <div class="row mb-3 menu-list-field" style="display:none;">
            <div class="col-md-2">Icon Class</div>
            <div class="col-md-8">
                <input type="text"
                       name="sections[${currentIndex}][icon_class]"
                       class="form-control"
                       placeholder="Icon Class"
                       value="${icon_class}"
                       >
            </div>
        </div>
        <div class="row mb-3 menu-list-field" style="display:none;">
            <div class="col-md-2">Icon Class</div>
            <div class="col-md-8">
                <input type="text"
                       name="sections[${currentIndex}][uri]"
                       class="form-control"
                       placeholder="Uri"
                       value="${uri}"
                       >
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-2">Validation Rules</div>
            <div class="col-md-8">
                <input type="text"
                       name="sections[${currentIndex}][validation_rules]"
                       class="form-control"
                       value="${validation}"
                       placeholder="required|email|min:6|max:8">
            </div>
        </div>
    `;

    container.appendChild(section);

    let select = section.querySelector('.type-select');
    select.value = type;

    let optionsDiv = section.querySelector('.options-field');
    let optionsDiv1 = section.querySelectorAll('.menu-list-field');
    
    if (type == 'menulist'){
             optionsDiv1.forEach(el => el.style.display = 'flex');
    }
    else  if (type === 'dropdown' || type === 'radio' || type === 'checkbox') {
        optionsDiv.style.display = 'flex';
        optionsDiv1.forEach(el => el.style.display = 'none');
    }


    select.addEventListener('change', function () {
     alert(this.value);
     if (this.value == 'menulist'){
        optionsDiv.style.display = 'none';
        optionsDiv1.forEach(el => el.style.display = 'flex');
    }
    else if (this.value === 'dropdown' ||
        this.value === 'radio' ||
        this.value === 'checkbox') {

        optionsDiv.style.display = 'flex';
        optionsDiv1.forEach(el => el.style.display = 'none');
    } else {
        optionsDiv.style.display = 'none';
    }
});

    section.querySelector('.delete-btn').addEventListener('click', function() {
        section.remove();
        renumberSections();
        updateDeleteVisibility();
    });

    sectionIndex++;
    updateDeleteVisibility();
}

function renumberSections() {
    document.querySelectorAll('.section-block').forEach((sec, index) => {
        sec.querySelector('.section-title').innerText = `Section ${index + 1}`;
    });
}

function updateDeleteVisibility() {
    let sections = document.querySelectorAll('.section-block');
    sections.forEach(sec => {
        let btn = sec.querySelector('.delete-btn');
        btn.style.display = sections.length > 1 ? 'block' : 'none';
    });
}

addBtn.addEventListener('click', () => createSection());

// 🔥 Load existing schema
let existingSections = @json($form->schema);

if (existingSections && existingSections.length > 0) {
    existingSections.forEach(section => createSection(section));
} else {
    createSection();
}

</script>

@endsection