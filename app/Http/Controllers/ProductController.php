<?php

namespace App\Http\Controllers;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Product;
use App\Models\ProductDetail;
use Illuminate\Http\Request;
use DB;
use App\Models\Review;

class ProductController extends Controller
{
    public function newProduct(){
        $products  =Product::latest()->limit(4)->get();
        $reviews = Review::join('users','reviews.user_id','=','users.id')
        ->select('users.name','users.email','reviews.*')
        ->latest()
        ->limit(3)
        ->get();
        // $wmenproducts  =Product::where('category','womenwear')->orderBy('created_at')->limit(6)->get();
        return view('Theinggi.index',['products'=>$products,'reviews'=>$reviews]);

    }
    public function showProduct(){
          $p   = Product::paginate(6);
        return view('Theinggi.product',['products'=>$p]);
    }

    public function searchProduct(Request $request){
        $request->validate([
            'search'=>'required'
        ]);
          $products   = Product::where('category','like','%'.$request->search.'%')->paginate(6);
       
        return view('Theinggi.search',['searchProducts'=>$products]);
        
        

    }

    public function detailProduct($id){
      $product    =Product::where('id',$id)->get();
      $color      =ProductDetail::where('product_id',$id)->get();
        return view('Theinggi.detail',['product'=>$product,'color'=>$color]);

    }
    
    public function cartList(){
        if(session()->has('user')){
          $user_id= session()->get('user')->id;
              $cartlist=DB::table('carts')
                  ->join('products','carts.product_id','=','products.id')
                  ->where('carts.user_id',$user_id)
                  ->select('products.*','carts.color','carts.qty','carts.id as cart_id')
                  ->get();
        return view('Theinggi.cartlist',["list"=>$cartlist]);
        }
        return back();
    }

    public function addToCart(Request $request, $id){
        if(session()->get('user')){
            $request->validate([
                'color'=>'required',
                'quantity'=>'required'

            ]);
            $data['user_id']=session()->get('user')->id;
            $data['product_id']=$id;
            $data['color']=$request->color;
            $data['qty']=$request->quantity;
                $cart =Cart::create($data);
                if($cart)
                    return back()->withErrors(['errors'=>"Add to Cart Successs"]) ;
                    
                else
                 return back()->withErrors(['errors'=>"Add to Cart fail"]) ;

        }
        else{
           return redirect('/Theinggi/login')  ;
        }

    }
    static function countItem(){
        if(session()->get('user')){
            $user_id=session()->get('user')->id;
                return    Cart::where('user_id',$user_id)->count();

        }

    }
    public function increase($id,$qty){
             Cart::where ('id',$id)->update(["qty"=>$qty+1]);
             return redirect()->back();
    }

    public function decrease($id,$qty){
        if($qty>1){
            Cart::where('id',$id)->update(["qty"=>$qty-1]);
            return redirect()->back();
        }
        return back();

    }
    public function remove($id){
           Cart::destroy($id);
           return redirect()->back();
    }

    public function checkOut($total){
        return view('Theinggi.checkout',['totals'=>$total]);
    }

    public function currentOrder(Request $request){
        
      //insert order
       $id    =DB::table('orders')->count('order_id');
       $data=new Order();
       $oid='o'.($id+1);
       $data->order_id=$oid;
       $data->user_id=session()->get('user')->id;
       $data->phone=$request->phone;
       $data->address=$request->address;
       $data->order_status='pending';
       $data->payment=$request->payment;
       $data->save();

       //insert orderdetail
       $records=Cart::where('user_id',session()->get('user')->id)->get();
       foreach($records as $record){
        $detail=new OrderDetail();
        $detail->order_id=$oid;
        $detail->product_id=$record->product_id;
        $detail->color=$record->color;
        $detail->qty=$record->qty;
        $detail->save();

       }

       //Cart history delete
       Cart::where('user_id',session()->get('user')->id)->delete();

       //Order display
        $orders  = OrderDetail::join('products','order_details.product_id','=','products.id')
                        ->join('orders','order_details.order_id','=','orders.order_id')
                        ->where('orders.order_status','=','pending')
                        ->where('orders.user_id','=',session()->get('user')->id)
                        ->get();
        return view('Theinggi.currentorder',['orders'=>$orders]);
    }

    public function getOrder(){
        if(session()->has('user')){
        $orderProduct   = OrderDetail::join('products','order_details.product_id','=','products.id')
            ->join('orders','orders.order_id','=','order_details.order_id')
            ->where('orders.user_id','=',session()->get('user')->id)
            ->where('orders.order_status','=','pending')
            ->get();
            return view('Theinggi.currentorder',['orders'=>$orderProduct]);

        }
        else
        return back();
    }

    public function orderHistory(){
        if(session()->has('user')){
            $orderProduct   = OrderDetail::join('products','order_details.product_id','=','products.id')
                ->join('orders','orders.order_id','=','order_details.order_id')
                ->where('orders.user_id','=',session()->get('user')->id)
                ->where('orders.order_status','=','deliver')
                ->get();
                return view('Theinggi.order',['orders'=>$orderProduct]);
    
            }
            else
            return back();
    }

   
}
