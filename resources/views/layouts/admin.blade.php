<!DOCTYPE html>
<html>
<head>
    <title>AI Admin Panel</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body { background: #f4f6f9; }
        .sidebar {
            width: 250px;
            background: linear-gradient(180deg,#2c5aa0,#1e3c72);
            min-height: 100vh;
            color: white;
        }
        .sidebar a {
            color: white;
            text-decoration: none;
            padding: 12px 20px;
            display: block;
            border-radius: 8px;
            margin: 5px 10px;
        }
        .sidebar a:hover {
            background: rgba(255,255,255,0.15);
        }
        .sidebar .active {
            background: rgba(255,255,255,0.25);
        }
        .content-area {
            flex: 1;
            padding: 30px;
        }
        .card-modern {
            border-radius: 16px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            border: none;
        }
    </style>
</head>
<body>

<div class="d-flex">

    <!-- Sidebar -->
    <div class="sidebar p-3 d-flex flex-column justify-content-between">

    <!-- Top Menu -->
    <div>
        <h4 class="text-center mb-4">🤖 AI AGENT</h4>
          @foreach($dynamicMenus as $form)

             @if(is_array($form->schema))

               @foreach($form->schema as $section)
               @php
                  $url = '#';

                if (!empty($section['uri']) && Route::has($section['uri'])) {
                    $url = route($section['uri'], $form->_id ?? $form->id);
                }
                @endphp
                <a href="{{$url}}">
                    <i class="{{$section['icon_class']}}"></i>
                    {{ $section['section_label'] }}
                </a>

            @endforeach

         @endif

         @endforeach
       
    </div>

    <!-- Logout Bottom -->
    <div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-danger w-100">
                <i class="bi bi-box-arrow-right"></i> Logout
            </button>
        </form>
    </div>

</div>

    <!-- Content -->
    <div class="content-area">
        @yield('content')
    </div>

</div>

</body>
</html>