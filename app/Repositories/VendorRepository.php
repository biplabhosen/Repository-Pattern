<?php

namespace App\Repositories;

use App\Models\Vendor;
use App\Repositories\Interface\VendorRepositoryInterface;

class VendorRepository implements VendorRepositoryInterface{

    public function getAllVendor()
    {
        return Vendor::get();
    }
}
