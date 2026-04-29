<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Trainer;
use App\Models\User;



class MainController extends Controller
{
    // Register Trainer
    function register_trainer(Request $req){
        $trainer = new User;
        $trainer->name=$req->name;
        $trainer->last_name=$req->last_name;
        $trainer->email=$req->email;
        $trainer->password=$req->password;
        $trainer->city=$req->city;
        $trainer->country=$req->country;
        $trainer->birthday=$req->birthday;
        $trainer->gender=$req->gender;
        $trainer->role='trainer';
        $trainer->save();

        return "Data Entered";
    }  


    // Register Client
    function register_client(Request $req){
        $user = new User;
        $user->name=$req->name;
        $user->last_name=$req->last_name;
        $user->email=$req->email;
        $user->password=$req->password;
        $user->city=$req->city;
        $user->country=$req->country;
        $user->birthday=$req->birthday;
        $user->gender=$req->gender;
        $user->role='customer';
        $user->save();

        return "Data Entered User";
    }
    
    
    // Login User
    function loginUser(Request $req){
        $email = $req->email;
        $pass = $req->pass;
    
    $data= User::where([['email', $email],['password', $pass]])->first();
    if(!empty($data)){
        
        if($data->role == 'trainer'){
            $req->session()->put('user_id',$data->name);
        return view('sess.sess');
        }else if($data->role == 'customer'){
            $req->session()->put('user_id',$data->name);
        return view('sess.sess1');
        }
        
    }else{
        return 'Error';
    }

    
    }
    

    // Search bar page
    function index(Request $req){
        $search = $req->searchbar;
        $data = DB::table('users')
    ->where('name', 'LIKE', '%' . $search . '%')->orwhere('last_name', 'LIKE', '%' .$search. '%')
    ->get();
     if($data != '[]'){
            return view('searchfilter.searchbar',['trainers'=>$data]);
     }else{
         return view('searchfilter.recordnotfound');
     }
        
        
        
    }

    // Sort filter
    function sort(Request $req){
        $sort = $req->sort;
        $prize = $req->prize;
        $mile = $req->mile;

        if($sort == 'lowprize'){
            $data = DB::table('users')
            ->whereRaw('prize < 40')->orwhere('prize', 'LIKE', '%' . $prize . '%')->orwhere('mile', 'LIKE', '%' . $mile . '%')
            ->get();
            return view('searchfilter.sort',['trainers'=>$data]);
        }else if($sort == 'highprize'){
            $data = DB::table('users')
            ->whereRaw('prize > 30')->orwhere('prize', 'LIKE', '%' . $prize . '%')->orwhere('mile', 'LIKE', '%' . $mile . '%')
            ->get();
            return view('searchfilter.sort',['trainers'=>$data]);
            echo $data;
        }
    }

}
