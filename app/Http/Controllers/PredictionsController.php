<?php

namespace App\Http\Controllers;

use App\Models\form_1_id;
use App\Models\form_2_id;
use App\Models\form_3_id;
use App\Models\form_4_id;
use App\Models\form_1_prediction;
use App\Models\form_1;
use App\Models\form_2;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Auth;
use App\Events\NewMessage;
use Illuminate\Support\Facades\DB;
use Hash;

class PredictionsController extends Controller
{

public function sendMessage(Request $request)
{
    $message = $request->input('message');
    broadcast(new NewMessage($message)); // Broadcasting the event

    return response()->json(['status' => 'Message sent']);
}

    public function index(){
        $predictions=form_1_prediction::all();
        return Http::get('http://127.0.0.1:8000/',compact('predictions'));
    }
    public function form1Edit(){
    $filePath = 'C:/Users/Admin/myproject/media/form1_predictions.csv';

    if (!file_exists($filePath)) {
        abort(404, 'File not found');
    }

    // Parse CSV and ensure each row has the correct number of columns
    $predictions = [];
    foreach (file($filePath) as $line) {
        $row = str_getcsv($line);

        // Ensure row has at least 12 columns (fill missing values with empty strings)
        if (count($row) >= 12) {
            $predictions[] = array_pad($row, 12, '');
        }
    }

    return view('form_1_profile', compact('predictions'));
}

public function student($candidate_no)
{
// Check if the path is correct
$filePath = env('PREDICTIONS_CSV');
    if (!file_exists($filePath)) {
        abort(404, 'Student data file not found');
    }

    $student = null;
    $handle = fopen($filePath, 'r');
    $header = fgetcsv($handle);

    while (($row = fgetcsv($handle)) !== false) {
        $data = array_combine($header, $row);

        if ($data['candidate_no'] == $candidate_no) {
            // Convert to object and calculate average
            $student = (object)[
                'candidate_no' => $data['candidate_no'],
                'sex' => $data['sex'] ?? 'N/A',
                'physics' => $data['physics'] ?? 0,
                'chemistry' => $data['chemistry'] ?? 0,
                'mathematics' => $data['mathematics'] ?? 0,
                'geography' => $data['geography'] ?? 0,
                'civics' => $data['civics'] ?? 0,
                'swahili' => $data['swahili'] ?? 0,
                'english' => $data['english'] ?? 0,
                'history' => $data['history'] ?? 0,
                'biology' => $data['biology'] ?? 0,
                'average' => array_sum([
                    $data['physics'] ?? 0,
                    $data['chemistry'] ?? 0,
                    $data['mathematics'] ?? 0,
                    $data['geography'] ?? 0,
                    $data['civics'] ?? 0,
                    $data['swahili'] ?? 0,
                    $data['english'] ?? 0,
                    $data['history'] ?? 0,
                    $data['biology'] ?? 0
                ]) / 9
            ];
            break;
        }
    }
    fclose($handle);

    if (!$student) {
        abort(404, "Student {$candidate_no} not found");
    }

    return view('student_profile', compact('student'));
}
public function form_2($candidate_no)
{
   $filePath = env('PREDICTIONS_CSV2');
    if (!file_exists($filePath)) {
        abort(404, 'Student data file not found');
    }

    $student = null;
    $handle = fopen($filePath, 'r');
    $header = fgetcsv($handle);

    while (($row = fgetcsv($handle)) !== false) {
        $data = array_combine($header, $row);

        if ($data['candidate_no'] == $candidate_no) {
            // Convert to object and calculate average
            $student = (object)[
                'candidate_no' => $data['candidate_no'],
                'sex' => $data['sex'] ?? 'N/A',
                'physics' => $data['physics'] ?? 0,
                'chemistry' => $data['chemistry'] ?? 0,
                'mathematics' => $data['mathematics'] ?? 0,
                'geography' => $data['geography'] ?? 0,
                'civics' => $data['civics'] ?? 0,
                'swahili' => $data['swahili'] ?? 0,
                'english' => $data['english'] ?? 0,
                'history' => $data['history'] ?? 0,
                'biology' => $data['biology'] ?? 0,
                'average' => array_sum([
                    $data['physics'] ?? 0,
                    $data['chemistry'] ?? 0,
                    $data['mathematics'] ?? 0,
                    $data['geography'] ?? 0,
                    $data['civics'] ?? 0,
                    $data['swahili'] ?? 0,
                    $data['english'] ?? 0,
                    $data['history'] ?? 0,
                    $data['biology'] ?? 0
                ]) / 9
            ];
            break;
        }
    }
    fclose($handle);

    if (!$student) {
        abort(404, "Student {$candidate_no} not found");
    }

    return view('student_profile', compact('student'));

}

public function form_3($candidate_no)
{
    $filePath = env('PREDICTIONS_CSV3');
    if (!file_exists($filePath)) {
        abort(404, 'Student data file not found');
    }

    $student = null;
    $handle = fopen($filePath, 'r');
    $header = fgetcsv($handle);

    while (($row = fgetcsv($handle)) !== false) {
        $data = array_combine($header, $row);

        if ($data['candidate_no'] == $candidate_no) {
            // Convert to object and calculate average
            $student = (object)[
                'candidate_no' => $data['candidate_no'],
                'sex' => $data['sex'] ?? 'N/A',
                'physics' => $data['physics'] ?? 0,
                'chemistry' => $data['chemistry'] ?? 0,
                'mathematics' => $data['mathematics'] ?? 0,
                'geography' => $data['geography'] ?? 0,
                'civics' => $data['civics'] ?? 0,
                'swahili' => $data['swahili'] ?? 0,
                'english' => $data['english'] ?? 0,
                'history' => $data['history'] ?? 0,
                'biology' => $data['biology'] ?? 0,
                'average' => array_sum([
                    $data['physics'] ?? 0,
                    $data['chemistry'] ?? 0,
                    $data['mathematics'] ?? 0,
                    $data['geography'] ?? 0,
                    $data['civics'] ?? 0,
                    $data['swahili'] ?? 0,
                    $data['english'] ?? 0,
                    $data['history'] ?? 0,
                    $data['biology'] ?? 0
                ]) / 9
            ];
            break;
        }
    }
    fclose($handle);

    if (!$student) {
        abort(404, "Student {$candidate_no} not found");
    }

    return view('student_profile', compact('student'));

}


public function form_4($candidate_no)
{
    $filePath = env('PREDICTIONS_CSV4');
    if (!file_exists($filePath)) {
        abort(404, 'Student data file not found');
    }
    $student = null;
    $handle = fopen($filePath, 'r');
    $header = fgetcsv($handle);
    while (($row = fgetcsv($handle)) !== false) {
        $data = array_combine($header, $row);

        if ($data['candidate_no'] == $candidate_no) {
            // Convert to object and calculate average
            $student = (object)[
                'candidate_no' => $data['candidate_no'],
                'sex' => $data['sex'] ?? 'N/A',
                'physics' => $data['physics'] ?? 0,
                'chemistry' => $data['chemistry'] ?? 0,
                'mathematics' => $data['mathematics'] ?? 0,
                'geography' => $data['geography'] ?? 0,
                'civics' => $data['civics'] ?? 0,
                'swahili' => $data['swahili'] ?? 0,
                'english' => $data['english'] ?? 0,
                'history' => $data['history'] ?? 0,
                'biology' => $data['biology'] ?? 0,
                'average' => array_sum([
                    $data['physics'] ?? 0,
                    $data['chemistry'] ?? 0,
                    $data['mathematics'] ?? 0,
                    $data['geography'] ?? 0,
                    $data['civics'] ?? 0,
                    $data['swahili'] ?? 0,
                    $data['english'] ?? 0,
                    $data['history'] ?? 0,
                    $data['biology'] ?? 0
                ]) / 9
            ];
            break;
        }
    }
    fclose($handle);

    if (!$student) {
        abort(404, "Student {$candidate_no} not found");
    }
    return view('student_profile', compact('student'));
}
public function form_1_id_profile(Request $request){
    $candidate_no=$request->input('candidate_no');
    $students=DB::table('form_1')->where('candidate_no',$candidate_no);
    return view('student_profile',compact('students'));
}
public function form_2_id_profile(form_2 $candidate_no){
    $students=form_1::find($candidate_no);
    return view('student_profile2',compact('students'));
}
public function form_1_id(){
return view('form_1_id');

}
public function store(Request $request){
    $candidate_no = $request->input('candidate_no');
    $student = DB::table('form_1s')->where('candidate_no', $candidate_no)->first();
    return $this->student($student->candidate_no);
}
public function form_2_id(){
    return view('form_2_id');
}
public function form_3_id(){
    return view('form_3_id');
}
public function form_4_id(){
    return view('form_4_id');
}

public function store_2(Request $request)
{
    $candidate_no = $request->input('candidate_no');
    $student = DB::table('form_2s')->where('candidate_no', $candidate_no)->first();
    return $this->form_2($student->candidate_no);
}
public function store_3(Request $request)
{
    $candidate_no = $request->input('candidate_no');
    $student = DB::table('form_3s')->where('candidate_no', $candidate_no)->first();
    return $this->form_3($student->candidate_no);
}
public function store_4(Request $request)
{
    $candidate_no = $request->input('candidate_no');
    $student = DB::table('form_4s')->where('candidate_no', $candidate_no)->first();
    return $this->form_4($student->candidate_no);
}
public function student_profile(){
    return view('student_profile');
}
public function student_profile2(){
    return view('student_profile2');
}
public function student_profile3(){
    return view('student_profile3');
}public function student_profile4(){
    return view('student_profile4');
}
public function select(){
    return view('select');
}
}
