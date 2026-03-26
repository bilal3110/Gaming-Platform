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
                                <strong>Players</strong>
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
                                <div class="col-lg-12 col-md-6">
                                    <!-- Large Modal -->
                                    <div class="modal fade" id="largeModal" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-lg" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="exampleModalLabel3">Add Player</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <form action="{{route('add-player')}}" method="POST">
                                                        @csrf
                                                        @if (auth()->guard('agent')->check())
                                                            <input type="hidden" name="a_id"
                                                                value="{{ auth()->guard('agent')->user()->a_id }}" />
                                                        @else
                                                            <label for="distributor">Select Agent:</label>
                                                            <select name="a_id" id="distributor" class="form-control">
                                                                @foreach ($agents as $agent)
                                                                    <option value="{{ $agent->a_id }}">
                                                                        {{ $agent->agent_id }}</option>
                                                                @endforeach
                                                            </select>
                                                        @endif

                                                        <div class="mb-3">
                                                            <label for="agent_name">Name</label>
                                                            <input type="text" class="form-control" name="player_name"
                                                                required />
                                                        </div>

                                                        <div class="mb-3">
                                                            <label for="agent_password">Password</label>
                                                            <input type="password" class="form-control"
                                                                name="player_password" required />
                                                        </div>

                                                        <button type="submit" class="btn btn-primary">Add Player</button>
                                                    </form>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div>
                                        <h1 style="font-size: 20px; font-weight: 700; padding-top: 16px;">Player Details
                                        </h1>
                                        <div class="d-flex justify-content-between flex-wrap gap-3">
                                            <span class="d-flex gap-2">
                                                <span>
                                                    <button id="addRent" type="button" class="btn btn-primary"
                                                        data-bs-toggle="modal" data-bs-target="#largeModal">
                                                        Add Player
                                                    </button>
                                                </span>
                                                {{-- <span>
                                              <a href="{{ route('RentOutDisplay') }}" class="btn btn-success">Rent
                                                  Out</a>
                                          </span> --}}
                                            </span>
                                            <span class="d-flex">
                                                <form action="{{route('player')}}" method="GET" class="d-flex gap-2">
                                                    <div class="mb-3">
                                                        <input type="text"
                                                            class="form-control border-0 shadow-none ps-1 ps-sm-2"
                                                            placeholder="Search..." aria-label="Search..."
                                                            name="search" />
                                                    </div>
                                                    <div>
                                                        <input type="submit" class="btn btn-primary">
                                                    </div>
                                                    <div>
                                                        <a href="{{route('player')}}" class="btn btn-success">Reset</a>
                                                    </div>
                                                </form>
                                            </span>

                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-12 mb-4 order-0">
                                <div class="card">
                                    <h5 class="card-header">Players</h5>
                                    <div class="table-responsive text-nowrap">
                                        <table class="table">
                                            <thead>
                                                <tr>
                                                    <th>Sr No</th>
                                                    <th>Name</th>
                                                    <th>User ID</th>
                                                    <th>Coins</th>
                                                    <th>Status</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody class="table-border-bottom-0">
                                                @foreach ($players as $player)
                                                    <tr>
                                                        <td>{{ $loop->iteration }}</td>
                                                        <td>{{ $player->player_name }}</td>
                                                        <td>{{ $player->player_id }}</td>
                                                        <td>{{ $player->player_coins ?? '00' }}</td>
                                                        <td>{{ $player->player_status == 1 ? 'Active' : 'Ban' }}
                                                        </td>
                                                        <td>
                                                            <div class="dropdown">
                                                                <button type="button"
                                                                    class="btn p-0 dropdown-toggle hide-arrow"
                                                                    data-bs-toggle="dropdown">
                                                                    <i class="bx bx-dots-vertical-rounded"></i>
                                                                </button>
                                                                <div class="dropdown-menu">
                                                                    <a class="dropdown-item"
                                                                        href="{{route('updatePlayerStatus',$player->p_id)}}">Ban</a>
                                                                    <a class="dropdown-item"
                                                                        href="{{route('updatePlayerStatus',$player->p_id)}}">Unban</a>
                                                                    @if (auth()->guard('agent')->check())
                                                                        <a class="dropdown-item"
                                                                            href="{{route('viewPlayer',$player->p_id)}}">View</a>
                                                                    @endif

                                                                </div>
                                                            </div>
                                                        </td>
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
                                                    @if ($players->onfirstPage())
                                                        <li class="page-item prev disabled">
                                                            <a class="page-link"></a>
                                                        </li>
                                                    @else
                                                        <li class="page-item prev">
                                                            <a href="{{ $players->previousPageUrl() }}"
                                                                class="page-link">Previous</a>
                                                        </li>
                                                    @endif
                                                    @foreach ($players->getUrlRange(1, $players->lastPage()) as $page => $url)
                                                        @if ($page == $players->currentPage())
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

                                                    @if ($players->hasMorePages())
                                                        <li class="page-item next">
                                                            <a class="page-link" href="{{ $players->nextPageUrl() }}"><i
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
                        <!-- Row -->
                    </div>
                    <!-- / Content -->

                @endsection
