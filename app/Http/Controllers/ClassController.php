<?php

namespace App\Http\Controllers;

use App\Models\form_1;
use App\Models\form_2;
use App\Models\form_3;
use App\Models\form_4;
use App\Models\form_1_id;
use App\Models\form_1_student;
use App\Models\form_2_student;
use App\Models\form_3_student;
use App\Models\form_4_student;
use Illuminate\Http\Request;

class ClassController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function form1()
    {
        //
        return view('form_1');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function form2()
    {
        //
        return view('form_2');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function form3()
    {
        //
        return view('form_3');
    }

    /**
     * Display the specified resource.
     */
    public function form4()
    {
        //
        return view('form_4');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function form_1_students( )
    {
        //
        $userEdit=form_1::all();
        return view('view_form1',compact('userEdit'));
    }

    public function form_2_students( )
    {
        //
        $userEdit=form_2::all();
        return view('view_form2',compact('userEdit'));
    }public function form_3_students( )
    {
        //
        $userEdit=form_3::all();
        return view('view_form3',compact('userEdit'));
    }public function form_4_students( )
    {
        //
        $userEdit=form_4::all();
        return view('view_form4',compact('userEdit'));
    }

    public function update_1(Request $request,$id){
        $user=form_1::find($id);
        $user->candidate_no=request('candidate_no');
        $user->sex=request('sex');
        $user->average=request('average');
        $user->physics=request('physics');
        $user->chemistry=request('chemistry');
        $user->biology=request('biology');
        $user->geography=request('geography');
        $user->english=request('english');
        $user->mathematics=request('mathematics');
        $user->swahili=request('swahili');
        $user->history=request('history');
        $user->civics=request('civics');

        $user->save();

        return redirect('view_form1');

    }
    public function update_2(Request $request,$id){
        $user=form_2::find($id);
        $user->candidate_no=request('candidate_no');
        $user->sex=request('sex');
        $user->average=request('average');
        $user->physics=request('physics');
        $user->chemistry=request('chemistry');
        $user->biology=request('biology');
        $user->geography=request('geography');
        $user->english=request('english');
        $user->mathematics=request('mathematics');
        $user->swahili=request('swahili');
        $user->history=request('history');
        $user->civics=request('civics');

        $user->save();

        return redirect('view_form2');

    }
    public function update_3(Request $request,$id){
        $user=form_3::find($id);
        $user->candidate_no=request('candidate_no');
        $user->sex=request('sex');
        $user->average=request('average');
        $user->physics=request('physics');
        $user->chemistry=request('chemistry');
        $user->biology=request('biology');
        $user->geography=request('geography');
        $user->english=request('english');
        $user->mathematics=request('mathematics');
        $user->swahili=request('swahili');
        $user->history=request('history');
        $user->civics=request('civics');

        $user->save();

        return redirect('view_form3');

    }
    public function update_4(Request $request,$id){
        $user=form_4::find($id);
        $user->candidate_no=request('candidate_no');
        $user->sex=request('sex');
        $user->average=request('average');
        $user->physics=request('physics');
        $user->chemistry=request('chemistry');
        $user->biology=request('biology');
        $user->mathematics=request('mathematics');
        $user->geography=request('geography');
        $user->english=request('english');
        $user->swahili=request('swahili');
        $user->history=request('history');
        $user->civics=request('civics');

        $user->save();

        return redirect('view_form4');

    }

    /**
     * Update the specified resource in storage.
     */
    public function edit_form1($id)
    {
        //
        $user = form_1::find($id);
        return View('form_1_update',compact( 'user'));
    }

    public function edit_form2($id)
    {
        //
        $user = form_2::find($id);
        return View('form_2_update',compact( 'user'));
    }
    public function edit_form3($id)
    {
        //
        $user = form_3::find($id);
        return View('form_3_update',compact( 'user'));
    }
    public function edit_form4($id)
    {
        //
        $user = form_4::find($id);
        return View('form_4_update',compact( 'user'));
    }
    /**
     * Remove the specified resource from storage.
     */
    public function delete_form1(string $id)
    {
        //
        form_1::destroy($id);
        return redirect()->back();
    }
    public function delete_form2(string $id)
    {
        //
        form_2::destroy($id);
        return redirect()->back();
    }
    public function delete_form3(string $id)
    {
        //
        form_3::destroy($id);
        return redirect()->back();
    }
    public function delete_form4(string $id)
    {
        //
        form_4::destroy($id);
        return redirect()->back();
    }
    public function prediction(){
        return view('view_predictions');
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

// Check if the path is correct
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

    public function form_3($candidate_no){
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

// Check if the path is correct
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

    public function view_form1($candidate_no){
        $student=form_1::find($candidate_no);
        return $this->student($student->candidate_no);

    }
    public function view_form2($id){
        $student=form_2::find($id);
        return $this->form_2($student->candidate_no);
    }
    public function view_form3($id){
        $student=form_3::find($id);
        return $this->form_3($student->candidate_no);
    }
    public function view_form4($id){
        $student=form_4::find($id);
        return $this->form_4($student->candidate_no);
    }
}
