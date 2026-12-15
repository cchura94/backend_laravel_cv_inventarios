<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use function Laravel\Prompts\table;

class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $roles = DB::table("roles")->get();
        return response()->json($roles, 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            "nombre" => "required"
        ]);

        DB::table("roles")->insert($request->all());
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $role= DB::table("roles")->find($id);
        return response()->json($role);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $role = DB::table("roles")->where("id", $id)->update([
            "nombre" => $request->nombre
        ]);

        return response()->json();

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $role = DB::table("roles")->where("id", $id)->first();

        DB::table("roles")->where("id", $id)
        ->delete();
        
    }
}
