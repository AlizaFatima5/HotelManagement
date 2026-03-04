<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Room;
use App\Models\Booking;
use App\Models\Gallery;
use App\Models\Amenities;
use Illuminate\Support\Facades\DB;
use App\Models\Expense;
use App\Models\Contact;
use Notification;
use pdf;
use App\Notifications\firstnotification;
class AdminController extends Controller
{
    function index(){

if(Auth::id()){
    
    $usertype=Auth()->user()->usertype;
    if($usertype=="user"){
        $g=Gallery::all();
        $roomdata=Room::all();
        return view('home.index',compact('roomdata','g'));
    }
    elseif($usertype == "admin") {
    $totalRooms = Room::count();
    $totalBookings = Booking::count();
    $bookings = Booking::where('status','approved')->get();
    $totalAmenities = Amenities::count();
    $totalRevenue = Booking::where('status','approved')->sum('final_total');

    $expense = Expense::latest()->first();
    $totalExpense = $expense ? (
        $expense->gas + $expense->water + $expense->wifi + $expense->electricity +
        $expense->maintenance + $expense->furniture_repair + $expense->laundry_expense +
        $expense->service_charges + $expense->housekeeping_items + $expense->salaries +
        $expense->staff_bonus + $expense->security_expense + $expense->marketing_expense +
        $expense->taxes + $expense->other
    ) : 0;

    $profit = $totalRevenue - $totalExpense;

    return view('admin.body', compact(
        'totalRooms', 'totalBookings', 'bookings',
        'totalAmenities', 'totalRevenue', 'totalExpense', 'profit', 'expense'
    ));
}

    else{
        return redirect()->back();
    }
}

    }


    public function home(){
        $roomdata=Room::all();
        $g=Gallery::all();

        return view('home.index',compact('roomdata','g'));
    }

    public function createroom(){
        return view('admin.create_room');
    }
    public function addroom(Request $request){
        $data=new Room();
        $data->room_title=$request->title;
        $data->desc=$request->desc;
        $data->price=$request->price;
        $data->wifi=$request->wifi;
        $data->room_category=$request->ctg;
        $data->room_type=$request->type;
        $image=$request->img;
        if($image){
            $imagename=time().'.'.$image->getClientOriginalExtension();
            $request->img->move('room',$imagename);
            $data->image=$imagename;
        }
        $data->save();
        return redirect()->back();
    }
public function viewRoom(){
    $data=Room::all();
    return view('admin.view-room',compact('data'));
}

public function delete($id){
$data=Room::find($id);
$data->delete();
return redirect()->back();
}
public function edit($id){
    $data=Room::find($id);
    return view('admin.update',compact('data'));
}

public function update( Request $request,$id){
    $data=Room::find($id);
 $data->room_title=$request->title;
        $data->desc=$request->desc;
        $data->price=$request->price;
        $data->wifi=$request->wifi;
        $data->room_type=$request->type;
        $image=$request->img;
        if($image){
            $imagename=time().'.'.$image->getClientOriginalExtension();
            $request->img->move('room',$imagename);
            $data->image=$imagename;
        }
        $data->save();
        return redirect()->back();
}

public function bookings(){
    $data=Booking::all();
    return view('admin.booking',compact('data'));
}
public function deletebooking($id){
    $data=Booking::find($id);
    $data->delete();
    return redirect()->back();
}
public function approve($id){
    $data=Booking::find($id);
    $data->status="Approved";
    $data->save();
    return redirect()->back();
}
public function reject($id){
    $data=Booking::find($id);
    $data->status="Rejected";
    $data->save();
    return redirect()->back();
}
public function gallery(){
    $data=Gallery::all();
    return view ('admin.gallery',compact('data'));
}

public function upload_gallery(Request $request){
$data=new Gallery;
$image=$request->image;
if($image){
    $imagename=time().'.'.$image->getClientOriginalExtension();
    $request->image->move('gallery',$imagename);
    $data->image=$imagename;
    $data->save();
    return redirect()->back();
}
}
public function image_delete($id){
    $data=Gallery::find($id);
    $data->delete();
    return redirect()->back();
}
public function message(){
    $msg=Contact::all();
    return view('admin.message',compact('msg'));
}

public function send_email($id){
    $data=Contact::find($id);
    return view('admin.sendMail',compact('data'));
}

public function mail(Request $request, $id){
 $data=Contact::find($id);   
 $details=[
'greetings'=>$request->greetings,
'body'=>$request->body,
'action_text'=>$request->action_text,
'action_url'=>$request->action_url,
'endline'=>$request->endline

 ];
 Notification::send($data,new firstnotification($details));
 return redirect()->back();
}




public function create_amenities(){
    return view('admin.add_amenities');
}
public function add_amenity(Request $request){
     $request->validate([
        'name' => 'required|string|max:255',
        'category' => 'required|string|max:255',
        'price' => 'required|numeric|min:0',
    ]);

    DB::table('amenities')->insert([
        'name' => $request->name,
        'category' => $request->category,
        'price' => $request->price,
        // 'created_at' => now(),
        // 'updated_at' => now(),
    ]);

    return redirect()->back()->with('message', 'Amenity added successfully!');

}
public function view_amenities(){
$data =Amenities::all();
return view('admin.view_amenities',compact('data'));
}



public function addExpense()
{
    return view('admin.add_expense');
}

public function storeExpense(Request $request)
{
    $request->validate([
        'month' => 'required',
    ]);

    Expense::create([
        'month' => $request->month,
        'gas' => $request->gas,
        'water' => $request->water,
        'wifi' => $request->wifi,
        'electricity' => $request->electricity,
        'maintenance' => $request->maintenance,
        'furniture_repair' => $request->furniture_repair,
        'laundry_expense' => $request->laundry_expense,
        'service_charges' => $request->service_charges,
        'housekeeping_items' => $request->housekeeping_items,
        'salaries' => $request->salaries,
        'staff_bonus' => $request->staff_bonus,
        'security_expense' => $request->security_expense,
        'marketing_expense' => $request->marketing_expense,
        'taxes' => $request->taxes,
        'other' => $request->other,
    ]);
return redirect()->back();
    // return redirect()->route('all.expenses')->with('message', 'Expense Added Successfully!');
}

public function allExpenses()
{
    $expenses = Expense::orderBy('month', 'desc')->get();
    return view('admin.view_expense', compact('expenses'));
}

//  public function monthlyReport(Request $request)
// {
//     $month = $request->month ?? date('Y-m'); // Default current month
//     $monthNumber = date('m', strtotime($month));
//     $year = date('Y', strtotime($month));

//     // Expenses for the month
//     $expense = Expense::where('month', $month)->first();

//     // Approved bookings in the month
//     $bookings = Booking::where('status', 'Approved')
//                     ->whereMonth('startdate', $monthNumber)
//                     ->whereYear('startdate', $year)
//                     ->get();

//     // Total Revenue using actual booking final_total
//     $totalRevenue = $bookings->sum('final_total');

//     // Total Expense
//     $totalExpense = $expense ? (
//         $expense->gas + $expense->water + $expense->wifi + $expense->electricity +
//         $expense->maintenance + $expense->furniture_repair + $expense->laundry_expense +
//         $expense->service_charges + $expense->housekeeping_items + $expense->salaries +
//         $expense->staff_bonus + $expense->security_expense + $expense->marketing_expense +
//         $expense->taxes + $expense->other
//     ) : 0;

//     // Profit
//     $profit = $totalRevenue - $totalExpense;

//     return view('admin.body', compact('month', 'bookings', 'expense', 'totalRevenue', 'totalExpense', 'profit'));
// }


public function monthlyReport(Request $request)
{
    $month = $request->month ?? date('Y-m'); // Default current month
    $monthNumber = date('m', strtotime($month));
    $year = date('Y', strtotime($month));

    // Expenses for the month
    $expense = Expense::where('month', $month)->first();

    // Approved bookings in the month
    $bookings = Booking::where('status', 'Approved')
                    ->whereMonth('startdate', $monthNumber)
                    ->whereYear('startdate', $year)
                    ->get();

    // Total Revenue using actual booking final_total
    $totalRevenue = $bookings->sum('final_total');

    // Total Expense
    $totalExpense = $expense ? (
        $expense->gas + $expense->water + $expense->wifi + $expense->electricity +
        $expense->maintenance + $expense->furniture_repair + $expense->laundry_expense +
        $expense->service_charges + $expense->housekeeping_items + $expense->salaries +
        $expense->staff_bonus + $expense->security_expense + $expense->marketing_expense +
        $expense->taxes + $expense->other
    ) : 0;

    // Profit
    $profit = $totalRevenue - $totalExpense;

    // Dashboard boxes data
    $totalRooms = Room::count();
    $totalBookings = Booking::count();
    $totalAmenities = Amenities::count();

    return view('admin.body', compact(
        'month', 'bookings', 'expense', 'totalRevenue', 'totalExpense', 'profit',
        'totalRooms', 'totalBookings', 'totalAmenities'
    ));
}


public function dashboard()
{
    // Total Rooms
    $totalRooms = Room::count();

    // Total Bookings
    $totalBookings = Booking::count();

    // Total Approved Bookings
    $totalApprovedBookings = Booking::where('status', 'Approved')->count();

    // Total Revenue from approved bookings
    $totalRevenue = Booking::where('status', 'Approved')->sum('final_total');

    // Total Expense (sum of all expense columns)
    $totalExpense = Expense::sum(function($expense) {
        return ($expense->gas ?? 0) + ($expense->water ?? 0) + ($expense->wifi ?? 0) +
               ($expense->electricity ?? 0) + ($expense->maintenance ?? 0) +
               ($expense->furniture_repair ?? 0) + ($expense->laundry_expense ?? 0) +
               ($expense->service_charges ?? 0) + ($expense->housekeeping_items ?? 0) +
               ($expense->salaries ?? 0) + ($expense->staff_bonus ?? 0) +
               ($expense->security_expense ?? 0) + ($expense->marketing_expense ?? 0) +
               ($expense->taxes ?? 0) + ($expense->other ?? 0);
    });

    // Profit = Revenue - Expense
    $profit = $totalRevenue - $totalExpense;

    // Total Amenities
    $totalAmenities = Amenity::count();

    // Pass all data to dashboard view
    return view('admin.dashboard', compact(
        'totalRooms', 
        'totalBookings', 
        'totalApprovedBookings', 
        'totalRevenue', 
        'totalExpense', 
        'profit', 
        'totalAmenities'
    ));
}

// public function download(Request $request)
// {
//     $month = $request->get('month', date('Y-m'));
//     $bookings = Booking::whereMonth('startdate', date('m', strtotime($month)))->get();
//     $expense = Expense::whereMonth('created_at', date('m', strtotime($month)))->first();

//     $pdf = PDF::loadView('admin.monthly_report_pdf', compact('bookings', 'expense', 'month'));
//     return $pdf->download("Monthly_Report_{$month}.pdf");
// }
// public function downloadMonthlyReport(Request $request)
// {
//     $month = $request->get('month', date('Y-m'));

//     $bookings = Booking::whereMonth('startdate', explode('-', $month)[1])
//                         ->whereYear('startdate', explode('-', $month)[0])
//                         ->where('status', 'approved')
//                         ->get();

//     $expense = Expense::whereMonth('month', explode('-', $month)[1])
//                         ->whereYear('month', explode('-', $month)[0])
//                         ->first();

//     $data = [
//         'bookings' => $bookings,
//         'expense' => $expense,
//         'totalRevenue' => $bookings->sum('final_total'),
//         'totalExpense' => $expense ? $expense->total() : 0,
//         'profit' => $expense ? $bookings->sum('final_total') - $expense->total() : 0,
//         'month' => $month,
//     ];

//     $pdf = \PDF::loadView('admin.monthly_report_pdf', $data);
//     return $pdf->download("Monthly_Report_{$month}.pdf");
// }


public function editExpense($id)
{
    $expense = Expense::findOrFail($id);
    return view('admin.editexpense', compact('expense'));
}

public function updateExpense(Request $request, $id)
{
    $expense = Expense::findOrFail($id);
    $expense->update($request->all());
    return redirect()->to('all-expenses')->with('message', 'Expense updated successfully!');
return redirect()->back();

}

public function deleteExpense($id)
{
    $expense = Expense::findOrFail($id);
    $expense->delete();
    // return redirect()->route('allexpenses')->with('message', 'Expense deleted successfully!');
return redirect()->back();

}

}

