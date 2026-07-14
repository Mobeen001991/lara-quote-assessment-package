<?php

namespace Quotes\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Quotes\Facades\Quotes;


class QuoteController extends Controller
{
    
    public function index()
    {
        return view('dummy::index');
    }
    public function getQuotes(Request $request){
        $id = (int) $request->query('id');
        //dd($id);
        
        if($id){
            $response = Quotes::find($id);
        } else {
            $limit = 30;
            $page = (int) $request->query('page', 1);
            $skip  = ($page - 1) * 30;
            $response = Quotes::list($limit, $skip);
        }
        return response()->json($response);
        
    }
    
}