@extends('layouts.admin')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow p-4">
            <h3 class="text-center mb-4">إضافة صنف جديد</h3>
            <form action="{{ route('admin.categories.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">اسم الصنف</label>
                    <input type="text" name="name" class="form-control" placeholder="اسم الصنف ">
                </div>
                <div class="text-center">
                    <button class="btn btn-success px-4">حفظ</button>
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">رجوع</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection