<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class ActiveUserController extends Controller
{
    //
    public function AllStudentsView(){
        $students = User::where('role', 'student')->latest()->get();
        return view('admin.Backend.users.all_students', compact('students'));
    }

    public function AllStaffsView(){
        $staffs = User::where('role', 'staff')->latest()->get();
        return view('admin.Backend.users.all_staffs', compact('staffs'));
    }
}
