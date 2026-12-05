<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>MYMEDIA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="{{asset('admin/admin.css')}}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css" integrity="sha512-QeR2VH+lsBE5LSAe1Q5EnTBbe7XTBubt8dG93Y7gidSgdMCr8nVqKcfKAMyN96SV8KDbZVTDXChatu5G2KQGzg==" crossorigin="anonymous" referrerpolicy="no-referrer">
    {{-- <link rel="stylesheet" href="{{asset('admin/plugins/fontawesome-free/css/all.min.css')}}"> --}}
    {{-- <link rel="stylesheet" href="{{asset('admin/dist/css/adminlte.min.css')}}"> --}}
</head>
<body>
    <nav class="navbar bg-body-tertiary">
        <div class="container-fluid">
            <div class="row">
                <img src="{{asset('MyImage/GImage.jpg')}}" alt="" class="col img-thumbnail" style="width: 30px; height: 100px">
                <h1 class="fst-italic col">MY MEDIA</h1>
            </div>
            <form class="d-flex" role="search">
                <span class="nav-item">
                    <h3 class="nav-link text-white">{{ Auth::user()->name }}</h3></h3>
                </span>
            </form>
        </div>
    </nav>
    <div class="container-fluid mt-4">
        <div class="row">
            <div class="col-2 fs-4 SideBar">
                <div class="m-3">
                    <a href="{{route('dashboard')}}" class="p-3"><i class="fa-solid fa-display me-5"></i>Dashboard</a>
                </div>
                <div class="m-3">
                    <a href="{{route('profilePage')}}" class="p-3"><i class="fa-regular fa-user me-5"></i>Profile</a>
                </div>
                <div class="m-3">
                    <a href="{{route('adminListPage')}}" class="p-3"><i class="fa-solid fa-user-group me-5"></i>Admin Lists</a>
                </div>
                <div class="m-3">
                    <a href="{{route('categoryPage')}}" class="p-3"><i class="fa-solid fa-layer-group me-5"></i>Categories</a>
                </div>
                <div class="m-3">
                    <a href="{{route('postPage')}}" class="p-3"><i class="fa-solid fa-newspaper me-5"></i>Posts</a>
                </div>
                <div class="m-3">
                    <a href="{{route('trendPostPage')}}" class="p-3"><i class="fa-solid fa-newspaper me-5"></i>Trend Posts</a>
                </div>

                <div class="m-3">
                    <form action="{{route('logout')}}" method="post">
                        @csrf
                        <button type="submit" class="btn btn-outline-BG TEXT fs-4 p-3"><i class="fa-solid fa-right-from-bracket me-5"></i>Logout</button>
                    </form>
                </div>
            </div>
            <div class="col me-5">
                @yield('content')
            </div>
        </div>
    </div>
</body>
@yield('script')

{{-- <script src="{{asset('admin/plugins/jquery/jquery.min.js')}}"></script> --}}
{{-- <script src="{{asset('admin/plugins/bootstrap/js/bootstrap.bundle.min.js')}}"></script> --}}
{{-- <script src="{{asset('admin/dist/js/adminlte.min.js')}}"></script> --}}
{{-- <script src="{{asset('admin/dist/js/demo.js')}}"></script> --}}

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</html>
