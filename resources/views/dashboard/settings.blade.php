@extends('dashboard.layout.main')
@section('main-section')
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
                                <strong>Settings</strong>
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
                            </div>
                            {{-- Update Password --}}
                            @php
                                if (auth()->guard('admin')->check()) {
                                    $route = route('updateAdminPassword', auth()->guard('admin')->user()->admin_id);
                                    $password = 'admin_password';
                                } elseif (auth()->guard('distributor')->check()) {
                                    $route = route('update-password', auth()->guard('distributor')->user()->d_id);
                                    $password = 'distributor_password';
                                } elseif (auth()->guard('agent')->check()) {
                                    $route = route('updatepasswordAgent', auth()->guard('agent')->user()->a_id);
                                    $password = 'agent_password';
                                } elseif (auth()->guard('player')->check()) {
                                    $route = route('updatePlayerpassword', auth()->guard('player')->user()->p_id);
                                    $password = 'player_password';
                                }
                            @endphp
                            <div class="col-lg-12 mb-4 order-0">
                                <div class="card">
                                    <h5 class="card-header">Update Password</h5>
                                    <div class="table-responsive text-nowrap p-4">
                                        <form action="{{ $route }}" method="POST">
                                            @csrf
                                            <div class="mb-3">
                                                <label for="" class="form-label">New Password</label>
                                                <input type="password" name="{{ $password }}" id=""
                                                    class="form-control" placeholder="" aria-describedby="helpId" />
                                            </div>
                                            <div class="mb-3">
                                                <label for="" class="form-label">Confirm Password</label>
                                                <input type="password" name="password_confirmation" id=""
                                                    class="form-control" placeholder="" aria-describedby="helpId" />
                                            </div>
                                            <input type="submit" value="Update" class="btn btn-primary">
                                        </form>
                                    </div>
                                </div>
                            </div>
                            {{-- Setting --}}
                            @if (auth()->guard('admin')->check())
                            <div class="col-lg-12 mb-4 order-0">
                                <div class="card">
                                    <h5 class="card-header">Admin Panel Settings</h5>
                                    <div class="table-responsive text-nowrap p-4">
                                        <form action="{{ route('insertSettings') }}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            <div class="mb-3">
                                                <label for="" class="form-label">Admin Panel Title</label>
                                                <input type="text" name="admin_panel_name" id=""
                                                    class="form-control" placeholder=""
                                                    value="{{ $settings->admin_panel_name ?? 'Admin' }}"
                                                    aria-describedby="helpId" />
                                            </div>
                                            <div class="mb-3">
                                                <label for="" class="form-label">Game Title</label>
                                                <input type="text" name="game_name" id=""
                                                    class="form-control" placeholder=""
                                                    value="{{ $settings->game_name ?? 'CashPot' }}"
                                                    aria-describedby="helpId" />
                                            </div>
                                            <div class="mb-3">
                                                <label for="" class="form-label">Game Icon</label>

                                                @if (!empty($settings) && !empty($settings->game_logo))
                                                    <div class="mb-2">
                                                        <img src="{{ asset('storage/image/' . $settings->game_logo) }}"
                                                            alt="Game Logo" width="100">
                                                    </div>
                                                @else
                                                    <p class="text-muted">No previous image available</p>
                                                @endif


                                                <input type="file" name="game_logo" id=""
                                                    class="form-control" placeholder="" aria-describedby="helpId" />
                                            </div>
                                            <input type="submit" value="Update" class="btn btn-primary">
                                        </form>
                                    </div>
                                </div>
                            </div>  
                            @endif
                        </div>
                        <!-- Row -->
                    </div>
                    <!-- / Content -->

                @endsection
