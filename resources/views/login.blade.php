<!DOCTYPE html>
<html lang="en">

  <head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <title>IMMOSearch</title>

    <!-- Bootstrap core CSS -->
    <link href="{{asset('storage/vendor/bootstrap/css/bootstrap.min.css')}}" rel="stylesheet">


    <!-- Additional CSS Files -->
    <link rel="stylesheet" href="{{asset('storage/assets/css/fontawesome.css')}}">
    <link rel="stylesheet" href="{{asset('storage/assets/css/templatemo-villa-agency.css')}}">
    <link rel="stylesheet" href="{{asset('storage/assets/css/owl.css')}}">
    <link rel="stylesheet" href="{{asset('storage/assets/css/animate.css')}}">
    <link rel="stylesheet"href="https://unpkg.com/swiper@7/swiper-bundle.min.css"/>
<!--

TemplateMo 591 villa agency

https://templatemo.com/tm-591-villa-agency

-->
  </head>
  

  <style>
      .alert-error {
        background-color: #fff2f2;
        color: #d93025;
        border: 1px solid #f5c2c2;
        padding: 8px 12px;
        border-radius: 8px;
        margin-top: 6px;
        font-size: 14px;
        animation: fadeIn 0.3s ease-in-out;
      }

      @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-3px); }
        to { opacity: 1; transform: translateY(0); }
      }

      input.is-invalid {
        border-color: #d93025 !important;
        background-color: #fff8f8;
      }
    </style>


<body>

  <!-- ***** Preloader Start ***** -->
  <div id="js-preloader" class="js-preloader">
    <div class="preloader-inner">
      <span class="dot"></span>
      <div class="dots">
        <span></span>
        <span></span>
        <span></span>
      </div>
    </div>
  </div>
  <!-- ***** Preloader End ***** -->

  <div class="sub-header">
    <div class="container">
      <div class="row">
        <div class="col-lg-8 col-md-8">
          <ul class="info">
            <li><i class="fa fa-envelope"></i> info@company.com</li>
            <li><i class="fa fa-map"></i> Sunny Isles Beach, FL 33160</li>
          </ul>
        </div>
        <div class="col-lg-4 col-md-4">
          <ul class="social-links">
            <li><a href="#"><i class="fab fa-facebook"></i></a></li>
            <li><a href="https://x.com/minthu" target="_blank"><i class="fab fa-twitter"></i></a></li>
            <li><a href="#"><i class="fab fa-linkedin"></i></a></li>
            <li><a href="#"><i class="fab fa-instagram"></i></a></li>
          </ul>
        </div>
      </div>
    </div>
  </div>

  <!-- ***** Header Area Start ***** -->
  <header class="header-area header-sticky">
    <div class="container">
        <div class="row">
            <div class="col-12">
                @include('navigation')
            </div>
        </div>
    </div>
  </header>
  <!-- ***** Header Area End ***** -->

  <div class="page-heading header-text">
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <span class="breadcrumb"><a href="#">Home</a>  /  Poster un Bien</span>
          <h3>Connexion</h3>
        </div>
      </div>
    </div>
  </div>

  <div class="contact-page section">
    <div class="container">
      <div class="row">
   
        <div class="col-lg-6">

          @if (session('success'))
              <div class="alert alert-success" role="alert">
                  {{ session('success') }}
              </div>
          @endif
         

          <form id="contact-form" action="{{route('connexion')}}" method="post">
            @csrf
            <div class="row">

              <div class="col-lg-12">
                <fieldset>
                  <label for="email">Addresse Email</label>
                  <input type="email" name="email" id="email" pattern="[^ @]*@[^ @]*" placeholder="Your E-mail..." value="{{ old('email') }}"
                  class="@error('email') is-invalid @enderror">
                  @error('email')
                    <div class="alert-error" role="alert">
                      {{ $message }}
                    </div>
                  @enderror
                </fieldset>
              </div>
               <div class="col-lg-12">
                <fieldset>
                  <label for="pass">Mot de passe</label>
                  <input type="password" name="password" id="pass" placeholder="Your Password..." autocomplete="on"class="@error('email') is-invalid @enderror">
                  @error('password')
                    <div class="alert-error" role="alert">
                      {{ $message }}
                    </div>
                  @enderror
                </fieldset>
              </div>

               <div class="col-lg-12">
                
                  <a href="">Mot de passe oublié ?</a>
               
              </div><br><br>
              
              <div class="col-lg-12">
                <fieldset>
                  <button type="submit" id="form-submit" class="orange-button">Se connecter</button>
                </fieldset>
              </div>
            </div>
          </form>
        </div>
                
        </div>
      </div>
    </div>
  </div>

  <footer>
    <div class="container">
      <div class="col-lg-12">
        <p>Copyright © 2048 Villa Agency Co., Ltd. All rights reserved. 
        
        Design: <a rel="nofollow" href="https://templatemo.com" target="_blank">TemplateMo</a></p>
      </div>
    </div>
  </footer>

  <!-- Scripts -->
  <!-- Bootstrap core JavaScript -->
  <script src="{{asset('storage/vendor/jquery/jquery.min.js')}}"></script>
  <script src="{{asset('storage/vendor/bootstrap/js/bootstrap.min.js')}}"></script>
  <script src="{{asset('storage/assets/js/isotope.min.js')}}"></script>
  <script src="{{asset('storage/assets/js/owl-carousel.js')}}"></script>
  <script src="{{asset('storage/assets/js/counter.js')}}"></script>
  <script src="{{asset('storage/assets/js/custom.js')}}"></script>

  </body>
</html>