<?php

namespace App\Http\Controllers;
use App\Models\Booking;
use Illuminate\Http\Request;
use App\Models\Room;
use App\Models\Contact;
use PDF; 
use App\Models\Amenities;
class HomeController extends Controller
{
//     public function roomdetails($id){
//         $data=Room::find($id);
//         return view('home.room-details',compact('data'));
    
// }


// public function roomdetails($id){
//     // Room with selected amenities from pivot table
//     $data = Room::with('amenities')->findOrFail($id);

//     // Selected amenities
//     $selectedAmenities = $data->amenities;

//     // No need to calculate total here, we will use pivot's total_price
//     return view('home.room-details', compact('data', 'selectedAmenities'));
// }



// public function roomBooking(Request $request, $idd)
// {
//     $request->validate([
//         'name' => 'required',
//         'email' => 'required|email',
//     ]);

//     $room = Room::with('amenities')->findOrFail($idd);

//     $startdate = $request->startdate;
//     $enddate = $request->enddate;

//     // Check if room is already booked
//     $isBooked = Booking::where('room_id', $idd)
//                 ->where('startdate', '<=', $enddate)
//                 ->where('enddate', '>=', $startdate)
//                 ->exists();

//     if ($isBooked) {
//         return redirect()->back()->with('message', 'Room is already booked. Please try different dates.');
//     }

//     // Create booking
//     $booking = new Booking();
//     $booking->room_id = $idd;
//     $booking->name = $request->name;
//     $booking->email = $request->email;
//     $booking->phone = $request->phone;
//     $booking->startdate = $startdate;
//     $booking->enddate = $enddate;
//     // $booking->status = 'Pending';
//     $booking->save();

//     // Get selected amenities for this room from pivot table
//     $roomAmenities = $room->amenities; // Room model should have amenities() relation
//     $amenitiesTotal = $roomAmenities->sum('pivot.amenity_price'); // Sum from pivot
//     $finalTotal = $room->price + $amenitiesTotal;

//     // Update booking totals
//     $booking->amenities_total = $amenitiesTotal;
//     $booking->final_total = $finalTotal;
//     $booking->save();

//     return redirect()->back()->with('message', 'Room booked successfully!');
// }


public function roomBooking(Request $request, $idd)
{
    // Validation
    $request->validate([
        'name' => 'required',
        'email' => 'required|email',
    ]);

    $room = Room::with('amenities')->findOrFail($idd);

    $startdate = $request->startdate;
    $enddate = $request->enddate;

    // Check if room is already booked
    $isBooked = Booking::where('room_id', $idd)
                ->where('startdate', '<=', $enddate)
                ->where('enddate', '>=', $startdate)
                ->exists();

    if ($isBooked) {
        return redirect()->back()->with('message', 'Room is already booked. Please try different dates.');
    }

    // Create booking
    $booking = new Booking();
    $booking->room_id = $idd;
    $booking->name = $request->name;
    $booking->email = $request->email;
    $booking->phone = $request->phone;
    $booking->startdate = $startdate;
    $booking->enddate = $enddate;
    $booking->status = 'waiting';
    $booking->save();

    // Get selected amenities for this room from pivot table (if any)
    $roomAmenities = $room->amenities; 
    $amenitiesTotal = $roomAmenities->sum('pivot.amenity_price'); // zero if none
    $finalTotal = $room->price + $amenitiesTotal;

    // Update booking totals
    $booking->amenities_total = $amenitiesTotal;
    $booking->final_total = $finalTotal;
    $booking->save();

    // Attach amenities to pivot table (if selected)
    $selectedAmenities = $request->input('amenities', []); // array of selected amenity IDs
    if(count($selectedAmenities) > 0){
        $booking->amenities()->sync($selectedAmenities);
    }

    return redirect()->back()->with('message', 'Room booked successfully!');
}

// public function roomBooking (Request $request,$idd){


//  $request->validate([
//     'name'=>'required',
//     'email'=>'required',
//  ]);
//     $data=new Booking;
// $data->room_id=$idd;
// $data->name=$request->name;
// $data->email=$request->email;
// $data->phone=$request->phone;

// $startdate=$request->startdate;
// $enddate=$request->enddate;
// $isbooked=Booking::where('room_id',$idd)->where('startdate','<=',$enddate)->where('enddate','>=',$startdate)->exists();
// if($isbooked){
// return redirect()->back()->with('message','Room is already booked.please try different date');    
// }
// else{
// $data->startdate=$request->startdate;
// $data->enddate=$request->enddate;
// $data->save();
// return redirect()->back()->with('message','Room Booked Successfully');
// }

// }
public function contact(Request $request){
$data=new Contact;
$data->name=$request->name;
$data->email=$request->email;
$data->phone=$request->phone;
$data->message=$request->message;
$data->save();
return redirect()->back()->with('message','Message sent successfully');
}
public function readyroom() {
    // Fetch only rooms where room_category = 'ready'
    $roomdata = Room::where('room_category', 'ready')->get();

    return view('home.room', compact('roomdata'));
}
public function dream() {
    // 6 rooms per page
    $availableRooms = Room::where('room_category', 'dream')->paginate(6);
    $amenities = Amenities::all();

    return view('home.dream', compact('availableRooms', 'amenities'));
}


// public function dream(){
//     // $roomdata = Room::where('room_category',"dream")->paginate(6);

//     // // $roomdata=Room::where('room_category',"dream")->get();
//     // $amenities=Amenities::all();
//     // return view('home.dream',compact('roomdata','amenities'));
//      $availableRooms = Room::all(); // ya filter ke saath, jaise available dates
//     $amenities = Amenities::all(); // saari amenities fetch

//     // Blade ko pass karo
//     return view('home.dream', compact('availableRooms', 'amenities'));
// }
// 

// public function dreambook()
// {
//     // Sab available rooms fetch karo
//     $availableRooms = Room::all(); // ya filter ke saath, jaise available dates
//     $amenities = Amenities::all(); // saari amenities fetch

//     // Blade ko pass karo
//     return view('home.dream', compact('availableRooms', 'amenities'));
// }



public function available_room(Request $request)
{
    $arrival = $request->arrival;
    $departure = $request->departure;

    // Validate inputs
    if (empty($arrival) || empty($departure)) {
        return back()->with('error', 'Please select both arrival and departure dates.');
    }

    // Query
    $availableRooms = Room::whereDoesntHave('bookings', function($q) use($arrival, $departure) {
        $q->whereIn('status', ['waiting','approved'])
          ->where(function($q2) use($arrival, $departure){
              $q2->whereBetween('startdate', [$arrival, $departure])
                 ->orWhereBetween('enddate', [$arrival, $departure])
                 ->orWhere(function($q3) use($arrival, $departure){
                     $q3->where('startdate', '<=', $arrival)
                        ->where('enddate', '>=', $departure);
                 });
          });
    })->get(); // no pagination

    $amenities = Amenities::all();

    return view('home.available_room', compact('availableRooms', 'arrival', 'departure', 'amenities'));
}




public function saveAmenities(Request $request, $roomId)
{
    $room = Room::findOrFail($roomId);

    $data = [];
    if($request->has('amenities')) {
        foreach($request->amenities as $amenityId) {
            $amenity = Amenities::find($amenityId);
            if($amenity){
                $data[$amenityId] = ['amenity_price' => $amenity->price, 'total_price' => $amenity->price];
            }
        }
    }

    $room->amenities()->sync($data);

    // Redirect to Room Details page after saving
    return redirect()->route('room-details', $roomId)
                     ->with('success', 'Amenities saved successfully!');
}

public function roomdetails($id){
    $room = Room::with('amenities')->findOrFail($id);
    return view('home.room-details', [
        'data' => $room,
        'selectedAmenities' => $room->amenities
    ]);
}


public function userProfile()
{
    $user = auth()->user();

    // Fetch bookings for this user with rooms and amenities
    $bookings = Booking::with('room.amenities')
        ->where('email', $user->email) // match by email instead of user_id
        ->get();

    return view('profile.show', compact('user', 'bookings'));
}
public function generateInvoice($id)
{
    $booking = Booking::with(['room', 'room.amenities'])->findOrFail($id);

    $pdf = PDF::loadView('invoice.show', compact('booking'));

    return $pdf->download('invoice_booking_'.$booking->id.'.pdf');
}


}

