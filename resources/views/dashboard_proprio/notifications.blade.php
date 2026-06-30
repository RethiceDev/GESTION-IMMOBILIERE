<!DOCTYPE html>
<html lang="zxx">

         @include('head');
<style>
    /* Carte notification */
    .notification-card {
        transition: all 0.3s;
        cursor: pointer;
    }
    .notification-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    }

    /* Icône ronde */
    .notification-card .icon {
        transition: all 0.3s;
    }
    .notification-card:hover .icon {
        transform: scale(1.1);
    }

    /* Badge position */
    .notification-card .badge {
        font-size: 0.75rem;
        padding: 0.4em 0.65em;
    }
</style> 

<body>

    <nav class="nxl-navigation">
        @include('header');
        @include('menu_horizontal');
    </nav>

    <main class="nxl-container">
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
            <div class="container py-5">
                <div class="row justify-content-center">
                    <div class="col-12 col-lg-8 col-xxl-6">

                        <h4 class="mb-4 text-warning fw-bold">
                            <i class="bi bi-bell-fill me-2"></i> Notifications
                        </h4>

                        
                   <style>

/* Carte notification */
.notification-card{
border-radius:10px;
border:1px solid #e9ecef;
transition:0.3s;
background:#fff;
}

.notification-card:hover{
background:#f8f9fa;
box-shadow:0 6px 18px rgba(0,0,0,0.08);
}

/* icône notification */
.notification-icon{
width:40px;
height:40px;
border-radius:50%;
display:flex;
align-items:center;
justify-content:center;
background:#e7f1ff;
color:#0d6efd;
font-size:18px;
}

/* avatar */
.notification-avatar{
width:40px;
height:40px;
border-radius:50%;
object-fit:cover;
}

/* titre */
.notification-title{
font-size:14px;
font-weight:600;
}

/* message */
.notification-text{
font-size:13px;
color:#6c757d;
}

/* temps */
.notification-time{
font-size:12px;
color:#adb5bd;
}

</style>


@foreach($notifs as $notif)

<div class="card notification-card mb-3">
<div class="card-body">

<div class="d-flex align-items-start justify-content-between">

<!-- gauche -->
<div class="d-flex align-items-start gap-3">

<input type="checkbox" class="form-check-input mt-2">

<div class="notification-icon">
<i class="bi bi-bell"></i>
</div>

<div>

<div class="notification-title">
{{$notif->titre}}
<span class="badge bg-danger ms-2">New</span>
</div>

<div class="notification-text">
{{$notif->message}}
</div>

<div class="notification-time mt-1">
<i class="bi bi-clock me-1"></i> {{$notif->temps}}
</div>

</div>

</div>

<!-- droite -->
<div class="d-flex align-items-center gap-3">

<img src="assets/images/avatar/1.png" class="notification-avatar">

<div class="dropdown">
<button class="btn btn-light btn-sm" data-bs-toggle="dropdown">
<i class="bi bi-three-dots-vertical"></i>
</button>

<ul class="dropdown-menu dropdown-menu-end">




<li>
<a class="dropdown-item text-danger" href="#">
<i class="bi bi-trash me-2"></i> Supprimer
</a>
</li>

</ul>

</div>

</div>

</div>

</div>
</div>

@endforeach
                        

                        
                    </div>
                </div>
            </div>
    </main>        

</body>

