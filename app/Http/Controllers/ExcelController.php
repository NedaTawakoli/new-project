<?php

namespace App\Http\Controllers;

use App\Models\Excel;
use Illuminate\Http\Request;

use function Laravel\Prompts\alert;

class ExcelController extends Controller
{
    //
    public function index(){
       $excel = Excel::all();
       return $excel;
    }
    public function create(Request $request){
       $excel = new Excel();
       $request->validate([
        "title"=>"required|string|min:3|max:15",
        "file_path"=>"required|mimes:"
       ]);
       $file_path = null;
       if($request->hasFile("file")){
       $file_path =  $request->file("file")->store("FileExcel",'public');
       }
       $excel->title = $request->title;
       $excel->file_path = $file_path;
       $excel->save();
       return redirect("excel");
       return alert("one file excel added");

}
}
