<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Ticket;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Comment;
use Barryvdh\DomPDF\Facade\Pdf;

class EventController extends Controller
{
    private $events = [

        [
            'id' => 1,
            'title' => 'Festival Musik Huy',
            'category' => 'music',
            'price' => '200.000',
            'image' => 'music1.jpg'
        ],

        [
            'id' => 2,
            'title' => 'Festival Musik Bold',
            'category' => 'music',
            'price' => '200.000',
            'image' => 'music2.jpg'
        ],

        [
            'id' => 3,
            'title' => 'Electro Music',
            'category' => 'music',
            'price' => '200.000',
            'image' => 'music3.jpg'
        ],

        [
            'id' => 4,
            'title' => 'Bian Lian Show',
            'category' => 'atraksi',
            'price' => '250.000',
            'image' => 'atraksi1.jpg'
        ],

        [
            'id' => 5,
            'title' => 'Barongsai',
            'category' => 'atraksi',
            'price' => '200.000',
            'image' => 'atraksi2.jpg'
        ],

        [
            'id' => 6,
            'title' => 'Seminar Multimedia',
            'category' => 'seminar',
            'price' => '200.000',
            'image' => 'seminar1.jpg'
        ],

        [
            'id' => 7,
            'title' => 'Bedah Kampus',
            'category' => 'seminar',
            'price' => '200.000',
            'image' => 'seminar2.jpg'
        ],

        [
            'id' => 8,
            'title' => 'Dunia Design Grafis',
            'category' => 'seminar',
            'price' => '200.000',
            'image' => 'seminar3.jpg'
        ],
    ];

        public function index()
{
    $events = Event::paginate(6);

    return view('dashboard', [
        'events' => $events,
        'title' => 'Semua Event',
        'banner' => 'banner.jpg'
    ]);
}

        public function category($kategori)
    {
        $events = Event::where('category',$kategori)->get();

        return view('dashboard', [
            'events' => $events,
            'title' => strtoupper($kategori),
            'banner' => $kategori.'.jpg'
        ]);
    }

            public function detail($id)
    {
        $event = Event::find($id);

        return view('event.detail', compact('event'));
    }

        public function search(Request $request)
    {
        $events = Event::where('title','LIKE','%'.$request->search.'%')->get();

        return view('dashboard', [
            'events' => $events,
            'title' => 'Hasil Search',
            'banner' => 'banner.jpg'
        ]);
    }

   public function admin()
{
    $events = Event::all();

    $ticketCount = Ticket::count();

    $userCount = User::count();

    return view('admin.index', compact(
        'events',
        'ticketCount',
        'userCount'
    ));
}

public function create()
{
    return view('admin.create');
}

public function store(Request $request)
{
    $imageName = time().'.'.$request->image->extension();

    $request->image->move(public_path('images'), $imageName);

    Event::create([
        'title' => $request->title,
        'category' => $request->category,
        'price' => $request->price,
        'image' => $imageName,
        'description' => $request->description,
    ]);

    return redirect('/admin');
}

public function edit($id)
{
    $event = Event::find($id);

    return view('admin.edit', compact('event'));
}

public function update(Request $request, $id)
{
    $event = Event::find($id);

    if($request->image){

        $imageName = time().'.'.$request->image->extension();

        $request->image->move(public_path('images'), $imageName);

        $event->image = $imageName;
    }

    $event->title = $request->title;
    $event->category = $request->category;
    $event->price = $request->price;
    $event->description = $request->description;

    $event->save();

    return redirect('/admin');
}

public function delete($id)
{
    Event::find($id)->delete();

    return redirect('/admin');
}

    public function checkout($id)
    {
        $event = collect($this->events)->firstWhere('id', $id);

        return view('event.checkout', compact('event'));
    }

        public function payment($id)
    {
        $event = collect($this->events)->firstWhere('id', $id);

        $va = rand(1000000000,9999999999);

        return view('payment.index', compact('event','va'));
    }

    public function success($id)
{
    $event = Event::find($id);

    $transaction = rand(1000000000,9999999999);

    Ticket::create([

        'user_id' => Auth::id(),

        'event_id' => $event->id,

        'ticket_number' => rand(100000,999999),

        'status' => 'Paid'

    ]);

    return view('payment.success', compact('event','transaction'));
}
    public function ticket($id)
    {
        $event = collect($this->events)->firstWhere('id', $id);

        $ticket = rand(100000,999999);

        return view('ticket.index', compact('event','ticket'));
    }

    public function myTicket()
{
    $tickets = Ticket::where('user_id', Auth::id())->get();

    return view('ticket.myticket', compact('tickets'));
}

public function profile()
{
    $user = Auth::user();

    return view('profile.index', compact('user'));
}

public function updateProfile(Request $request)
{
    $user = Auth::user();

    if($request->photo){

        $imageName = time().'.'.$request->photo->extension();

        $request->photo->move(public_path('images'), $imageName);

        $user->photo = $imageName;
    }

    $user->name = $request->name;
    $user->email = $request->email;

    $user->save();

    return redirect('/profile');
}

public function favorite($id)
{
    return back()->with('success','Event ditambahkan ke favorite ❤️');
}

public function comment(Request $request, $id)
{
    Comment::create([

        'user_id' => Auth::id(),

        'event_id' => $id,

        'comment' => $request->comment

    ]);

    return back();
}

public function ticketPdf($id)
{
    $event = Event::find($id);

    $pdf = Pdf::loadView('ticket.pdf', compact('event'));

    return $pdf->download('ticket.pdf');
}

public function validateTicket($id)
{
    $ticket = Ticket::find($id);

    $ticket->used = 'used';

    $ticket->save();

    return back()->with('success','Tiket berhasil digunakan');
}

}

