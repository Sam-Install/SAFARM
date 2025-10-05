<?php

namespace App\Http\Controllers\admin;
use App\Http\Controllers\Controller;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
          $products = Product::orderBy('created_at', 'DESC')->get();

          $products->transform(function($prod) {

               $prod->image_url = $prod->image ? url($prod->image) : null;
               return $prod;
          });


          return response()->json([
              
               'status' => true,
               'data' => $products,
          ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
          
           
          
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
          
        $validator = Validator::make($request->all(), [


              'title' => 'required|string|max:255',
              'description' => 'required|string',
              'image' => 'nullable|image|mimes:jpg,jpeg,png,gif,svg|max:2048'
        ]);

          if ($validator->fails()) {

               return response()->json([

                   'status' => false,
                    'errors' => $validator->errors(),
               ]);
          }

          $product = new Product();
          $product->title = $request->title;
          $product->description= $request->description;


          if ($request->hasFile('image')) {

               $file = $request->file('image');
               $fileName = time() . '_' .$file->getClientOriginalName();


               $destination = public_path('uploads/product');

               if (!file_exists($destination)) {

                   mkdir($destination, 0755, true);
               }

               $file->move($destination,$fileName);
               $product->image = 'uploads/product/' . $fileName;

          }


          $product->save();


          $product->image_url = $product->image ? url($product->image) : null;


          return response()->json([

               'status' => true,
               'message' => 'Product added Successfully',
               'data' => $product,
          ]);

          
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
          
         $product = Product::find($id);

         if (!$product) {

              return response()->json([

                  'status' => false,
                  'message' => 'Product not found'
              ]);
         }

          $product->image_url = $product->image ? url($product->image) : null;


          return response()->json([

              'status' => true,
              'data' => $product
          ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
         

          $product = Product::find($id);

          if (!$product) {

               return response()->json([

                    'status' => false,
                    'message' => 'Product not found'
               ]);
          }


            $validator = Validator::make($request->all(),[

                  'title' => 'required|string|max:255',
                  'description' => 'required|string',
                  'image' => 'nullable|image|mimes:jpg,jpeg,gif,svg|max:2048'
            ]);


            if ($validator->fails()) {

                 return response()->json([

                     'status' => false,
                      'errors' => $validator->errors(),
                 ]);
            }


            $product->title = $request->title;
            $product->description = $request->description;


            if ($request->hasFile('image')) {


                 if ($product->image && file_exists(public_path($product->image))) {

                      unlink(public_path($product->image));
                 }


                  $file = $request->file('image');
                  $fileName = time() . '_' . $file->getClientOriginalName();

                  $destination = public_path('uploads/product');

                  if (!file_exists($destination)) {

                      mkdir($destination, 0755, true);
                  }

                  $file->move($destination, $fileName);
                  $product->image = 'uploads/product/' .$fileName;
            }


            $product->save();

            $product->image_url = $product->image ? url($product->image) : null;


            return response()->json([

                 'status' => true,
                 'message' => 'Product updated Successfully',
                 'data' => $product,
            ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    { 

        $product = Product::find($id);

        if (!$product) {


             return response()->json([

                  'status' => false,
                   'message' => 'Product not found'
             ]);
        }

        if ($product->image && file_exists(public_path($product->image))) {


             unlink(public_path($product->image));
        }

        $product->delete();

        return response()->json([

             'status' => true,
             'message' => 'Product Deleted Successfully'
        ]);
          
    }
}
