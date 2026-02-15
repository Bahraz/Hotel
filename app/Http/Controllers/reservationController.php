<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Reservation;
use Illuminate\Support\Facades\Auth;
use App\Models\reservationRoomPivotTable;

class reservationController extends Controller
{
    public function show()
    {

        $dateStart = request()->date_start;
        $dateEnd = request()->date_end;
        $numberOfBeds = request()->number_of_beds;

        $search = [
            'date_start' => $dateStart,
            'date_end' => $dateEnd,
            'persons' => $numberOfBeds,
        ];

        if ($dateStart && $dateEnd) {
            $rooms = Room::whereDoesntHave('reservations', function ($query) use ($dateStart, $dateEnd) {
                $query->where(function ($q) use ($dateStart, $dateEnd) {
                    $q->whereBetween('date_start', [$dateStart, $dateEnd])
                        ->orWhereBetween('date_end', [$dateStart, $dateEnd])
                        ->orWhere(function ($q2) use ($dateStart, $dateEnd) {
                            $q2->where('date_start', '<=', $dateStart)
                                ->where('date_end', '>=', $dateEnd);
                        });
                });
            });

            // Dodatkowy filtr po liczbie łóżek
            if ($numberOfBeds) {
                $rooms->where('number_of_beds', '>=', $numberOfBeds);
            }

            $rooms = $rooms->get();
        } else {
            // Bez filtrów - wszystkie pokoje
            $rooms = Room::when($numberOfBeds, function ($query) use ($numberOfBeds) {
                return $query->where('number_of_beds', '>=', $numberOfBeds);
            })->get();
        }
            // dd($rooms);
        return view('dashboards.available-rooms', ['availableRooms' => $rooms,'search'=> $search]);
    }

    public function registerPage($roomId){
        // dd(request());
        if(Auth::guest()){
           return redirect('/login'); 
        }

        $user = Auth::user();
        $search = json_decode(request('search'));
        $reservation = Reservation::create([
            'user_id'=>$user->user_id,
            'date_start'=>$search->date_start,
            'date_end'=>$search->date_end,
        ]);

        $reservationPivot = ReservationRoomPivotTable::create([
            'reservation_id'=>$reservation->reservation_id,
            'room_id'=>$roomId,
        ]);

        return redirect('/my_reservations');
    }

    public function list(){
        if(Auth::guest()){
           return redirect('/login'); 
        }
        $user = Auth::user();
        $reservations = Reservation::where('user_id', $user->user_id)
        ->with('rooms')
        ->get();

        return view('components.user-reservations', ['reservations'=>$reservations, 'authUser'=>$user]);
    }

    public function listAll(){
        // $reservations = Reservation::all()->with('rooms');
        $reservations = Reservation::with('rooms')->get();

        // dd($reservations);
        return view('components.employee-reservations', ['reservations'=>$reservations]);
    }
    
    public function employeeEditPage($id){
        $reservations = Reservation::where('reservation_id', $id)
        ->with('rooms')
        ->get();

        // dd($reservations);
        return view('components.employee-reservation-edit', ['reservation'=>$reservations]);
    }

public function employeeUpdate($id){
    // Walidacja danych wejściowych
    $validated = request()->validate([
        'date_start' => 'required|date',
        'date_end' => 'required|date|after_or_equal:date_start',
    ]);

    // Znalezienie rezerwacji
    $reservation = Reservation::findOrFail($id);
    
    // Aktualizacja dat
    $reservation->update([
        'date_start' => $validated['date_start'],
        'date_end' => $validated['date_end'],
    ]);

    return redirect("/employee_reservations");
}
public function deleteReservation($id){
    // Znalezienie i usunięcie rezerwacji
    $reservation = Reservation::findOrFail($id);
    $reservation->delete();

    return redirect("/employee_reservations")->with('success', 'Rezerwacja została usunięta');
}
}
