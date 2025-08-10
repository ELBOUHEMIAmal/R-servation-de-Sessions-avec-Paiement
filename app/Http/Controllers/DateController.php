<?php
namespace App\Http\Controllers;
use App\Models\Date;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DateController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (Auth::user()->email === 'admin@gmail.com') {
            $dates = Date::with('user')->get();
        } else {
            $dates = Date::with('user')->where('user_id', Auth::id())->get();
        }
        $dates = $dates->map(function ($date) {
            return [
                "id" => $date->id,
                "title" => $date->user->name,
                "start" => $date->start,
                "end" => $date->end,
                "backgroundColor" => 'brown',
                "extendedProps" => [
                    "owner" => $date->user_id,
                    "ownerName" => $date->user->name,
                ]
            ];
        });

        return response()->json($dates);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            "start" => "required",
            "end" => "required"
        ]);
        Date::create([
            "start" => $request->start,
            "end" => $request->end,
            "user_id" => Auth::user()->id

        ]);

        return back();
    }

    /**
     * Display the specified resource.
     */
    public function show(Date $date)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Date $date)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            "start" => "required",
            "end" => "required"
        ]);

        $date = Date::findOrFail($id);

        if ($date->user_id !== Auth::user()->id && Auth::user()->email !== 'admin@gmail.com') {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $date->update([
            "start" => $request->start,
            "end" => $request->end,
        ]);

        return response()->json(['message' => 'Date updated successfully']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $date = Date::findOrFail($id);

        if ($date->user_id !== Auth::user()->id && Auth::user()->email !== 'admin@gmail.com') {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $date->delete();

        return response()->json(['message' => 'Date deleted successfully']);
    }
}


