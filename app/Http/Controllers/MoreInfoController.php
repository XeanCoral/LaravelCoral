<?php

namespace App\Http\Controllers;

use App\Models\MoreInfo;
use Illuminate\Http\Request;

class MoreInfoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $submissions = MoreInfo::orderBy('created_at', 'desc')->get();
        return view('admin.moreinfo', compact('submissions'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('more');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'topic' => 'required|string',
            'message' => 'required|string|max:1000',
            'experience' => 'required|string'
        ]);

        MoreInfo::create($validated);

        return redirect()->back()->with('success', 'Thank you! Your request has been submitted successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\MoreInfo  $moreInfo
     * @return \Illuminate\Http\Response
     */
    public function show(MoreInfo $moreInfo)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\MoreInfo  $moreInfo
     * @return \Illuminate\Http\Response
     */
    public function edit(MoreInfo $moreInfo)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\MoreInfo  $moreInfo
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, MoreInfo $moreInfo)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\MoreInfo  $moreInfo
     * @return \Illuminate\Http\Response
     */
    public function destroy(MoreInfo $moreInfo)
    {
        //
    }
}
