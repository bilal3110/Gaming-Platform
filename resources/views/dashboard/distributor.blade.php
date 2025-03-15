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
                        " style="font-size: 20px"><strong>Distributors</strong></h6>
                      </div>
                        <ul class="navbar-nav flex-row align-items-center ms-auto">
                            <!-- User -->
                            <li class="nav-item navbar-dropdown dropdown-user dropdown">
                                <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);"
                                    data-bs-toggle="dropdown">
                                    <div class="avatar avatar-online">
                                        <img src="../assets/img/avatars/1.png" alt
                                            class="w-px-40 h-auto rounded-circle" />
                                    </div>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li>
                                        <a class="dropdown-item" href="#">
                                            <div class="d-flex">
                                                <div class="flex-shrink-0 me-3">
                                                    <div class="avatar avatar-online">
                                                        <img src="../assets/img/avatars/1.png" alt
                                                            class="w-px-40 h-auto rounded-circle" />
                                                    </div>
                                                </div>
                                                <div class="flex-grow-1">
                                                    <span class="fw-medium d-block">John Doe</span>
                                                    <small class="text-muted">Admin</small>
                                                </div>
                                            </div>
                                        </a>
                                    </li>
                                    <li>
                                        <div class="dropdown-divider"></div>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="#">
                                            <i class="bx bx-user me-2"></i>
                                            <span class="align-middle">My Profile</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="#">
                                            <i class="bx bx-cog me-2"></i>
                                            <span class="align-middle">Settings</span>
                                        </a>
                                    </li>
                                    <li>
                                        <div class="dropdown-divider"></div>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="javascript:void(0);">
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
                                                <form action="" method="POST">
                                                    @csrf
                                                    <div class="mb-3">
                                                        <label class="form-label"
                                                            for="basic-default-fullname">Name</label>
                                                        <input type="text" class="form-control"
                                                            id="basic-default-fullname" name="distributor_name" />
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label"
                                                            for="basic-default-company">User ID</label>
                                                        <input type="text" class="form-control"
                                                            id="basic-default-company" name="distributor_userid" />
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
                                  <h1 style="font-size: 20px; font-weight: 700; padding-top: 16px;">Rental
                                      Properties</h1>
                                  <div class="d-flex justify-content-between flex-wrap gap-3">
                                      <span class="d-flex gap-2">
                                          <span>
                                              <button id="addRent" type="button" class="btn btn-primary"
                                              data-bs-toggle="modal" data-bs-target="#largeModal">
                                              Add Distributor
                                          </button>
                                          </span>
                                          {{-- <span>
                                              <a href="{{ route('RentOutDisplay') }}" class="btn btn-success">Rent
                                                  Out</a>
                                          </span> --}}
                                      </span>
                                      <span class="d-flex">
                                          <form action="" method="GET" class="d-flex gap-2">
                                              <div class="mb-3">
                                                  <input type="text"
                                                      class="form-control border-0 shadow-none ps-1 ps-sm-2"
                                                      placeholder="Search..." aria-label="Search..." name="search" />
                                              </div>
                                              <div>
                                                  <input type="submit" class="btn btn-primary">
                                              </div>
                                              <div>
                                                  <a href="{{route('distributor')}}" class="btn btn-success">Reset</a>
                                              </div>
                                          </form>
                                      </span>

                                  </div>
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
                                            {{-- @foreach ($admin as $data)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $data->admin_name }}</td>
                                                    <td>{{ $data->admin_username }}</td>
                                                </tr>
                                            @endforeach --}}
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                            <div class="col-lg-12 mb-4">
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="demo-inline-spacing">
                                            <nav aria-label="Page navigation">
                                                <ul class="pagination">
                                                    <li class="page-item prev">
                                                        <a class="page-link" href="javascript:void(0);"><i
                                                                class="tf-icon bx bx-chevron-left"></i></a>
                                                    </li>
                                                    <li class="page-item">
                                                        <a class="page-link" href="javascript:void(0);">1</a>
                                                    </li>
                                                    <li class="page-item active">
                                                        <a class="page-link" href="javascript:void(0);">2</a>
                                                    </li>
                                                    <li class="page-item">
                                                        <a class="page-link" href="javascript:void(0);">3</a>
                                                    </li>
                                                    <li class="page-item next">
                                                        <a class="page-link" href="javascript:void(0);"><i
                                                                class="tf-icon bx bx-chevron-right"></i></a>
                                                    </li>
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