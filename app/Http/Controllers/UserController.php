<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Product;
use Symfony\Contracts\Service\Attribute\Required;
use Auth;
use App\Models\Review;

class UserController extends Controller
{
    public function register(){
        return view('Theinggi.register');
    }

    public function registerPost(Request $request){
        $request->validate([
            'name'=>'required',
            'email'=>'required|email|unique:users',
            'password'=>'required|confirmed'
        ]);
           $data['name']= $request->name;
           $data['email']=$request->email;
           $data['password']=$request->password;
             $user       = User::create($data);
             if($user){
               
                 return view('Theinggi.login');
             }
                
            else
            return back()->withErrors(['errors'=>"Register fail. Please Try again"]);


    }
    public function login(){
        return view('Theinggi.login');
    }
    
    public function loginPost(Request $request){
        $request->validate([
            'email'=>'required',
            'password'=>'required'
        ]);
        $user = User::where(['email'=>$request->email])->first();

        if($user){
            $products  =Product::latest()->limit(4)->get();
            $reviews = Review::join('users','reviews.user_id','=','users.id')
            ->select('users.name','users.email','reviews.*')
            ->latest()
            ->limit(3)
            ->get();
          $result =$request->only('email','password');
                if( Auth::attempt($result)){
                    session()->put('user',$user);
                    $products  =Product::latest()->limit(4)->get();
                    return view('Theinggi.index',['products'=>$products,'reviews'=>$reviews]);
           
                }

                return back()->withErrors(['errors'=>'email and password are not match']);

        }
        return back()->withErrors(['errors'=>' email does not exist']);

    }

    public function orderList(){
        return view('Theinggi.order');
    }
    
    public function orderCurrent(){
        return view('Theinggi.currentorder');
    }

    public function contactMessage(){
        if(session()->has('user'))
            return view('Theinggi.contactus');
        else
            return redirect('Theinggi/login');
    }
    public function saveMessage(Request $request){
        $data=new Message();
        $data->user_id=session()->get('user')->id;
        $data->msg=$request->msg;
        $data->save();
        return back()->withErrors(['errors'=>"Message has been sent"]);
    }

    public function logout() {
        session()->forget('user');
        return view('Theinggi.login');
    
    }


 public function reviews(){
        if(session()->has('user'))
            return view('Theinggi.reviews');
        else
            return redirect('Theinggi/login');
    }
    public function saveReview(Request $request){
        $data=new Review();
        $data->user_id=session()->get('user')->id;
        $data->msg=$request->msg;
        $data->save();
        return back()->withErrors(['errors'=>"Message has been sent"]);
    }
    public function delivery(){
        return view('Theinggi.deliveryandreturns');
    }
    public function privacy(){
        return view('Theinggi.privacyandpolicy');
    }

    
}
