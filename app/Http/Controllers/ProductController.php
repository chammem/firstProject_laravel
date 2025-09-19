<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function add($id)
    { $var=20;

        

         return view ("product.add",['id'=>$id , 'var'=>$var]);
    }


}
