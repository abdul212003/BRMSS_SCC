<div>

    <div class="dashboard-container">
        <div class="row mb-4">
            <div class="col-12">
                <h3 class="section-title">Dashboard</h3>
            </div>
        </div>


        <!-- Minimalist Stats Cards -->
        <div class="row mb-4">
            <!-- Users Registration Card -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center p-4">
                        <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                            style="width: 60px; height: 60px;">
                            <i class="fas fa-users text-primary fs-4"></i>
                        </div>
                        <h3 class="fw-bold text-dark mb-1">{{ $getUser }}</h3>
                        <p class="text-muted mb-0">Pending Registrations</p>
                        <div class="mt-2">
                            <span class="badge bg-primary bg-opacity-10 text-primary">Action Required</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pending Requests Card -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center p-4">
                        <div class="bg-warning bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                            style="width: 60px; height: 60px;">
                            <i class="fas fa-clipboard-list text-warning fs-4"></i>
                        </div>
                        <h3 class="fw-bold text-dark mb-1">{{ $getBudgetRequest }}</h3>
                        <p class="text-muted mb-0">Budget Requests</p>
                        <div class="mt-2">
                            <span class="badge bg-warning bg-opacity-10 text-warning">Pending Review</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <div class="row g-3 mb-5">
            <div class="col-xl-2 col-lg-4 col-md-6">
                <a href="/admin.general-b-r" class="text-decoration-none">
                    <div class="card-item bg-primary text-white">
                        <div class="card-content">
                            <i class="card-icon fas fa-chart-pie"></i>
                            <div class="card-title">General Budget Report</div>
                        </div>
                    </div>
                </a>
            </div>

            {{-- <div class="col-xl-2 col-lg-4 col-md-6">
                    <a href="/admin-g-b" class="text-decoration-none">
                        <div class="card-item bg-warning text-white">
                            <div class="card-content">
                                <i class="card-icon fas fa-calculator"></i>
                                <div class="card-title">Admin General Budget</div>
                                <div class="card-description">Financial insights for Admin budget</div>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-xl-2 col-lg-4 col-md-6">
                    <a href="/admin.academic-g-b" class="text-decoration-none">
                        <div class="card-item bg-info text-white">
                            <div class="card-content">
                                <i class="card-icon fas fa-graduation-cap"></i>
                                <div class="card-title">Academic General Budget</div>
                                <div class="card-description">Financial insights for Academic budget</div>
                            </div>
                        </div>
                    </a>
                </div> --}}

            {{-- <div class="col-xl-2 col-lg-4 col-md-6">
                <a href="/department.general-budget" class="text-decoration-none">
                    <div class="card-item" style="background: linear-gradient(135deg, #6a11cb, #2575fc); color: white;">
                        <div class="card-content">
                            <i class="card-icon fas fa-chart-line"></i>
                            <div class="card-title">Financial Analytics</div>
                        </div>
                    </div>
                </a>
            </div> --}}
        </div>
        <!-- Section Divider -->
        <div class="section-divider"></div>

        <div class="mt-4 mb-4">
            <livewire:department.general-budget />
        </div>

        <!-- Section Divider -->
        <div class="section-divider"></div>

        <div>
            <div class="row mb-4">
                <div class="col-12">
                    <div class="d-flex align-items-center mb-3">
                        <div class="flex-grow-1">
                            <h3 class="h4 text-primary mb-0">
                                <i class="fas fa-graduation-cap me-2"></i>Academic Division
                            </h3>
                        </div>
                        <span class="badge bg-primary fs-6">20 Academic</span>
                    </div>
                </div>
            </div>

            <div class="row g-2 mb-5">

                <div class="col-lg-2 col-md-3 col-sm-4 col-6">
                    <a href="department.c-a-s"
                        class="btn btn-outline-primary d-flex flex-column align-items-center justify-content-center p-3 border-2 shadow-sm h-100 text-decoration-none">
                        <i class="fas fa-flask fa-lg mb-2"></i>
                        <span class="fw-bold">CAS</span>

                    </a>
                </div>


                <div class="col-lg-2 col-md-3 col-sm-4 col-6">
                    <a href="department.c-b-a"
                        class="btn btn-outline-warning d-flex flex-column align-items-center justify-content-center p-3 border-2 shadow-sm h-100 text-decoration-none">
                        <i class="fas fa-chart-line fa-lg mb-2"></i>
                        <span class="fw-bold">CBA</span>

                    </a>
                </div>


                <div class="col-lg-2 col-md-3 col-sm-4 col-6">
                    <a href="department.c-c-i-s"
                        class="btn btn-outline-info d-flex flex-column align-items-center justify-content-center p-3 border-2 shadow-sm h-100 text-decoration-none">
                        <i class="fas fa-laptop-code fa-lg mb-2"></i>
                        <span class="fw-bold">CCIS</span>

                    </a>
                </div>


                <div class="col-lg-2 col-md-3 col-sm-4 col-6">
                    <a href="department.c-e-c-d"
                        class="btn btn-outline-secondary d-flex flex-column align-items-center justify-content-center p-3 border-2 shadow-sm h-100 text-decoration-none">
                        <i class="fas fa-hands-helping fa-lg mb-2"></i>
                        <span class="fw-bold">CECD</span>

                    </a>
                </div>


                <div class="col-lg-2 col-md-3 col-sm-4 col-6">
                    <a href="department.c-m-a-h-s"
                        class="btn btn-outline-primary d-flex flex-column align-items-center justify-content-center p-3 border-2 shadow-sm h-100 text-decoration-none">
                        <i class="fas fa-user-md fa-lg mb-2"></i>
                        <span class="fw-bold">CMAHS</span>

                    </a>
                </div>


                <div class="col-lg-2 col-md-3 col-sm-4 col-6">
                    <a href="department.c-o-a"
                        class="btn btn-outline-success d-flex flex-column align-items-center justify-content-center p-3 border-2 shadow-sm h-100 text-decoration-none">
                        <i class="fas fa-pencil-ruler fa-lg mb-2"></i>
                        <span class="fw-bold">COA</span>

                    </a>
                </div>


                <div class="col-lg-2 col-md-3 col-sm-4 col-6">
                    <a href="department.c-t-e"
                        class="btn btn-outline-danger d-flex flex-column align-items-center justify-content-center p-3 border-2 shadow-sm h-100 text-decoration-none">
                        <i class="fas fa-chalkboard-teacher fa-lg mb-2"></i>
                        <span class="fw-bold">CTE</span>

                    </a>
                </div>


                <div class="col-lg-2 col-md-3 col-sm-4 col-6">
                    <a href="department.c-t-h-e-o"
                        class="btn btn-outline-warning d-flex flex-column align-items-center justify-content-center p-3 border-2 shadow-sm h-100 text-decoration-none">
                        <i class="fas fa-pray fa-lg mb-2"></i>
                        <span class="fw-bold">CTHEO</span>

                    </a>
                </div>


                <div class="col-lg-2 col-md-3 col-sm-4 col-6">
                    <a href="department.e-t-d"
                        class="btn btn-outline-info d-flex flex-column align-items-center justify-content-center p-3 border-2 shadow-sm h-100 text-decoration-none">
                        <i class="fas fa-tv fa-lg mb-2"></i>
                        <span class="fw-bold">ETD</span>

                    </a>
                </div>


                <div class="col-lg-2 col-md-3 col-sm-4 col-6">
                    <a href="department.extension"
                        class="btn btn-outline-secondary d-flex flex-column align-items-center justify-content-center p-3 border-2 shadow-sm h-100 text-decoration-none">
                        <i class="fas fa-external-link-alt fa-lg mb-2"></i>
                        <span class="fw-bold">EXTENSION</span>

                    </a>
                </div>


                <div class="col-lg-2 col-md-3 col-sm-4 col-6">
                    <a href="department.g-t-s-u"
                        class="btn btn-outline-success d-flex flex-column align-items-center justify-content-center p-3 border-2 shadow-sm h-100 text-decoration-none">
                        <i class="fas fa-user-graduate fa-lg mb-2"></i>
                        <span class="fw-bold">GTSU</span>

                    </a>
                </div>

                <div class="col-lg-2 col-md-3 col-sm-4 col-6">
                    <a href="department.h-courier"
                        class="btn btn-outline-danger d-flex flex-column align-items-center justify-content-center p-3 border-2 shadow-sm h-100 text-decoration-none">
                        <i class="fas fa-newspaper fa-lg mb-2"></i>
                        <span class="fw-bold text-center">HIGH COURIER</span>

                    </a>
                </div>


                <div class="col-lg-2 col-md-3 col-sm-4 col-6">
                    <a href="department.h-s-u"
                        class="btn btn-outline-info d-flex flex-column align-items-center justify-content-center p-3 border-2 shadow-sm h-100 text-decoration-none">
                        <i class="fas fa-school fa-lg mb-2"></i>
                        <span class="fw-bold">HSU</span>

                    </a>
                </div>


                <div class="col-lg-2 col-md-3 col-sm-4 col-6">
                    <a href="department.j-h-s"
                        class="btn btn-outline-success d-flex flex-column align-items-center justify-content-center p-3 border-2 shadow-sm h-100 text-decoration-none">
                        <i class="fas fa-user-graduate fa-lg mb-2"></i>
                        <span class="fw-bold">JHS</span>

                    </a>
                </div>


                <div class="col-lg-2 col-md-3 col-sm-4 col-6">
                    <a href="department.n-s-t-p"
                        class="btn btn-outline-danger d-flex flex-column align-items-center justify-content-center p-3 border-2 shadow-sm h-100 text-decoration-none">
                        <i class="fas fa-flag fa-lg mb-2"></i>
                        <span class="fw-bold">NSTP</span>

                    </a>
                </div>


                <div class="col-lg-2 col-md-3 col-sm-4 col-6">
                    <a href="department.o-s-a-s"
                        class="btn btn-outline-warning d-flex flex-column align-items-center justify-content-center p-3 border-2 shadow-sm h-100 text-decoration-none">
                        <i class="fas fa-users fa-lg mb-2"></i>
                        <span class="fw-bold">OSAS</span>

                    </a>
                </div>


                <div class="col-lg-2 col-md-3 col-sm-4 col-6">
                    <a href="department.research"
                        class="btn btn-outline-secondary d-flex flex-column align-items-center justify-content-center p-3 border-2 shadow-sm h-100 text-decoration-none">
                        <i class="fas fa-search fa-lg mb-2"></i>
                        <span class="fw-bold">RESEARCH</span>

                    </a>
                </div>


                <div class="col-lg-2 col-md-3 col-sm-4 col-6">
                    <a href="department.s-collegian"
                        class="btn btn-outline-primary d-flex flex-column align-items-center justify-content-center p-3 border-2 shadow-sm h-100 text-decoration-none">
                        <i class="fas fa-newspaper fa-lg mb-2"></i>
                        <span class="fw-bold text-center">SOUTHERN COLLEGIAN</span>

                    </a>
                </div>


                <div class="col-lg-2 col-md-3 col-sm-4 col-6">
                    <a href="department.s-h-s"
                        class="btn btn-outline-success d-flex flex-column align-items-center justify-content-center p-3 border-2 shadow-sm h-100 text-decoration-none">
                        <i class="fas fa-user-graduate fa-lg mb-2"></i>
                        <span class="fw-bold">SHS</span>

                    </a>
                </div>

                <div class="col-lg-2 col-md-3 col-sm-4 col-6">
                    <a href="department.torch"
                        class="btn btn-outline-warning d-flex flex-column align-items-center justify-content-center p-3 border-2 shadow-sm h-100 text-decoration-none">
                        <i class="fas fa-fire fa-lg mb-2"></i>
                        <span class="fw-bold">TORCH</span>

                    </a>
                </div>

                <div class="col-lg-2 col-md-3 col-sm-4 col-6">
                    <a href="department.c-s-w"
                        class="btn btn-outline-info d-flex flex-column align-items-center justify-content-center p-3 border-2 shadow-sm h-100 text-decoration-none">
                        <i class="fas fa-handshake fa-lg mb-2"></i>
                        <span class="fw-bold">CSW</span>

                    </a>
                </div>
            </div>


            <div class="row mb-4">
                <div class="col-12">
                    <div class="d-flex align-items-center mb-3">
                        <div class="flex-grow-1">
                            <h3 class="h4 text-success mb-0">
                                <i class="fas fa-cogs me-2"></i>Admin Division
                            </h3>
                        </div>
                        <span class="badge bg-success fs-6">10 Admin</span>
                    </div>
                </div>
            </div>

            <div class="row g-2">

                <div class="col-lg-2 col-md-3 col-sm-4 col-6">
                    <a href="department.pres-office"
                        class="btn btn-outline-info d-flex flex-column align-items-center justify-content-center p-3 border-2 shadow-sm h-100 text-decoration-none">
                        <i class="fas fa-user-tie fa-lg mb-2"></i>
                        <span class="fw-bold text-center">PRESIDENT OFFICE</span>
                    </a>
                </div>


                <div class="col-lg-2 col-md-3 col-sm-4 col-6">
                    <a href="department.v-p-a-a"
                        class="btn btn-outline-info d-flex flex-column align-items-center justify-content-center p-3 border-2 shadow-sm h-100 text-decoration-none">
                        <i class="fas fa-user-graduate fa-lg mb-2"></i>
                        <span class="fw-bold">VPAA</span>

                    </a>
                </div>


                <div class="col-lg-2 col-md-3 col-sm-4 col-6">
                    <a href="department.h-r-d-o"
                        class="btn btn-outline-warning d-flex flex-column align-items-center justify-content-center p-3 border-2 shadow-sm h-100 text-decoration-none">
                        <i class="fas fa-users fa-lg mb-2"></i>
                        <span class="fw-bold">HRDO</span>

                    </a>
                </div>


                <div class="col-lg-2 col-md-3 col-sm-4 col-6">
                    <a href="department.s-r-s-u"
                        class="btn btn-outline-danger d-flex flex-column align-items-center justify-content-center p-3 border-2 shadow-sm h-100 text-decoration-none">
                        <i class="fas fa-user-shield fa-lg mb-2"></i>
                        <span class="fw-bold">SRSU</span>

                    </a>
                </div>


                <div class="col-lg-2 col-md-3 col-sm-4 col-6">
                    <a href="department.b-f-s-u"
                        class="btn btn-outline-primary d-flex flex-column align-items-center justify-content-center p-3 border-2 shadow-sm h-100 text-decoration-none">
                        <i class="fas fa-money-bill-wave fa-lg mb-2"></i>
                        <span class="fw-bold">BFSU</span>

                    </a>
                </div>


                <div class="col-lg-2 col-md-3 col-sm-4 col-6">
                    <a href="department.i-t-s-u"
                        class="btn btn-outline-primary d-flex flex-column align-items-center justify-content-center p-3 border-2 shadow-sm h-100 text-decoration-none">
                        <i class="fas fa-server fa-lg mb-2"></i>
                        <span class="fw-bold">ITSU</span>

                    </a>
                </div>


                <div class="col-lg-2 col-md-3 col-sm-4 col-6">
                    <a href="department.t-s-u"
                        class="btn btn-outline-primary d-flex flex-column align-items-center justify-content-center p-3 border-2 shadow-sm h-100 text-decoration-none">
                        <i class="fas fa-tools fa-lg mb-2"></i>
                        <span class="fw-bold">TSU</span>

                    </a>
                </div>

                <div class="col-lg-2 col-md-3 col-sm-4 col-6">
                    <a href="department.h-o-u-s-i-n-g"
                        class="btn btn-outline-secondary d-flex flex-column align-items-center justify-content-center p-3 border-2 shadow-sm h-100 text-decoration-none">
                        <i class="fas fa-home fa-lg mb-2"></i>
                        <span class="fw-bold">HOUSING</span>

                    </a>
                </div>


                <div class="col-lg-2 col-md-3 col-sm-4 col-6">
                    <a href="department.book-store"
                        class="btn btn-outline-success d-flex flex-column align-items-center justify-content-center p-3 border-2 shadow-sm h-100 text-decoration-none">
                        <i class="fas fa-book fa-lg mb-2"></i>
                        <span class="fw-bold text-center">BOOK STORE</span>
                    </a>
                </div>

                <div class="col-lg-2 col-md-3 col-sm-4 col-6">
                    <a href="department.g-s-u"
                        class="btn btn-outline-primary d-flex flex-column align-items-center justify-content-center p-3 border-2 shadow-sm h-100 text-decoration-none">
                        <i class="fas fa-truck-moving fa-lg mb-2"></i>
                        <span class="fw-bold">GSU</span>
                    </a>
                </div>
            </div>
        </div>

    </div>

</div>
