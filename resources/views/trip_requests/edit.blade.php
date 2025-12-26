@extends('layouts.app')

@section('content')

<style>
.form-glass {
    background:rgba(255,255,255,.22);
    padding:22px;border-radius:18px;
    border:1px solid rgba(255,255,255,.35);
    backdrop-filter:blur(16px);
    box-shadow:0 8px 25px rgba(0,0,0,.12);
    animation:fadeForm .4s ease-out;
}
@keyframes fadeForm { from{opacity:0;transform:translateY(10px);} to{opacity:1;transform:translateY(0);} }

.preview-img {
    width:140px;height:140px;border-radius:12px;
    display:block;object-fit:cover;border:2px solid #eee;
}
</style>

<h3 class="fw-bold mb-3">Edit Trip Request</h3>

<div class="form-glass">

<form action="{{ route('trip-requests.update',$trip->id) }}" method="POST" enctype="multipart/form-data">
@csrf
@method('PUT')

<div class="row g-3">

    <div class="col-md-6">
        <label>Department</label>
        <input type="text" name="department" value="{{ $trip->department }}" class="form-control" required>
    </div>

    <div class="col-md-3">
        <label>Date</label>
        <input type="date" name="request_date" class="form-control" value="{{ $trip->request_date }}" required>
    </div>

    <div class="col-md-3">
        <label>Time</label>
        <input type="time" name="request_time" class="form-control" value="{{ $trip->request_time }}" required>
    </div>
    <div class="row">
    <div class="col-md-4">
        <label>Request Time</label>
        <input type="time" name="request_time"
               value="{{ $trip->request_time }}"
               class="form-control" required>
    </div>

    <div class="col-md-4">
        <label>Time Out</label>
        <input type="time" name="time_out"
               value="{{ $trip->time_out }}"
               class="form-control">
    </div>

    <div class="col-md-4">
        <label>Time Return</label>
        <input type="time" name="time_return"
               value="{{ $trip->time_return }}"
               class="form-control">
    </div>
</div>


    <div class="col-md-12">
        <label>Purpose</label>
        <input type="text" name="purpose" value="{{ $trip->purpose }}" class="form-control" required>
    </div>

    <div class="col-md-12">
        <label>Remark</label>
        <textarea name="remark" class="form-control">{{ $trip->remark }}</textarea>
    </div>

    <div class="col-md-4">
        <label>Status</label>
        <select name="status" class="form-select">
            <option value="pending"  {{ $trip->status=='pending'?'selected':'' }}>Pending</option>
            <option value="approved" {{ $trip->status=='approved'?'selected':'' }}>Approved</option>
            <option value="rejected" {{ $trip->status=='rejected'?'selected':'' }}>Rejected</option>
        </select>
    </div>

    <!-- IMAGE IN -->
    <div class="col-md-4">
        <label>Image In</label>
        <input type="file" name="image_in" class="form-control"
               onchange="previewImage(this,'pIn')">

        @if($trip->image_in_path)
            <img id="pIn" src="{{ asset($trip->image_in_path) }}" class="preview-img mt-2">
        @else
            <img id="pIn" class="preview-img mt-2" style="display:none">
        @endif
    </div>

    <!-- IMAGE OUT -->
    <div class="col-md-4">
        <label>Image Out</label>
        <input type="file" name="image_out" class="form-control"
               onchange="previewImage(this,'pOut')">

        @if($trip->image_out_path)
            <img id="pOut" src="{{ asset($trip->image_out_path) }}" class="preview-img mt-2">
        @else
            <img id="pOut" class="preview-img mt-2" style="display:none">
        @endif
    </div>

    <div class="col-md-12">
        <button class="btn btn-primary px-4">Update</button>
        <a href="{{ route('trip-requests.index') }}" class="btn btn-secondary">Cancel</a>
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
