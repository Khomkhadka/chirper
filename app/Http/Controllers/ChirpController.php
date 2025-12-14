<?php

namespace App\Http\Controllers;

use App\Models\Chirp;
use Illuminate\Http\Request;


class ChirpController extends Controller
{

    

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $chirps = Chirp::with('user')
    ->latest()
    ->take(50)
    ->get();

    return view('home', ['chirps' => $chirps]);
    
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //vakkar controller banuna sikeko 
    }

    /**
     * Store a newly created resource in storage.
     */
     function store(Request $request)
    {
        // validate the request
        $validated = $request->validate([
            'message' => 'required|string|max:255',
        ]);
        
        //Create the chirp (no user for now - we'll add auth later)
        // \App\Models\Chirp::create([
        //      'message' => $validated['message'],
        //      'user_id' => null,
        // ]public);

        //use the authenticated user 
        auth()->user()->chirps()->create($validated);
         
        // Redirect back to the feed
        return redirect('/')->with('success','Chrip created!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Chirp $chirp)
    {
        //authicate yser only
        $this->authorize('update',$chirp);

        return view('chirps.edit',compact('chirp'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Chirp $chirp)
    {   
        //authorization
        $this->authorize('update',$chirp);

        // server side validation
        $validated = $request->validate([
           'message' => 'required|string|max:255',
        ]);

        //update
        $chirp->update($validated);
        return redirect('/')->with('success', 'Chirp updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(chirp $chirp)
    {
        //authorization
        $this->authorize('delete',$chirp);

        //delete
        $chirp->delete();

        return redirect('/')->with('success','Chirp deleted');
    }
}
