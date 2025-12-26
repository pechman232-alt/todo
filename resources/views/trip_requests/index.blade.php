@extends('layouts.app')

@section('content')
<style>
/* =============================
   Tokens / base
============================= */
:root{
  --card-bg:#fff;
  --border:#e5e7eb;
  --border-soft:#ddd;
  --shadow: 0 4px 16px rgba(0,0,0,.06);
  --radius:12px;
  --radius-sm:8px;
}

/* =============================
   Page animation
============================= */
.page-fade{
  animation: pageFade .45s ease both;
}
@keyframes pageFade{
  from{ opacity:0; transform: translateY(10px); }
  to{ opacity:1; transform: translateY(0); }
}

/* =============================
   Row animation (no jump)
============================= */
.row-animate{
  opacity:0;
  transform: translateY(8px);
  animation: rowFade .35s ease both;
}
@keyframes rowFade{
  to{ opacity:1; transform: translateY(0); }
}

/* Optional: stagger on desktop table rows only */
@media (min-width: 768px){
  tbody tr.row-animate:nth-child(1){ animation-delay:.03s; }
  tbody tr.row-animate:nth-child(2){ animation-delay:.06s; }
  tbody tr.row-animate:nth-child(3){ animation-delay:.09s; }
  tbody tr.row-animate:nth-child(4){ animation-delay:.12s; }
  tbody tr.row-animate:nth-child(5){ animation-delay:.15s; }
}

/* =============================
   Cards (mobile)
============================= */
.trip-card{
  background: var(--card-bg);
  border: 1px solid var(--border);
  border-radius: var(--radius);
  padding: 14px;
  margin-bottom: 12px;
  box-shadow: 0 1px 6px rgba(0,0,0,.04);
}

/* =============================
   Image thumbs
============================= */
.thumb{
  width:70px;
  height:55px;
  border-radius: var(--radius-sm);
  border: 1px solid var(--border-soft);
  overflow:hidden;
  display:flex;
  align-items:center;
  justify-content:center;
  background:#fafafa;
}
.thumb img{
  width:100%;
  height:100%;
  object-fit: cover;
}
.thumb.is-clickable{
  cursor:pointer;
  transition: transform .15s ease, box-shadow .15s ease;
}
.thumb.is-clickable:hover{
  transform: translateY(-1px);
  box-shadow: var(--shadow);
}
.missing-icon{
  width:24px;
  opacity:.45;
}

/* =============================
   Preview modal image
============================= */
.preview-img{
  width:100%;
  height:auto;
  display:block;
  border-radius: 10px;
}

/* =============================
   Action buttons (Edit / Delete)
============================= */
.action-btn{
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 4px;
  transition:
    transform .15s ease,
    box-shadow .15s ease,
    background-color .15s ease,
    color .15s ease;
}
.action-btn:hover{
  transform: translateY(-1px);
  box-shadow: 0 6px 14px rgba(0,0,0,.12);
}
.action-btn:active{
  transform: scale(.96);
  box-shadow: none;
}
.action-edit{
  border-color: #0d6efd;
  color: #0d6efd;
}
.action-edit:hover{
  background: #0d6efd;
  color: #fff;
}
.action-delete{
  border-color: #dc3545;
  color: #dc3545;
}
.action-delete:hover{
  background: #dc3545;
  color: #fff;
}
</style>

{{-- NOTE:
  For icons, ensure Bootstrap Icons is loaded once in layouts.app:
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
--}}

<div class="page-fade">

  {{-- HEADER --}}
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="fw-bold mb-0">Car_requests</h3>

    <div class="d-flex gap-2">
      <a href="{{ route('trip-dashboard') }}" class="btn btn-outline-info btn-sm">
        Dashboard
      </a>
      <a href="{{ route('trip-requests.create') }}" class="btn btn-primary btn-sm">
        New Request
      </a>
    </div>
  </div>

  {{-- FILTER --}}
  <form method="GET" class="row g-2 mb-3">
    <div class="col-md-3">
      <select name="status" class="form-select form-select-sm">
        <option value="">All Status</option>
        <option value="pending"  {{ request('status')=='pending'  ? 'selected' : '' }}>Pending</option>
        <option value="approved" {{ request('status')=='approved' ? 'selected' : '' }}>Approved</option>
        <option value="rejected" {{ request('status')=='rejected' ? 'selected' : '' }}>Rejected</option>
      </select>
    </div>

    <div class="col-md-3">
      <input type="text" name="department" value="{{ request('department') }}"
             class="form-control form-control-sm" placeholder="Department">
    </div>

    <div class="col-md-2">
      <input type="date" name="date_from" value="{{ request('date_from') }}"
             class="form-control form-control-sm">
    </div>

    <div class="col-md-2">
      <input type="date" name="date_to" value="{{ request('date_to') }}"
             class="form-control form-control-sm">
    </div>

    <div class="col-md-2 d-flex gap-2">
      <button class="btn btn-sm btn-outline-primary w-100">Filter</button>
      <a href="{{ route('trip-requests.index') }}" class="btn btn-sm btn-outline-secondary w-100">
        Reset
      </a>
    </div>
  </form>

  {{-- DESKTOP TABLE --}}
  <div class="table-responsive d-none d-md-block">
    <table class="table table-bordered align-middle">
      <thead class="table-light">
        <tr>
          <th>ID</th>
          <th>department</th>
          <th>request_date</th>
          <th>request_time</th>
          <th>request_time_out</th>
          <th>Return</th>
          <th>Purpose</th>
          <th>Images</th>
          <th>Status</th>
          <th width="160">Action</th>
        </tr>
      </thead>

      <tbody>
      @forelse($tripRequests as $req)
        @php
          $inUrl  = $req->image_in_path  ? asset($req->image_in_path)  : null;
          $outUrl = $req->image_out_path ? asset($req->image_out_path) : null;
          $s = strtolower($req->status ?? 'pending');
        @endphp

        <tr class="row-animate">
          <td>{{ $req->id }}</td>
          <td>{{ $req->department }}</td>
          <td>{{ $req->request_date }}</td>
          <td>{{ $req->request_time }}</td>
          <td>{{ $req->time_out ?? '-' }}</td>
          <td>{{ $req->time_return ?? '-' }}</td>
          <td>{{ $req->purpose }}</td>

          {{-- IMAGES --}}
          <td>
            <div class="d-flex gap-2">
              {{-- IN --}}
              <div class="thumb {{ $inUrl ? 'is-clickable js-preview' : '' }}"
                   @if($inUrl) data-preview="{{ $inUrl }}" data-title="Request #{{ $req->id }} - IN" @endif>
                @if($inUrl)
                  <img src="{{ $inUrl }}" alt="IN">
                @else
                  <img src="https://cdn-icons-png.flaticon.com/512/1829/1829586.png" class="missing-icon" alt="Missing">
                @endif
              </div>

              {{-- OUT --}}
              <div class="thumb {{ $outUrl ? 'is-clickable js-preview' : '' }}"
                   @if($outUrl) data-preview="{{ $outUrl }}" data-title="Request #{{ $req->id }} - OUT" @endif>
                @if($outUrl)
                  <img src="{{ $outUrl }}" alt="OUT">
                @else
                  <img src="https://cdn-icons-png.flaticon.com/512/1829/1829586.png" class="missing-icon" alt="Missing">
                @endif
              </div>
            </div>
          </td>

          {{-- STATUS --}}
          <td>
            @if($s==='approved')
              <span class="badge bg-success">Approved</span>
            @elseif($s==='rejected')
              <span class="badge bg-danger">Rejected</span>
            @else
              <span class="badge bg-warning text-dark">Pending</span>
            @endif
          </td>

          {{-- ACTION (animated icon buttons) --}}
          <td>
            <div class="d-flex gap-2">
              {{-- EDIT --}}
              <a href="{{ route('trip-requests.edit',$req->id) }}"
                 class="btn btn-sm btn-outline-primary action-btn action-edit"
                 title="Edit">
                <i class="bi bi-pencil-square"></i>
              </a>

              {{-- DELETE --}}
              <form method="POST"
                    action="{{ route('trip-requests.destroy',$req->id) }}"
                    onsubmit="return confirm('Delete this request?')">
                @csrf
                @method('DELETE')
                <button class="btn btn-sm btn-outline-danger action-btn action-delete"
                        title="Delete">
                  <i class="bi bi-trash"></i>
                </button>
              </form>
            </div>
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="10" class="text-center text-muted">No records found</td>
        </tr>
      @endforelse
      </tbody>
    </table>
  </div>

  {{-- MOBILE VIEW --}}
  <div class="d-md-none">
    @forelse($tripRequests as $req)
      @php
        $inUrl  = $req->image_in_path  ? asset($req->image_in_path)  : null;
        $outUrl = $req->image_out_path ? asset($req->image_out_path) : null;
        $s = strtolower($req->status ?? 'pending');
      @endphp

      <div class="trip-card row-animate">
        <div class="d-flex justify-content-between align-items-center">
          <strong>#{{ $req->id }}</strong>

          @if($s==='approved')
            <span class="badge bg-success">Approved</span>
          @elseif($s==='rejected')
            <span class="badge bg-danger">Rejected</span>
          @else
            <span class="badge bg-warning text-dark">Pending</span>
          @endif
        </div>

        <div class="small text-muted mb-1">
          {{ $req->department }} | {{ $req->request_date }}
        </div>

        <div class="small">
          Req: {{ $req->request_time }} |
          Out: {{ $req->time_out ?? '-' }} |
          Return: {{ $req->time_return ?? '-' }}
        </div>

        <div class="mt-2">
          <strong>Purpose:</strong> {{ $req->purpose }}
        </div>

        {{-- IMAGES (mobile) --}}
        <div class="d-flex gap-2 mt-2">
          <div class="thumb {{ $inUrl ? 'is-clickable js-preview' : '' }}"
               @if($inUrl) data-preview="{{ $inUrl }}" data-title="Request #{{ $req->id }} - IN" @endif>
            @if($inUrl)
              <img src="{{ $inUrl }}" alt="IN">
            @else
              <img src="https://cdn-icons-png.flaticon.com/512/1829/1829586.png" class="missing-icon" alt="Missing">
            @endif
          </div>

          <div class="thumb {{ $outUrl ? 'is-clickable js-preview' : '' }}"
               @if($outUrl) data-preview="{{ $outUrl }}" data-title="Request #{{ $req->id }} - OUT" @endif>
            @if($outUrl)
              <img src="{{ $outUrl }}" alt="OUT">
            @else
              <img src="https://cdn-icons-png.flaticon.com/512/1829/1829586.png" class="missing-icon" alt="Missing">
            @endif
          </div>
        </div>

        {{-- ACTION (animated) --}}
        <div class="d-flex gap-2 mt-3">
          {{-- EDIT --}}
          <a href="{{ route('trip-requests.edit',$req->id) }}"
             class="btn btn-outline-primary w-50 action-btn action-edit">
            <i class="bi bi-pencil-square me-1"></i> Edit
          </a>

          {{-- DELETE --}}
          <form method="POST"
                action="{{ route('trip-requests.destroy',$req->id) }}"
                class="w-50"
                onsubmit="return confirm('Delete?')">
            @csrf
            @method('DELETE')
            <button class="btn btn-outline-danger w-100 action-btn action-delete">
              <i class="bi bi-trash me-1"></i> Delete
            </button>
          </form>
        </div>
      </div>
    @empty
      <div class="text-center text-muted py-4">No records found</div>
    @endforelse
  </div>

  <div class="mt-3">
    {{ $tripRequests->links() }}
  </div>

</div>

{{-- Image Preview Modal (Bootstrap 5) --}}
<div class="modal fade" id="imgPreviewModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h6 class="modal-title" id="imgPreviewTitle">Image Preview</h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <img id="imgPreviewTarget" class="preview-img" src="" alt="Preview">
      </div>
    </div>
  </div>
</div>

<script>
/**
 * Image preview handler
 * Requires Bootstrap 5 JS (bootstrap.bundle.min.js) loaded in layouts.app
 */
document.addEventListener('click', function (e) {
  const box = e.target.closest('.js-preview');
  if (!box) return;

  const src = box.getAttribute('data-preview');
  if (!src) return;

  const title = box.getAttribute('data-title') || 'Image Preview';

  const img = document.getElementById('imgPreviewTarget');
  const ttl = document.getElementById('imgPreviewTitle');

  img.src = src;
  ttl.textContent = title;

  const modalEl = document.getElementById('imgPreviewModal');
  const modal = new bootstrap.Modal(modalEl);
  modal.show();
});

/* Optional: clear image when modal closes (avoid showing old image flash) */
document.addEventListener('hidden.bs.modal', function (e) {
  if (e.target && e.target.id === 'imgPreviewModal') {
    const img = document.getElementById('imgPreviewTarget');
    if (img) img.src = '';
  }
});

/* Optional: enable Bootstrap tooltips (if you want) */
document.querySelectorAll('[title]').forEach(el => {
  try { new bootstrap.Tooltip(el) } catch (e) {}
});
</script>
@endsection
