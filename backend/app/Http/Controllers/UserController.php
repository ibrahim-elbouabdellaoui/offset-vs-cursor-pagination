<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;


class UserController extends Controller
{

    public function usersOffset(Request $request){

        $page = $request->query('page',0) ;
        $perPage = $request->query('perPage',10) ;
        $totalUsers = User::count() ;
        $totalPages = ceil($totalUsers / $perPage) ;



        $start = microtime(true) ;
        $users = User::orderBy('id')
            ->skip($page * $perPage)
            ->take($perPage)
            ->get() ;
        $time = (microtime(true) - $start) * 1000 ;

        $nextCursor = $users->last()->id ;
        $prevCursor = $users->first()->id ;



        return response()->json([
            'data' => $users ,
            'totalPages' => $totalPages ,
            'time' => round($time,2) ,
            'nextCursor' => $nextCursor,
            'prevCursor' => $prevCursor

        ]) ;


    }





    public function usersNextCursor(Request $request){

        $skip = $request->query('skip') ;
        $perPage = $request->query('perPage',10) ;
        $cursor = $request->query('cursor') ;
        $totalUsers = User::count() ;
        $totalPages = ceil($totalUsers / $perPage) ;


        $start = microtime(true) ;
        $users = User::orderBy("id")
            ->where('id','>',$cursor)
            ->skip($skip*$perPage)
            ->limit($perPage)
            ->get() ;
        $nextCursor = $users->last()->id ;
        $prevCursor = $users->first()->id ;
        $time = (microtime(true) - $start)*1000 ;
        

        
        return response()->json([
            'data' => $users ,
            'totalPages' => $totalPages ,
            'time' => round($time,2) ,
            'nextCursor' => $nextCursor ,
            'prevCursor' => $prevCursor
        ]) ;

    }

    
    public function usersPrevCursor(Request $request){

        $skip = $request->query('skip') ;
        $cursor = $request->query('cursor') ;
        $perPage = $request->query('perPage',10) ;
        $totalUsers = User::count() ;
        $totalPages = ceil($totalUsers / $perPage) ;



        $start = microtime(true) ;
        $users = User::orderBy("id","desc")
            ->where('id','<',$cursor)
            ->skip($skip*$perPage)
            ->limit($perPage)
            ->get() ;
        $users = $users->sortBy("id")->values() ;
        $nextCursor = $users->last()->id ;
        $prevCursor = $users->first()->id ;
        $time = (microtime(true) - $start)*1000 ;
        

        
        return response()->json([
            'data' => $users ,
            'totalPages' => $totalPages ,
            'time' => round($time,2) ,
            'nextCursor' => $nextCursor ,
            'prevCursor' => $prevCursor
        ]) ;
    }


}
