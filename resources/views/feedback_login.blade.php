

<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>LOGIN</title>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">

    <!-- Styles -->
    <link href="{{ URL::asset('/css/app.css') }}" rel="stylesheet">

    <script src="{{ URL::asset('/js/appKey.js') }}"></script>
    <script src="{{ URL::asset('/js/jQuery-2.2.0.min.js') }}"></script>
    <!-- Scripts -->
    <script src="{{ URL::asset('/js/app.js') }}" defer></script>
    <script src="{{ URL::asset('/js/aes.js') }}"></script>
    <script src="{{ URL::asset('/js/base64.js') }}"></script>


    <script type="text/javascript">

      $(document).ready(function() {

        $("#studentLogin").click(function() {
          // alert("h");
          ajaxAction();
        })

      });


        function ajaxAction(action) {


               $.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
               });

               var formData = new FormData();

               formData.append("email", $('#email').val());
               formData.append("password", $('#password').val());

               $.ajax({
                  url: "{{ url('/check_login/post/feedback_login') }}",
                  method: 'post',
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {

                      if(response == 2) { 

                        alert("Invalid Email Or Password.");

                      } else if(response == "3"){
                        alert("You Already Given Feedback.");
                        location.reload();

                      } else {
                        
                           
                        var json = JSON.parse(response);
                        localStorage.clear();
                        var lclName = json.sd_name;
                        var name = JSON.parse(localStorage.getItem("lclName")) || [];
                        name.push(lclName);
                        localStorage.setItem("lclName", JSON.stringify(name));

                        var lclEmail = json.sd_email;
                        var email = JSON.parse(localStorage.getItem("lclEmail")) || [];
                        email.push(lclEmail);
                        localStorage.setItem("lclEmail", JSON.stringify(email));

                        var lclMobile = json.sd_mobile_no;
                        var mobile = JSON.parse(localStorage.getItem("lclMobile")) || [];
                        mobile.push(lclMobile);
                        localStorage.setItem("lclMobile", JSON.stringify(mobile));

                        var lclCollege = json.sd_college_name;
                        var college = JSON.parse(localStorage.getItem("lclCollege")) || [];
                        college.push(lclCollege);
                        localStorage.setItem("lclCollege", JSON.stringify(college));

                        window.location.href = "feedback_form?regtype="+$("#txtRegType").val()+"&reg="+$("#txtReg").val();

                      }

                         
                    
                     } 
                 
                  
              });

            }


    </script>
</head>
<body>
    <div id="app">
        <nav class="navbar navbar-expand-md navbar-light bg-white">
            <div class="container">

                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">

                    <ul class="navbar-nav mr-auto">

                    </ul>

                    <ul class="navbar-nav ml-auto">
                        <!-- Authentication Links -->
                        @guest
                            <li class="nav-item">
                                <!-- <a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a> -->
                            </li>
                            @if (Route::has('register'))
                                <li class="nav-item">
                                    <!-- <a class="nav-link" href="{{ route('register') }}">{{ __('Register') }}</a> -->
                                </li>
                            @endif
                        @else
                            <li class="nav-item dropdown">
                                

                                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                       onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                        {{ __('Logout') }}
                                    </a>

                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>

    </div>



<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <!-- <div class="card-header">{{ __('Login') }}</div> -->
                <input type="hidden" id="txtRegType" value="{{ request()->get('regtype') }}">
                <input type="hidden" id="txtReg" value="{{ request()->get('reg') }}">

                <div class="card-body">
                    <form method="POST" action="{{ route('feedback_login_submit') }}">
                        @csrf

                        <div class="form-group row">
                            <label for="email" class="col-md-4 col-form-label text-md-right">{{ __('E-Mail Address') }}</label>

                            <div class="col-md-6">
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>

                                
                                    <span class="invalid-feedback" role="alert">
                                        <strong></strong>
                                    </span>
                                
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="password" class="col-md-4 col-form-label text-md-right">Password</label>

                            <div class="col-md-6">
                                <input id="password" type="password" class="form-control">

                                
                                    <span class="invalid-feedback" role="alert">
                                        <strong></strong>
                                    </span>
                               
                            </div>
                        </div>

                        <div class="form-group row mb-0">
                            <div class="col-md-8 offset-md-4">
                                <button type="button" id="studentLogin" class="btn btn-primary">
                                    {{ __('Login') }}
                                </button>

                               
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>


