@extends('store.layouts.app')
@section('title', 'Register')
@section('content')

<div class="wrap-breadcrumb">
    <ul>
        <li class="item-link"><a href="{{ route('Home') }}" class="link">home</a></li>
        <li class="item-link"><span>Register</span></li>
    </ul>
</div>
<div class="row">
    <div class="col-lg-6 col-sm-6 col-md-6 col-xs-12 col-md-offset-3">                            
        <div class="main-content-area">
            <div class="wrap-login-item">
                <div class="register-form form-item">
                    <form class="form-stl" action="{{ route('register') }}" method="POST">
                        @csrf
                        <fieldset class="wrap-title">
                            <h3 class="form-title">Create an account</h3>
                            <h4 class="form-subtitle">Personal infomation</h4>
                        </fieldset>
                        
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        
                        <fieldset class="wrap-input">
                            <label for="name">Name*</label>
                            <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus>
                        </fieldset>
                        
                        <fieldset class="wrap-input">
                            <label for="email">Email Address*</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" required>
                        </fieldset>
                        
                        <fieldset class="wrap-functions">
                            <label class="remember-field">
                                <input name="newsletter" id="newsletter" value="1" type="checkbox" {{ old('newsletter') ? 'checked' : '' }}>
                                <span>Sign Up for Newsletter</span>
                            </label>
                        </fieldset>
                        
                        <fieldset class="wrap-title">
                            <h3 class="form-title">Login Information</h3>
                        </fieldset>
                        
                        <fieldset class="wrap-input item-width-in-half left-item">
                            <label for="password">Password *</label>
                            <input type="password" id="password" name="password" required autocomplete="new-password">
                        </fieldset>
                        
                        <fieldset class="wrap-input item-width-in-half">
                            <label for="password_confirmation">Confirm Password *</label>
                            <input type="password" id="password_confirmation" name="password_confirmation" required>
                        </fieldset>
                        
                        <input type="submit" class="btn btn-sign" value="Register" name="register">
                    </form>
                </div>                                  
            </div>
        </div><!--end main products area-->      
    </div>
</div><!--end row-->

@endsection