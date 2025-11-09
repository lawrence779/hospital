<?php

namespace App\Http\Controllers;

use App\Models\Healthy;
use Illuminate\Http\Request;

class HealthyController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('index');
    }
    public function contact()
    {
        return view('contact');
    }
    public function login()
    {
        return view('login');
    }
    public function register()
    {
        return view('register');
    }
    public function booking()
    {
        return view('booking');
    }
    public function dashboard()
    {
        return view('dashboard');
    }
    public function display()
    {
        $healthy=Healthy::all();
        return view('display',compact('healthy'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
       $healthy=new Healthy();
       $healthy->name=$request->input('name');
       $healthy->email=$request->input('email');
       $healthy->message=$request->input('message');
       $healthy->save();
      // return redirect()->route('display');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Healthy  $healthy
     * @return \Illuminate\Http\Response
     */
    public function show(Healthy $healthy)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Healthy  $healthy
     * @return \Illuminate\Http\Response
     */
    public function edit(Healthy $healthy)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Healthy  $healthy
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Healthy $healthy)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Healthy  $healthy
     * @return \Illuminate\Http\Response
     */
    public function destroy(Healthy $healthy)
    {
        //
    }
}
