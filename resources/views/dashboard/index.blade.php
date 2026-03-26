@extends('dashboard.layout.main')
@section('main-section')

    <body>
        <!-- Layout wrapper -->
        <div class="layout-wrapper layout-content-navbar">
            <div class="layout-container">


                <!-- Layout container -->
                <div class="layout-page">
                    <!-- Navbar -->
                    <nav class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme"
                        id="layout-navbar">
                        <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none">
                            <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)">
                                <i class="bx bx-menu bx-sm"></i>
                            </a>
                        </div>

                        <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
                            <div class="nav-txt">
                                <h6 class="text-secondary my-2
                    " style="font-size: 20px">
                                    <strong>Dashboard</strong>
                                </h6>
                            </div>
                            <ul class="navbar-nav flex-row align-items-center ms-auto">
                                <!-- User -->
                                <li class="nav-item navbar-dropdown dropdown-user dropdown">
                                    <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);"
                                        data-bs-toggle="dropdown">
                                        <div class="avatar avatar-online">
                                            <img src="../dashboard/assets/img/avatars/1.png" alt
                                                class="w-px-40 h-auto rounded-circle" />
                                        </div>
                                    </a>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li>
                                            <a class="dropdown-item" href="#">
                                                <div class="d-flex">
                                                    <div class="flex-shrink-0 me-3">
                                                        <div class="avatar avatar-online">
                                                            <img src="../dashboard/assets/img/avatars/1.png" alt
                                                                class="w-px-40 h-auto rounded-circle" />
                                                        </div>
                                                    </div>
                                                    <div class="flex-grow-1">
                                                        @php
                                                            if(auth()->guard('admin')->check()){
                                                                $name = auth()->guard('admin')->user()->admin_name;
                                                                $role = "Admin";
                                                            }elseif(auth()->guard('distributor')->check()){
                                                                $name = auth()->guard('distributor')->user()->distributor_name;
                                                                $role = "Distributor";
                                                            }elseif(auth()->guard('agent')->check()){
                                                                $name = auth()->guard('agent')->user()->agent_name;
                                                                $role = "Agent";
                                                            }elseif(auth()->guard('player')->check()){
                                                                $name = auth()->guard('player')->user()->player_name;
                                                                $role = "Player";
                                                            }
                                                        @endphp
                                                        <span class="fw-medium d-block">
                                                            {{$name}}
                                                        </span>
                                                        <small class="text-muted">{{$role}}</small>
                                                    </div>
                                                </div>
                                            </a>
                                        </li>
                                        <li>
                                            <div class="dropdown-divider"></div>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="{{route('settings')}}">
                                                <i class="bx bx-cog me-2"></i>
                                                <span class="align-middle">Settings</span>
                                            </a>
                                        </li>
                                        <li>
                                            <div class="dropdown-divider"></div>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="{{ route('logout') }}">
                                                <i class="bx bx-power-off me-2"></i>
                                                <span class="align-middle">Log Out</span>
                                            </a>
                                        </li>
                                    </ul>
                                </li>
                                <!--/ User -->
                            </ul>
                        </div>
                    </nav>

                    <!-- / Navbar -->
                    <!-- Content wrapper -->
                    <div class="content-wrapper">
                        <!-- Content -->
                        <div class="container-xxl flex-grow-1 container-p-y">
                            <div class="row">
                                <div class="col-lg-12 mb-4 order-0">
                                    @if (session('success'))
                                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                                            {{ session('success') }}
                                            <button type="button" class="btn-close" data-bs-dismiss="alert"
                                                aria-label="Close"></button>
                                        </div>
                                    @else
                                        @if (session('error'))
                                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                                {{ session('error') }}
                                                <button type="button" class="btn-close" data-bs-dismiss="alert"
                                                    aria-label="Close"></button>
                                            </div>
                                        @endif
                                    @endif
                                    <div class="card">
                                        <div class="d-flex align-items-end row">
                                            <div class="col-sm-7">
                                                {{-- @if (auth()->guard('admin')->check()) --}}
                                                <div class="card-body">
                                                    <h5 class="card-title text-primary">Welcome
                                                        @if (auth()->guard('admin')->check())
                                                            {{ auth()->guard('admin')->user()->admin_name }}!🎉
                                                        @elseif (auth()->guard('distributor')->check())
                                                            {{ auth()->guard('distributor')->user()->distributor_name }}!🎉
                                                        @elseif (auth()->guard('agent')->check())
                                                            {{ auth()->guard('agent')->user()->agent_name }}!🎉
                                                        @elseif (auth()->guard('player')->check())
                                                            {{ auth()->guard('player')->user()->player_name }}!🎉
                                                        @endif
                                                    </h5>
                                                    <p class="mb-4">
                                                        Gaming is not just a hobby; it’s an escape, a challenge, and a world
                                                        where anything is possible.
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="col-sm-5 text-center text-sm-left">
                                                <div class="card-body pb-0 px-0 px-md-4">
                                                    <img src="../dashboard/assets/img/illustrations/man-with-laptop-light.png"
                                                        height="140" alt="View Badge User"
                                                        data-app-dark-img="illustrations/man-with-laptop-dark.png"
                                                        data-app-light-img="illustrations/man-with-laptop-light.png" />
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @if (auth()->guard('admin')->check())
                                    <div class="col-lg-6 col-md-4 order-1">
                                        <div class="row">
                                            <div class="col-lg-6 col-md-12 col-6 mb-4">
                                                <div class="card">
                                                    <div class="card-body">
                                                        <div
                                                            class="card-title d-flex align-items-start justify-content-between">
                                                            <div class="avatar flex-shrink-0">
                                                                {{-- <img src="../dashboard/assets/img/icons/unicons/chart-success.png" alt="chart success"
                              class="rounded" /> --}}
                                                                <i style="font-size: 34px;"
                                                                    class="fa-solid fa-users text-primary"></i>
                                                            </div>
                                                            <div class="dropdown">
                                                                <button class="btn p-0" type="button" id="cardOpt3"
                                                                    data-bs-toggle="dropdown" aria-haspopup="true"
                                                                    aria-expanded="false">
                                                                    <i class="bx bx-dots-vertical-rounded"></i>
                                                                </button>
                                                                <div class="dropdown-menu dropdown-menu-end"
                                                                    aria-labelledby="cardOpt3">
                                                                    <a class="dropdown-item" href="javascript:void(0);">View
                                                                        More</a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <span class="fw-medium d-block mb-1">Total | Admins</span>
                                                        <h3 class="card-title mb-2">{{ $adminCount }}</h3>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-6 col-md-12 col-6 mb-4">
                                                <div class="card">
                                                    <div class="card-body">
                                                        <div
                                                            class="card-title d-flex align-items-start justify-content-between">
                                                            <div class="avatar flex-shrink-0">
                                                                {{-- <img src="../dashboard/assets/img/icons/unicons/chart-success.png" alt="chart success"
                              class="rounded" /> --}}
                                                                <i style="font-size: 34px;"
                                                                    class="fa-solid fa-users text-success"></i>
                                                            </div>
                                                            <div class="dropdown">
                                                                <button class="btn p-0" type="button" id="cardOpt3"
                                                                    data-bs-toggle="dropdown" aria-haspopup="true"
                                                                    aria-expanded="false">
                                                                    <i class="bx bx-dots-vertical-rounded"></i>
                                                                </button>
                                                                <div class="dropdown-menu dropdown-menu-end"
                                                                    aria-labelledby="cardOpt3">
                                                                    <a class="dropdown-item"
                                                                        href="javascript:void(0);">View
                                                                        More</a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <span class="fw-medium d-block mb-1">Total | Distributors</span>
                                                        <h3 class="card-title mb-2">{{ $distributorCount }}</h3>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                <div class="col-12 col-md-8 col-lg-6 order-3 order-md-2">
                                    <div class="row">
                                        @if (auth()->guard('admin')->check() || auth()->guard('distributor')->check() || auth()->guard('agent')->check())
                                            <div class="col-lg-6 col-md-12 col-6 mb-4">
                                                <div class="card">
                                                    <div class="card-body">
                                                        <div
                                                            class="card-title d-flex align-items-start justify-content-between">
                                                            <div class="avatar flex-shrink-0">
                                                                <i style="font-size: 34px;"
                                                                    class="fa-solid fa-users text-danger"></i>
                                                            </div>
                                                            <div class="dropdown">
                                                                <button class="btn p-0" type="button" id="cardOpt3"
                                                                    data-bs-toggle="dropdown" aria-haspopup="true"
                                                                    aria-expanded="false">
                                                                    <i class="bx bx-dots-vertical-rounded"></i>
                                                                </button>
                                                                <div class="dropdown-menu dropdown-menu-end"
                                                                    aria-labelledby="cardOpt3">
                                                                    <a class="dropdown-item"
                                                                        href="javascript:void(0);">View
                                                                        More</a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <span class="fw-medium d-block mb-1">Total |
                                                            @if (auth()->guard('distributor')->check())
                                                                Agents
                                                            @elseif (auth()->guard('agent')->check())
                                                                Players
                                                            @else
                                                                Agents
                                                            @endif

                                                        </span>
                                                        <h3 class="card-title mb-2">
                                                            @if (auth()->guard('admin')->check())
                                                                {{ $agentCount }}
                                                            @elseif (auth()->guard('distributor')->check())
                                                                {{$agentCount}}
                                                            @elseif (auth()->guard('agent')->check())
                                                                {{$playerCount}}
                                                            @endif
                                                        </h3>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                        @if (auth()->guard('admin')->check())
                                            <div class="col-lg-6 col-md-12 col-6 mb-4">
                                                <div class="card">
                                                    <div class="card-body">
                                                        <div
                                                            class="card-title d-flex align-items-start justify-content-between">
                                                            <div class="avatar flex-shrink-0">
                                                                <i style="font-size: 34px;"
                                                                    class="fa-solid fa-users text-secondary"></i>
                                                            </div>
                                                            <div class="dropdown">
                                                                <button class="btn p-0" type="button" id="cardOpt3"
                                                                    data-bs-toggle="dropdown" aria-haspopup="true"
                                                                    aria-expanded="false">
                                                                    <i class="bx bx-dots-vertical-rounded"></i>
                                                                </button>
                                                                <div class="dropdown-menu dropdown-menu-end"
                                                                    aria-labelledby="cardOpt3">
                                                                    <a class="dropdown-item"
                                                                        href="javascript:void(0);">View
                                                                        More</a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <span class="fw-medium d-block mb-1">Total | Players
                                                        </span>
                                                        <h3 class="card-title mb-2">{{ $playerCount }}</h3>
                                                    </div>
                                                </div>
                                            </div>
                                        @else
                                            <div class="col-lg-6 col-md-12 col-6 mb-4">
                                                <div class="card">
                                                    <div class="card-body">
                                                        <div
                                                            class="card-title d-flex align-items-start justify-content-between">
                                                            <div class="avatar flex-shrink-0">
                                                                <i style="font-size: 34px;"
                                                                    class="fa-solid fa-coins text-secondary"></i>
                                                            </div>
                                                            <div class="dropdown">
                                                                <button class="btn p-0" type="button" id="cardOpt3"
                                                                    data-bs-toggle="dropdown" aria-haspopup="true"
                                                                    aria-expanded="false">
                                                                    <i class="bx bx-dots-vertical-rounded"></i>
                                                                </button>
                                                                <div class="dropdown-menu dropdown-menu-end"
                                                                    aria-labelledby="cardOpt3">
                                                                    <a class="dropdown-item"
                                                                        href="javascript:void(0);">View
                                                                        More</a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <span class="fw-medium d-block mb-1">Total | Coins
                                                        </span>
                                                        <h3 class="card-title mb-2">
                                                            @php
                                                                $guards = ['distributor', 'agent', 'player'];
                                                                $user = null;
                                                                $activeGuard = null;

                                                                foreach ($guards as $guard) {
                                                                    if (Auth::guard($guard)->check()) {
                                                                        $user = Auth::guard($guard)->user();
                                                                        $activeGuard = $guard;
                                                                        break;
                                                                    }
                                                                }

                                                                if ($user) {
                                                                    $coinsColumn = match ($activeGuard) {
                                                                        'distributor' => 'distributor_coins',
                                                                        'agent' => 'agent_coins',
                                                                        'player' => 'player_coins',
                                                                        default => null,
                                                                    };

                                                                    echo $coinsColumn && isset($user->$coinsColumn)
                                                                        ? $user->$coinsColumn
                                                                        : '0';
                                                                } else {
                                                                    echo 'User not logged in!';
                                                                }
                                                            @endphp

                                                        </h3>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            @if (auth()->guard('admin')->check())
                                <div class="row">
                                    <div class="col-lg-12 mb-4 order-0">
                                        <div class="col-lg-4 col-md-6">
                                            <!-- Large Modal -->
                                            <div class="modal fade" id="largeModal" tabindex="-1" aria-hidden="true">
                                                <div class="modal-dialog modal-lg" role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="exampleModalLabel3">Add Admin</h5>
                                                            <button type="button" class="btn-close"
                                                                data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <form action="{{ route('add-admin') }}" method="POST">
                                                                @csrf
                                                                <div class="mb-3">
                                                                    <label class="form-label"
                                                                        for="basic-default-fullname">Name</label>
                                                                    <input type="text" class="form-control"
                                                                        id="basic-default-fullname" name="admin_name" />
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label class="form-label"
                                                                        for="basic-default-company">Username</label>
                                                                    <input type="text" class="form-control"
                                                                        id="basic-default-company"
                                                                        name="admin_username" />
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label class="form-label"
                                                                        for="basic-default-phone">Password</label>
                                                                    <input type="password" id="basic-default-phone"
                                                                        class="form-control phone-mask"
                                                                        name="admin_password" />
                                                                </div>
                                                                <button type="submit"
                                                                    class="btn btn-primary">Send</button>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="demo-inline-spacing">
                                                <h1 style="font-size: 20px; font-weight: 700; padding-top: 10px;">Admins
                                                    Details</h1>
                                                <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                                    data-bs-target="#largeModal">
                                                    Add Admin
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-12 mb-4 order-0">
                                        <div class="card">
                                            <h5 class="card-header">Admins</h5>
                                            <div class="table-responsive text-nowrap">
                                                <table class="table">
                                                    <thead>
                                                        <tr>
                                                            <th>Sr No</th>
                                                            <th>Name</th>
                                                            <th>Username</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="table-border-bottom-0">
                                                        @foreach ($admin as $data)
                                                            <tr>
                                                                <td>{{ $loop->iteration }}</td>
                                                                <td>{{ $data->admin_name }}</td>
                                                                <td>{{ $data->admin_username }}</td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    {{-- Pagination Code --}}
                                    <div class="col-lg-12 mb-4">
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <div class="demo-inline-spacing">
                                                    <nav aria-label="Page navigation">
                                                        <ul class="pagination">
                                                            @if ($admin->onfirstPage())
                                                                <li class="page-item prev disabled">
                                                                    <a class="page-link"></a>
                                                                </li>
                                                            @else
                                                                <li class="page-item prev">
                                                                    <a href="{{ $admin->previousPageUrl() }}"
                                                                        class="page-link">Previous</a>
                                                                </li>
                                                            @endif
                                                            @foreach ($admin->getUrlRange(1, $admin->lastPage()) as $page => $url)
                                                                @if ($page == $admin->currentPage())
                                                                    <li class="page-item active">
                                                                        <a class="page-link"
                                                                            href="#">{{ $page }}</a>
                                                                    </li>
                                                                @else
                                                                    <li class="page-item">
                                                                        <a class="ttpage-link"
                                                                            href="{{ $url }}">{{ $page }}</a>
                                                                    </li>
                                                                @endif
                                                            @endforeach

                                                            @if ($admin->hasMorePages())
                                                                <li class="page-item next">
                                                                    <a class="page-link"
                                                                        href="{{ $admin->nextPageUrl() }}"><i
                                                                            class="tf-icon bx bx-chevron-right"></i></a>
                                                                </li>
                                                            @else
                                                                <li class="page-item next">
                                                                    <a class="page-link" href="#"><i
                                                                            class="tf-icon bx bx-chevron-right"></i></a>
                                                                </li>
                                                            @endif
                                                        </ul>
                                                    </nav>
                                                    <!--/ Basic Pagination -->
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                        <!-- / Content -->
                    @endsection
