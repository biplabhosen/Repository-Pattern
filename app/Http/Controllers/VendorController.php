<?php

namespace App\Http\Controllers;

use App\Models\Vendor;
use App\Repositories\Interface\VendorRepositoryInterface;
use Illuminate\Http\Request;

class VendorController extends Controller
{
     protected $vendorRepo;
        public function __construct(VendorRepositoryInterface $vendorRepo)
        {
            $this->vendorRepo = $vendorRepo;
        }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return $this->vendorRepo->getAllVendor();
        // return response()->json(Vendor::get());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Vendor::create([
            'name'=> $request->name,
            'email'=> $request->email,
            'phone'=> $request->phone,
            'address'=> $request->address,
        ]);

        return response()->json('Vendor has created succecfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return response()->json(Vendor::find($id)) ;

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Vendor $vendor)
    {
        $vendor->update($request->all());
        return response()->json("Vendor has updated succecfully");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Vendor $vendor)
    {
       $vendor->delete();
       return response()->json('Vendor has deleted');
    }
}
