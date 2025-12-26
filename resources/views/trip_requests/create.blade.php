@extends('layouts.app')

@section('content')

<style>
/* =============================
   Glass Form UI
============================= */
.form-glass{
    background:rgba(255,255,255,.25);
    padding:24px;
    border-radius:18px;
    border:1px solid rgba(255,255,255,.35);
    backdrop-filter:blur(16px);
    box-shadow:0 10px 30px rgba(0,0,0,.12);
    animation:fadeForm .45s ease-out;
}
@keyframes fadeForm{
    from{opacity:0;transform:translateY(12px)}
    to{opacity:1;transform:translateY(0)}
}

/* =============================
   Labels & Inputs
============================= */
label{
    font-size:.85rem;
    font-weight:600;
    margin-bottom:4px;
}
.form-control,
.form-select{
    border-radius:10px;
    padding:9px 12px;
}
.form-control:focus,
.form-select:focus{
    box-shadow:0 0 0 .2rem rgba(13,110,253,.15);
}

/* =============================
   Image Preview
============================= */
.preview-box{
    display:flex;
    gap:10px;
    align-items:center;
}
.preview-img{
    width:120px;
    height:120px;
    border-radius:14px;
    object-fit:cover;
    border:2px dashed #ddd;
    display:none;
}

/* =============================
   Buttons
============================= */
.form-actions{
    display:flex;
    gap:10px;
    flex-wrap:wrap;
}
</style>

<h3 class="fw-bold mb-3">🚗 New Car Request</h3>

<div class="form-glass">

<form action="{{ route('trip-requests.store') }}" method="POST" enctype="multipart/form-data">
@csrf

<div class="row g-3">

    {{-- Department --}}
    <div class="col-md-6">
        <label>Department</label>
        <input type="text" name="department" class="form-control" required>
    </div>

    {{-- Date --}}
    <div class="col-md-3 col-6">
        <label>Date</label>
        <input type="date" name="request_date" class="form-control" required>
    </div>

    {{-- Request Time --}}
    <div class="col-md-3 col-6">
        <label>Request Time</label>
        <input type="time" name="request_time" class="form-control" required>
    </div>

    {{-- Time Out --}}
    <div class="col-md-6 col-6">
        <label>Time Out</label>
        <input type="time" name="time_out" class="form-control">
    </div>

    {{-- Time Return --}}
    <div class="col-md-6 col-6">
        <label>Time Return</label>
        <input type="time" name="time_return" class="form-control">
    </div>

    {{-- Purpose --}}
    <div class="col-12">
        <label>Purpose</label>
        <input type="text" name="purpose" class="form-control" required>
    </div>

    {{-- Remark --}}
    <div class="col-12">
        <label>Remark</label>
        <textarea name="remark" class="form-control" rows="3"></textarea>
    </div>

    {{-- Status --}}
    <div class="col-md-4">
        <label>Status</label>
        <select name="status" class="form-select">
            <option value="pending">Pending</option>
            <option value="approved">Approved</option>
            <option value="rejected">Rejected</option>
        </select>
    </div>

    {{-- Image In --}}
    <div class="col-md-4">
        <label>Image In</label>
        <div class="preview-box">
            <input type="file" name="image_in" class="form-control"
                   onchange="previewImage(this,'pIn')">
            <img id="pIn" class="preview-img">
        </div>
    </div>

    {{-- Image Out --}}
    <div class="col-md-4">
        <label>Image Out</label>
        <div class="preview-box">
            <input type="file" name="image_out" class="form-control"
                   onchange="previewImage(this,'pOut')">
            <img id="pOut" class="preview-img">
        </div>
    </div>

    {{-- Actions --}}
    <div class="col-12 form-actions mt-2">
        <button class="btn btn-primary px-4">💾 Save</button>
        <a href="{{ route('trip-requests.index') }}" class="btn btn-outline-secondary">
            Cancel
        </a>
    </div>

</div>

</form>
</div>

<script>
function previewImage(input,id){
    if(input.files && input.files[0]){
        const img=document.getElementById(id);
        img.src=URL.createObjectURL(input.files[0]);
        img.style.display='block';
    }
}
</script>

@endsection
