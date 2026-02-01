<?php

namespace App\Http\Controllers\auth;
use App\Models\form_1;
use App\Models\form_2;
use App\Models\form_3;
use App\Models\form_4;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    //
    public function index(){
        return view('auth.admin-login');
    }
    public function upload(){
        return view('upload');
    }
    public function upload_2(){
        return view('upload_2');
    }public function upload_3(){
        return view('upload_3');
    }public function upload_4(){
        return view('upload_4');
    }
    public function Admin(){
        return view('Admin');
    }
    public function store()
{
    if (request()->has('results_file')) {
        // Read the CSV file and parse it
        $data = array_map('str_getcsv', file(request()->results_file));
        $header = $data[0];
        unset($data[0]);

        foreach($data as $value){
            //dd(array_combine($header,$value));
            $result=array_combine($header,$value);
            $exists = form_1::where($result)->exists();
            if(!$exists){
                form_1::updateOrCreate($result);
            }
        }
    }
    return redirect('admin-dashboard');
}

public function store_2()
{
    if (request()->has('results_file')) {
        // Read the CSV file and parse it
        $data = array_map('str_getcsv', file(request()->results_file));
        $header = $data[0];
        unset($data[0]);

        foreach($data as $value){
            //dd(array_combine($header,$value));
            $result=array_combine($header,$value);
            $exists = form_2::where($result)->exists();
            if(!$exists){
                form_2::updateOrCreate($result);
            }
        }
    }
    return redirect('admin-dashboard');
}
public function store_3()
{
    if (request()->has('results_file')) {
        // Read the CSV file and parse it
        $data = array_map('str_getcsv', file(request()->results_file));
        $header = $data[0];
        unset($data[0]);

        foreach($data as $value){
            //dd(array_combine($header,$value));
            $result=array_combine($header,$value);
            $exists = form_3::where($result)->exists();
            if(!$exists){
                form_3::updateOrCreate($result);
            }
        }
    }
    return redirect('admin-dashboard');
}
public function store_4()
{
    if (request()->has('results_file')) {
        // Read the CSV file and parse it
        $data = array_map('str_getcsv', file(request()->results_file));
        $header = $data[0];
        unset($data[0]);

        foreach($data as $value){
            //dd(array_combine($header,$value));
            $result=array_combine($header,$value);
            $exists = form_4::where($result)->exists();
            if(!$exists){
                form_4::updateOrCreate($result);
            }
        }
    }
    return redirect('admin-dashboard');
}
//chunking the file
/*$chunks=array_chunk($data,500);
//convert csv many data to new csv
foreach($chunks as $key => $chunk){
    $name="/tmp{$key}.csv";
    $path=resource_path("temp");
    file_put_contents($path.$name,$chunk);

}
return redirect()->route('homepage');

           /* foreach($data as $value){
                //dd(array_combine($header,$value));
                $result=array_combine($header,$value);
                $exists = form_1::where($result)->exists();
                if(!$exists){
                    form_1::updateOrCreate($result);
                }
            }
        }
        return ('please upload file');
    }*/


    /*public function upload_csv(){
        $path = resource_path('temp');
        $files=glob("$path/*.csv");
        $header=[];

        foreach($files as $key=>$file){
            $data=array_map('str_getcsv',file($file));
            if($key===0){
                $header=$data[0];
                unset($data[0]);
            }

        foreach($data as $candidate){
            $student=array_combine($header,$candidate);
            form_1::create($student);
        }
    }
        return 'Done';

    }
        */
    public function dashboard(){
        return view('admin-dashboard');
    }
    /*public function form1Update(Request $request,$candidate_no){
        $student=form_1::find($candidate_no);
        $student->candidate_no=request('candidate_no');
        $student->sex=request('sex');
        $student->physics=request('physics');
        $student->chemistry=request('chemistry');
        $student->biology=request('biology');
        $student->mathematics=request('mathematics');
        $student->geography=request('geography');
        $student->civics=request('civics');
        $student->history=request('history');
        $student->swahili=request('swahili');
        $student->english=request('english');
        $student->average=request('average');
        $student->update();


    }*/
}
