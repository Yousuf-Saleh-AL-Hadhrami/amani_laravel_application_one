@extends('layouts.main') {{-- اسم القالب الرئيسي الخاص بك --}}

@section('title', 'Edit User: ' . $user->name)

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-warning text-dark text-center">
                    <h4 class="mb-0">Edit User Details</h4>
                </div>
                <div class="card-body p-4">
                    
                    <!-- نموذج تعديل البيانات -->
                    <!-- استبدل 'users.update' باسم الـ Route المسؤول عن التحديث لديك -->
                    <form action="{{ route('users.update', $user->id) }}" method="POST">
                        @csrf {{-- توجيه الحماية الإجباري --}}
                        @method('PUT') {{-- مهم جداً: لارافل يحتاج توجيه PUT أو PATCH لعمليات التعديل --}}

                        <!-- حقل الاسم (name) -->
                        <div class="mb-3">
                            <label for="name" class="form-label fw-bold">Full Name</label>
                            <input type="text" name="name" id="name" class="form-control" value="{{ $user->name }}" required>
                        </div>

                        <!-- حقل البريد الإلكتروني (email) -->
                        <div class="mb-3">
                            <label for="email" class="form-label fw-bold">Email Address</label>
                            <input type="email" name="email" id="email" class="form-control" value="{{ $user->email }}" required>
                        </div>

                        <!-- حقل كلمة المرور (اختياري عند التعديل) -->
                        <div class="mb-3">
                            <label for="password" class="form-label fw-bold">Password</label>
                            <input type="password" name="password" id="password" class="form-control" placeholder="Leave blank to keep current password">
                            <div class="form-text text-muted">أترك الحقل فارغاً إذا كنت لا تريد تغيير كلمة المرور الحالية.</div>
                        </div>

                        <!-- أزرار التحكم -->
                        <div class="d-flex justify-content-between mt-4">
                            <a href="{{ route('users.index') }}" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn btn-warning text-dark fw-bold">Update User</button>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
