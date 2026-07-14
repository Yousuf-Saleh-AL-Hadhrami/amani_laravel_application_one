@extends('layouts.main')


@section('title', 'Create New User')

@section('main-heading', 'Create New User')

    @section('content')

        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white text-center">
                        <h4 class="mb-0">Register New User</h4>
                    </div>
                    <div class="card-body p-4">

                        <!-- نموذج إدخال البيانات -->
                        <form action="{{ route('users.store') }}" method="POST">
                            @csrf {{-- توجيه الحماية الإجباري في لارافل --}}

                            <!-- حقل الاسم (name) -->
                            <div class="mb-3">
                                <label for="name" class="form-label fw-bold">Full Name</label>
                                <input type="text" name="name" id="name" value="{{ old('name') }}" class="form-control" placeholder="Enter full name"
                                    >
                                @error('name')      
                                 <p class="text-danger">{{ $message }}</p>
                                @enderror
                        </div>

                            <!-- حقل البريد الإلكتروني (email) -->
                            <div class="mb-3">
                                <label for="email" class="form-label fw-bold">Email Address</label>
                                <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" placeholder="name@example.com"
                                    >
                                     @error('email')      
                                 <p class="text-danger">{{ $message }}</p>
                                @enderror
                                <div class="form-text">We'll never share your email with anyone else.</div>
                            </div>

                            <!-- حقل كلمة المرور (password) -->
                            <div class="mb-3">
                                <label for="password" class="form-label fw-bold">Password</label>
                                <input type="password" name="password" value="{{ old('password') }}" id="password" class="form-control"
                                    placeholder="Minimum 8 characters" >

                                     @error('password')      
                                 <p class="text-danger">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- زر الإرسال -->
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg">Create Account</button>
                            </div>

                        </form>

                    </div>

                </div>
            </div>
        </div>
    @endsection
