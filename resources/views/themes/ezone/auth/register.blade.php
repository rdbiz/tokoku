@extends('themes.ezone.layout')
@section('content')
<div class="breadcrumb-area pt-205 breadcrumb-padding pb-210" style="background-image: url({{ asset('theme/ezone/assets/img/bg/breadcrumb.jpg') }})">
		<div class="container">
			<div class="breadcrumb-content text-center">
				<h2>cart page</h2>
				<ul>
					<li><a href="{{ url('/') }}">home</a></li>
					<li> cart page</li>
				</ul>
			</div>
		</div>
</div>
 <div class="register-area ptb-100">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12 col-12 col-lg-12 col-xl-6 ml-auto mr-auto">
                        <div class="login">
                            <div class="login-form-container">
                                <div class="login-form">
                                    <form action="index.html" method="post">
                                          
                                            <div align="center">
                                                Register
                                            </div>
                                        <li> Email Address  </li>
                                        <input type="email" name="user-email">
                                        <li> Full name </li>
                                        <input type="name" name="user-fullName">
                                        <li> Username </li>
                                        <input type="text" name="user-userName">
                                        <li> Password </li>
                                        <input type="password" name="user-password" >
                                        <li> City </li>
                                        <input type="city" name="user-city">
                                        <li> Address </li>
                                        <input type="address" name="user-address" >
                                        
                                        <div class="button-box">
                                            <button type="submit" class="default-btn floatright">Register</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
@endsection