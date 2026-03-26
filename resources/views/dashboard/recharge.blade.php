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
                                <strong>Distributors</strong>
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
                                                    <h5 class="modal-title" id="exampleModalLabel3">Add Distributor</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <form action="{{ route('add-dist') }}" method="POST">
                                                        @csrf
                                                        <input type="hidden" name="admin_id"
                                                            value="{{ auth()->user()->admin_id ?? 1 }}" />
                                                        <div class="mb-3">
                                                            <label class="form-label"
                                                                for="basic-default-fullname">Name</label>
                                                            <input type="text" class="form-control"
                                                                id="basic-default-fullname" name="distributor_name" />
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label"
                                                                for="basic-default-phone">Password</label>
                                                            <input type="password" id="basic-default-phone"
                                                                class="form-control phone-mask"
                                                                name="distributor_password" />
                                                        </div>
                                                        <button type="submit" class="btn btn-primary">Send</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div>
                                        <h1 style="font-size: 20px; font-weight: 700; padding-top: 16px;">Recharge History
                                        </h1>
                                        <div class="d-flex justify-content-between flex-wrap gap-3">
                                            <span class="d-flex">
                                                <form action="{{ route('viewRecharge') }}" method="GET"
                                                    class="d-flex gap-2">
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
                                                        <a href="{{ route('viewRecharge') }}"
                                                            class="btn btn-success">Reset</a>
                                                    </div>
                                                </form>
                                            </span>

                                        </div>
                                    </div>
                                </div>
                            </div>
                            @php
                                $user = Auth::user();
                                $role = null;

                                if (Auth::guard('admin')->check()) {
                                    $role = 'admin';
                                } elseif (Auth::guard('distributor')->check()) {
                                    $role = 'distributor';
                                } elseif (Auth::guard('agent')->check()) {
                                    $role = 'agent';
                                }
                            @endphp
                            <div class="col-lg-12 mb-4 order-0">
                                <div class="card">
                                    <h5 class="card-header">Recharge</h5>
                                    <div class="table-responsive text-nowrap">
                                        <table class="table">
                                            <thead>
                                                <tr>
                                                    <th>Sr No</th>
                                                    <th>User ID</th>
                                                    <th>Recharge By</th>
                                                    <th>Recharge IP</th>
                                                    <th>Coins</th>
                                                    <th>Date</th>
                                                </tr>
                                            </thead>
                                            <tbody class="table-border-bottom-0">
                                                @php $count = 1; @endphp
                                                @forelse ($recharges as $recharge)
                                                    @if (
                                                        $role === 'admin' ||
                                                            ($role === 'distributor' && $recharge->recharge_by === 'distributor') ||
                                                            ($role === 'agent' && $recharge->recharge_by === 'agent'))
                                                        <tr>
                                                            <td>{{ $count++ }}</td>
                                                            <td>{{ $recharge->recharge_id }}</td>
                                                            <td>{{ ucfirst($recharge->recharge_by) }}</td>
                                                            <td>{{ $recharge->recharge_ip }}</td>
                                                            <td>{{ $recharge->recharge_coins }}</td>
                                                            <td>{{ \Carbon\Carbon::parse($recharge->created_at)->format('Y-m-d') }}
                                                            </td>
                                                        </tr>
                                                    @endif
                                                @empty
                                                    <tr>
                                                        <td colspan="6">No records found.</td>
                                                    </tr>
                                                @endforelse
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
                                                    @if ($recharges->onfirstPage())
                                                        <li class="page-item prev disabled">
                                                            <a class="page-link"></a>
                                                        </li>
                                                    @else
                                                        <li class="page-item prev">
                                                            <a href="{{ $recharges->previousPageUrl() }}"
                                                                class="page-link">Previous</a>
                                                        </li>
                                                    @endif
                                                    @foreach ($recharges->getUrlRange(1, $recharges->lastPage()) as $page => $url)
                                                        @if ($page == $recharges->currentPage())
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

                                                    @if ($recharges->hasMorePages())
                                                        <li class="page-item next">
                                                            <a class="page-link"
                                                                href="{{ $recharges->nextPageUrl() }}"><i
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
