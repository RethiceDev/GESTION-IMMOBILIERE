<!DOCTYPE html>
<html lang="zxx">

         @include('head');


<body>

    <style>
        /* Pagination centrée et stylée */
        .pagination {
            border-radius: 50px;
            overflow: hidden;
            box-shadow: 0 0 10px rgba(0,0,0,0.05);
            padding: 0.2rem 0.5rem;
            background-color: #fff;
        }

        .pagination .page-item .page-link {
            border-radius: 50px;
            margin: 0 3px;
            color: #28a745; /* Vert */
            border: 1px solid #28a745;
            min-width: 40px;
            text-align: center;
            transition: all 0.3s;
        }

        .pagination .page-item.active .page-link {
            background-color: #28a745;
            color: #fff;
            border-color: #28a745;
        }

        .pagination .page-item .page-link:hover {
            background-color: #28a745;
            color: #fff;
            border-color: #28a745;
        }

        .pagination .page-item.disabled .page-link {
            color: #ccc;
            border-color: #ccc;
            pointer-events: none;
            cursor: not-allowed;
        }
    </style>
   
    <!--! ================================================================ !-->
    <!--! [Start] Navigation Manu !-->
    <!--! ================================================================ !-->
    <nav class="nxl-navigation">
        @include('header');
        @include('menu_horizontal');
    </nav>

     <main class="nxl-container">
        <div class="nxl-content">
            <!-- [ page-header ] start -->
            <div class="page-header">
                <div class="page-header-left d-flex align-items-center">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Payment</h5>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                        <li class="breadcrumb-item">Payment</li>
                    </ul>
                </div>
                <div class="page-header-right ms-auto">
                    <div class="page-header-right-items">
                        <div class="d-flex d-md-none">
                            <a href="javascript:void(0)" class="page-header-right-close-toggle">
                                <i class="feather-arrow-left me-2"></i>
                                <span>Back</span>
                            </a>
                        </div>
                        <div class="d-flex align-items-center gap-2 page-header-right-items-wrapper">
                            <a href="javascript:void(0);" class="btn btn-icon btn-light-brand" data-bs-toggle="collapse" data-bs-target="#collapseOne">
                                <i class="feather-bar-chart"></i>
                            </a>



                            <a href="invoice-create.html" class="btn btn-primary">
                                <i class="feather-plus me-2"></i>
                                <span>Poster un bien</span>
                            </a>
                        </div>
                    </div>
                    <div class="d-md-none d-flex align-items-center">
                        <a href="javascript:void(0)" class="page-header-right-open-toggle">
                            <i class="feather-align-right fs-20"></i>
                        </a>
                    </div>
                </div>
            </div>
            <div id="collapseOne" class="accordion-collapse collapse page-header-collapse">
                <div class="accordion-body pb-2">

                </div>
            </div>
            <!-- [ page-header ] end -->
            <!-- [ Main Content ] start -->
            <div class="main-content">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card stretch stretch-full">
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-hover" id="paymentList">
                                        <thead>
                                            <tr>


                                                <th>Bien</th>
                                                <th>Type de Transaction</th>
                                                <th>Type</th>
                                                <th>Date</th>
                                                <th>Derniere modification</th>
                                                <th>Status</th>
                                                <th class="text-end">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                          @foreach($biens as $bien)
                                            <tr class="single-item">


                                                <td>
                                                    <a href="javascript:void(0)" class="hstack gap-3">
                                                        <div class="avatar-image avatar-md">
                                                            <img src="{{ asset('storage/'.$bien->photo_un) }}" alt="" class="img-fluid">                                                        </div>
                                                        </div>
                                                    </a>
                                                </td>
                                                <td><a href="invoice-view.html" class="fw-bold">{{$bien->type_operation}}</a></td>
                                                <td class="fw-bold text-dark">{{$bien->type_bien}}</td>
                                                <td>{{$bien->created_at}}</td>
                                                <td><a href="javascript:void(0);">{{$bien->updated_at}}</a></td>
                                                <td>
                                                    <div class="badge bg-soft-success text-success">{{$bien->statut}}</div>
                                                </td>
                                                <td>
                                                    <div class="hstack gap-2 justify-content-end">
                                                        <a  class="avatar-text avatar-md" href="{{ route('details', $bien ->id) }}">
                                                            <i class="feather feather-eye"></i>
                                                        </a>
                                                        <div class="dropdown">
                                                            <a href="javascript:void(0)" class="avatar-text avatar-md" data-bs-toggle="dropdown" data-bs-offset="0,21">
                                                                <i class="feather feather-more-horizontal"></i>
                                                            </a>
                                                            <ul class="dropdown-menu">
                                                                <li>
                                                                    <a href="{{ route('mise_en_loc', $bien ->id)}}" class="dropdown-item" href="javascript:void(0)">
                                                                        <i class="feather feather-edit-3 me-3"></i>
                                                                        <span>Modifier</span>
                                                                    </a>
                                                                </li>
                                                                
                                                            </ul>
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
                    </div>
                </div>
            </div>
            <!-- [ Main Content ] end -->
        </div>
        <div class="mt-4 d-flex justify-content-center">
                     {{ $biens->links('pagination::bootstrap-4') }}
       </div>

        <!-- [ Footer ] start -->
        <footer class="footer">
            <p class="fs-11 text-muted fw-medium text-uppercase mb-0 copyright">
                <span>Copyright ©</span>
                <script>
                    document.write(new Date().getFullYear());
                </script>
            </p>
            <p><span>By: <a target="_blank" href="https://wrapbootstrap.com/user/theme_ocean" target="_blank">theme_ocean</a></span> • <span>Distributed by: <a target="_blank" href="https://themewagon.com" target="_blank">ThemeWagon</a></span></p>
            <div class="d-flex align-items-center gap-4">
                <a href="javascript:void(0);" class="fs-11 fw-semibold text-uppercase">Help</a>
                <a href="javascript:void(0);" class="fs-11 fw-semibold text-uppercase">Terms</a>
                <a href="javascript:void(0);" class="fs-11 fw-semibold text-uppercase">Privacy</a>
            </div>
        </footer>
        <!-- [ Footer ] end -->
    </main>

 </body>

