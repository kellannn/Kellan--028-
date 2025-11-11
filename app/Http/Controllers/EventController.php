<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    /** Daftar kegiatan (dipisah 3 section) */
    public function EventList()
    {
        $ongoing  = Event::ongoing()->orderBy('Waktu_Event', 'asc')->get();
        $upcoming = Event::upcoming()->orderBy('Waktu_Event', 'asc')->get();
        $past     = Event::past()->orderBy('Waktu_Event', 'desc')->get();

        return view('events', compact('ongoing','upcoming','past'));
    }

    /** (opsional) pop-up password scan */
    public function LoadScanPopUp() { return view('scan.password'); }

    public function scan(string $id)
    {
        $event = Event::where('ID_Event', $id)->firstOrFail();  // object
        $nextUrl = route('events.wait', $event->ID_Event);

        return view('scan', compact('event','nextUrl'));
    }

    public function waiting($id)
    {
        $event = Event::findOrFail($id);
        $nextUrl = url('/events/ok/'.$event->ID_Event);
        return view('waiting', ['event'=>['name'=>$event->Nama_Event], 'nextUrl'=>$nextUrl]);
    }

    public function approved($id, Request $request)
    {
        $event = Event::findOrFail($id);
        $nextUrl = route('events.index');
        return view('approved', ['event'=>['name'=>$event->Nama_Event], 'nextUrl'=>$nextUrl]);
    }
}
