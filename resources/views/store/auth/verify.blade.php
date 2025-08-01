@extends('store.layouts.app')

@section('title', 'تأكيد رقم الهاتف')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            @if (session('status'))
                <div class="alert alert-success">
                    {{ session('status') }}
                </div>
            @endif

            <div class="card">
                <div class="card-header text-center">تأكيد رقم الهاتف</div>

                <div class="card-body">
                    <form method="POST" action="{{ route('phone.verify') }}">
                        @csrf

                        <div class="form-group mb-3">
                            <label for="otp">أدخل كود التحقق المرسل إلى رقم هاتفك:</label>
                            <input id="otp" type="text" class="form-control
                            @error('otp') is-invalid @enderror" name="otp" required autofocus maxlength="6">

                            @error('otp')
                                <span class="text-danger d-block mt-2">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">
                                تحقق
                            </button>
                        </div>
                    </form>

                    <form method="POST" action="{{ route('phone.resend') }}" class="mt-3">
                        @csrf
                        <button type="submit" class="btn btn-link">إعادة إرسال كود التحقق</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
