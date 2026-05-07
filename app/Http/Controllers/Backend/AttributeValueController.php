<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Attribute;
use App\Models\AttributeValue;

class AttributeValueController extends Controller
{
    public function index(){
        $attributes = Attribute::where('status','active')->get();
        $values = AttributeValue::with('attribute')->latest()->get();

        return view('backend.attribute_values.attribute_values_show', compact('attributes','values'));
    }


    public function store(Request $request){
        $request->validate([
            'attribute_id' => 'required|exists:attributes,id',
            'value' => 'required'
        ]);

        // prevent duplicate value under same attribute
        $exists = AttributeValue::where('attribute_id',$request->attribute_id)
            ->where('value',$request->value)
            ->exists();

        if ($exists) {
            return back()->withErrors('This value already exists for this attribute');
        }

        AttributeValue::create($request->all());
        return back()->with('success','Value added successfully');

        
    }


     public function edit($id){
        $value = AttributeValue::findOrFail($id);
        return response()->json($value);
        
    }


      public function update(Request $request){
        $id = $request->value_id;

        $value = AttributeValue::findOrFail($id);

        $request->validate([
            'attribute_id' => 'required',
            'value' => 'required'
        ]);

        $value->attribute_id = $request->attribute_id;
        $value->value = $request->value;
        $value->update();

        return redirect()->back()
            ->with('success','Value updated');
    }


      public function destroy($id){
        AttributeValue::findOrFail($id)->delete();
        return back()->with('success','Value deleted');
    }

}
