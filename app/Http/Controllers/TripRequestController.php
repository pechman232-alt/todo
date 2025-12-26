<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TripRequest;
use App\Exports\TripRequestExport;
use Maatwebsite\Excel\Facades\Excel;
use PDF;
use App\Services\TelegramService;

class TripRequestController extends Controller
{
    /* ===============================
       INDEX
    =============================== */
    public function index(Request $request)
    {
        // Use paginate OR get (if using DataTable)
        $tripRequests = TripRequest::orderBy('id', 'desc')->paginate(10);

        return view('trip_requests.index', compact('tripRequests'));
    }

    /* ===============================
       CREATE
    =============================== */
    public function create()
    {
        return view('trip_requests.create');
    }

    /* ===============================
       STORE (CREATE + TELEGRAM)
    =============================== */
    public function store(Request $request)
    {
        $request->validate([
            'department'     => 'required',
            'request_date'   => 'required|date',
            'request_time'   => 'required',
            'time_out'       => 'nullable',
            'time_return'    => 'nullable',
            'purpose'        => 'required',
            'image_in'       => 'nullable|image',
            'image_out'      => 'nullable|image',
        ]);

        $trip = new TripRequest();
        $trip->department   = $request->department;
        $trip->request_date = $request->request_date;
        $trip->request_time = $request->request_time;
        $trip->time_out     = $request->time_out;
        $trip->time_return  = $request->time_return;
        $trip->purpose      = $request->purpose;
        $trip->remark       = $request->remark;
        $trip->status       = 'pending';

        // Image IN
        if ($request->hasFile('image_in')) {
            $name = time().'_in.'.$request->image_in->extension();
            $request->image_in->move(public_path('trip_images'), $name);
            $trip->image_in_path = 'trip_images/'.$name;
        }

        // Image OUT
        if ($request->hasFile('image_out')) {
            $name = time().'_out.'.$request->image_out->extension();
            $request->image_out->move(public_path('trip_images'), $name);
            $trip->image_out_path = 'trip_images/'.$name;
        }

        $trip->save();

        /* ===============================
           TELEGRAM NOTIFICATION
        =============================== */
        TelegramService::send(
            "🚗 <b>New Car Request</b>\n\n"
            ."🆔 ID: {$trip->id}\n"
            ."🏢 Department: {$trip->department}\n"
            ."📅 Date: {$trip->request_date}\n"
            ."⏰ Time: {$trip->request_time}\n"
            ."🎯 Purpose: {$trip->purpose}\n"
            ."📌 Status: Pending"
        );

        return redirect()
            ->route('trip-requests.index')
            ->with('success', 'Car request created successfully');
    }

    /* ===============================
       EDIT
    =============================== */
    public function edit($id)
    {
        $trip = TripRequest::findOrFail($id);
        return view('trip_requests.edit', compact('trip'));
    }

    /* ===============================
       UPDATE + TELEGRAM
    =============================== */
    public function update(Request $request, $id)
    {
        $trip = TripRequest::findOrFail($id);

        $trip->department   = $request->department;
        $trip->request_date = $request->request_date;
        $trip->request_time = $request->request_time;
        $trip->time_out     = $request->time_out;
        $trip->time_return  = $request->time_return;
        $trip->purpose      = $request->purpose;
        $trip->remark       = $request->remark;
        $trip->status       = $request->status ?? $trip->status;

        if ($request->hasFile('image_in')) {
            $name = time().'_in.'.$request->image_in->extension();
            $request->image_in->move(public_path('trip_images'), $name);
            $trip->image_in_path = 'trip_images/'.$name;
        }

        if ($request->hasFile('image_out')) {
            $name = time().'_out.'.$request->image_out->extension();
            $request->image_out->move(public_path('trip_images'), $name);
            $trip->image_out_path = 'trip_images/'.$name;
        }

        $trip->save();

        /* ===============================
           TELEGRAM UPDATE MESSAGE
        =============================== */
        TelegramService::send(
            "📢 <b>Car Request Updated</b>\n\n"
            ."🆔 ID: {$trip->id}\n"
            ."🏢 Department: {$trip->department}\n"
            ."📌 Status: <b>".strtoupper($trip->status)."</b>"
        );

        return redirect()
            ->route('trip-requests.index')
            ->with('success', 'Car request updated successfully');
    }

    /* ===============================
       DELETE
    =============================== */
    public function destroy($id)
    {
        $trip = TripRequest::findOrFail($id);
        $trip->delete();

        TelegramService::send(
            "🗑️ <b>Car Request Deleted</b>\n\n"
            ."🆔 ID: {$trip->id}\n"
            ."🏢 Department: {$trip->department}"
        );

        return redirect()
            ->route('trip-requests.index')
            ->with('success', 'Car request deleted');
    }

    /* ===============================
       EXPORT PDF
    =============================== */
    public function exportPdf()
    {
        $tripRequests = TripRequest::all();
        $pdf = PDF::loadView('trip_requests.export_pdf', compact('tripRequests'));

        return $pdf->download('trip_requests.pdf');
    }

    /* ===============================
       EXPORT EXCEL
    =============================== */
    public function exportExcel()
    {
        return Excel::download(
            new TripRequestExport(),
            'trip_requests.xlsx'
        );
    }
}
