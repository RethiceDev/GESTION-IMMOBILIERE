<!DOCTYPE html>
<html lang="zxx">

         @include('head');


<body>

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
                        <h5 class="m-b-10">Customers</h5>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                        <li class="breadcrumb-item">View</li>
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
                            <a href="javascript:void(0);" class="btn btn-icon btn-light-brand successAlertMessage">
                                <i class="feather-star"></i>
                            </a>
                            <a href="javascript:void(0);" class="btn btn-icon btn-light-brand">
                                <i class="feather-eye me-2"></i>
                                <span>Follow</span>
                            </a>
                            <a href="customers-create.html" class="btn btn-primary">
                                <i class="feather-plus me-2"></i>
                                <span>Create Customer</span>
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
            <!-- [ page-header ] end -->
            <!-- [ Main Content ] start -->
            <div class="main-content">
<div class="container py-5">



<div class="main-content">
<div class="container py-5">

<style>
/* carte profil */
.profile-card{
border-radius:15px;
border:1px solid #e9ecef;
transition:0.3s;
background:#fff;
}

.profile-card:hover{
transform:translateY(-5px);
box-shadow:0 12px 25px rgba(0,0,0,0.1);
}

/* avatar */
.profile-avatar{
width:150px;
height:150px;
border-radius:50%;
object-fit:cover;
border:5px solid #dee2e6;
}

/* badge vérifié */
.profile-badge{
width:30px;
height:30px;
border-radius:50%;
background:#28a745;
display:flex;
align-items:center;
justify-content:center;
color:white;
position:absolute;
right:10px;
bottom:10px;
font-size:14px;
}

/* stats */
.profile-stats .stat-item{
flex:1;
padding:15px;
border:1px dashed #dee2e6;
border-radius:8px;
text-align:center;
}

.profile-stats .stat-item h6{
font-weight:700;
margin-bottom:0;
}

.profile-stats .stat-item p{
margin:0;
font-size:13px;
color:#6c757d;
}

/* infos */
.profile-info li{
display:flex;
justify-content:space-between;
align-items:center;
padding:10px 0;
border-bottom:1px solid #f1f3f5;
}

.profile-info li:last-child{
border-bottom:none;
}

/* boutons */
.profile-actions .btn{
border-radius:6px;
font-size:14px;
display:flex;
align-items:center;
justify-content:center;
gap:5px;
}

</style>

<div class="row justify-content-center">
<div class="col-xxl-4 col-xl-6">

<div class="card profile-card">
<div class="card-body text-center">

<!-- avatar -->
<div class="position-relative mb-3">
<img src="assets/images/avatar/1.png" alt="avatar" class="profile-avatar mx-auto d-block">
<div class="profile-badge">
<i class="bi bi-patch-check-fill"></i>
</div>
</div>

<!-- nom -->
<h5 class="fw-bold mb-2">{{ auth()->user()->nom }} {{ auth()->user()->prenom }}</h5>

<!-- stats -->
<div class="d-flex gap-2 mb-4 profile-stats">
<div class="stat-item">
<h6>28.65K</h6>
<p>Interactions</p>
</div>
<div class="stat-item">
<h6>38.85K</h6>
<p>Biens</p>
</div>
<div class="stat-item">
<h6>43.67K</h6>
<p>Likes</p>
</div>
</div>

<!-- infos -->
<ul class="list-unstyled profile-info text-start mb-4 px-3">
<li>
<span><i class="bi bi-check-circle me-2"></i> Statut</span>
<span class="badge bg-success">PROPRIETAIRE</span>
</li>
<li>
<span><i class="bi bi-telephone me-2"></i> Phone</span>
<span>0{{ auth()->user()->telephone }}</span>
</li>
<li>
<span><i class="bi bi-envelope me-2"></i> Email</span>
<span>{{ auth()->user()->email }}</span>
</li>
</ul>

<!-- boutons -->
<div class="d-flex gap-2 justify-content-center profile-actions">
<a href="javascript:void(0);" class="btn btn-light w-50">
<i class="bi bi-trash"></i> Delete
</a>
<a href="javascript:void(0);" class="btn btn-primary w-50">
<i class="bi bi-pencil-square"></i> Modifier mon profil
</a>
</div>

</div>
</div>

</div>
</div>

</div>
</div>

</div>
</div>
            <!-- [ Main Content ] end -->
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

