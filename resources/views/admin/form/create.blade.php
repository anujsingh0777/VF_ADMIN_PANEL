@extends('layouts.admin')

@section('content')

<div class="container-fluid">

    <h4 class="mb-4">Create Form</h4>

    <form method="POST" action="{{ route('forms.store') }}">
        @csrf

        <!-- Form Title -->
        <div class="row mb-4">
            <div class="col-md-2 fw-bold">
                Form Title
            </div>
            <div class="col-md-8">
                <input type="text" name="title" class="form-control" required>
            </div>
        </div>
         <div class="row mb-4">
            <div class="col-md-2 fw-bold">
                Category
            </div>
            <div class="col-md-8">
                <select name="category" class="form-select type-select">
                    <option value="adminpage">Admin Page</option>
                    <option value="menulist">Menu List</option>
                </select>
            </div>
        </div>

        <hr>

        <!-- Sections -->
        <div id="sections-container"></div>

        <!-- Add Section Button (BOTTOM RIGHT) -->
        <div class="text-end mt-3">
            <button type="button" class="btn btn-primary" id="add-section-btn">
                Add New Section
            </button>
        </div>

        <!-- Save -->
        <div class="mt-4">
            <button type="submit" class="btn btn-success">
                Save Form
            </button>
        </div>

    </form>

</div>


<script>

let sectionIndex = 0;
const container = document.getElementById('sections-container');
const addBtn = document.getElementById('add-section-btn');

function createSection() {

    let currentIndex = sectionIndex;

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

        <!-- Label -->
        <div class="row mb-3">
            <div class="col-md-2">Label</div>
            <div class="col-md-8">
                <input type="text"
                       name="sections[${currentIndex}][section_label]"
                       class="form-control"
                       required>
            </div>
        </div>

        <!-- Type -->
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

        <!-- Options -->
        <div class="row mb-3 options-field" style="display:none;">
            <div class="col-md-2">Options</div>
            <div class="col-md-8">
                <input type="text"
                       name="sections[${currentIndex}][options]"
                       class="form-control"
                       placeholder="Option1, Option2">
            </div>
        </div>

        <div class="row mb-3 menu-list-field" style="display:none;">
            <div class="col-md-2">Unique Id</div>
            <div class="col-md-8">
                <input type="text"
                       name="sections[${currentIndex}][unique_id]"
                       class="form-control"
                       placeholder="unique id">
            </div>
        </div>

        <div class="row mb-3 menu-list-field" style="display:none;">
            <div class="col-md-2">Icon Class</div>
            <div class="col-md-8">
                <input type="text"
                       name="sections[${currentIndex}][icon_class]"
                       class="form-control"
                       placeholder="Icon Class">
            </div>
        </div>

        <div class="row mb-3 menu-list-field" style="display:none;">
            <div class="col-md-2">Icon Class</div>
            <div class="col-md-8">
                <input type="text"
                       name="sections[${currentIndex}][uri]"
                       class="form-control"
                       placeholder="Uri">
            </div>
        </div>

        <!-- Validation Rules -->
        <div class="row mb-3">
            <div class="col-md-2">Validation Rules</div>
            <div class="col-md-8">
                <input type="text"
                       name="sections[${currentIndex}][validation_rules]"
                       class="form-control"
                       placeholder="required|email|min:6|max:8">
            </div>
        </div>
    `;

    container.appendChild(section);

    // Delete button event
    section.querySelector('.delete-btn').addEventListener('click', function() {
        section.remove();
        renumberSections();
        updateDeleteVisibility();
    });

    // Type change event
    section.querySelector('.type-select').addEventListener('change', function() {
        let optionsDiv = section.querySelector('.options-field');
        let optionsDiv1 = section.querySelectorAll('.menu-list-field');
        if (this.value == 'menulist'){
             optionsDiv1.forEach(el => el.style.display = 'flex');
        }
        else if (this.value === 'dropdown' || 
            this.value === 'radio' || 
            this.value === 'checkbox') {
            optionsDiv1.forEach(el => el.style.display = 'none');
            optionsDiv.style.display = 'flex';
        } else {
            optionsDiv.style.display = 'none';
        }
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

// First section auto load
createSection();

// Add section button
addBtn.addEventListener('click', createSection);

</script>

@endsection