<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Attribute;


class AttributeController extends Controller
{
    public function AttributesShow(){
        $attributes = Attribute::latest()->get();
        return view('backend.attributes.attributes_show', compact('attributes'));
    }

    public function AttributesStore(Request $request){
        $request->validate([
            'name' => 'required|unique:attributes,name'
        ]);

        Attribute::create([
            'name' => $request->name,
            'status' => 'active'
        ]);

          $notification = array(
            'alert-type' => 'success',
            'message'  => 'Attribute is created'
         );


        return back()->with($notification);
    }

    public function AttributesEdit($id){
        $attribute = Attribute::findOrFail($id);
        return response()->json($attribute);
    }


    public function AttributeEditStore(Request $request){
        $id = $request->attribute_id;
        $attribute = Attribute::findOrFail($id);

        $request->validate([
            'name' => 'required|unique:attributes,name,' . $attribute->id
        ]);

        $attribute->update([
            'name' => $request->name,
            'status' => 'active'
        ]);

         $notification = array(
            'alert-type' => 'success',
            'message'  => 'Attribute is updated'
         );

        return redirect()->route('attributes.show')->with($notification);
    }



    public function AttributeDelete($id){
        Attribute::findOrFail($id)->delete();

         $notification = array(
            'alert-type' => 'success',
            'message'  => 'Attribute is Deleted'
         );

      
        return back()->with($notification);
    }

}
