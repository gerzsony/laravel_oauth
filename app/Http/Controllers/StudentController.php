<?php namespace App\Http\Controllers;

use App\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{

    public function index()
    {
        $data = Student::all();
        return $this->createSuccessResponse($data, 200);

    }

    public function show($id)
    {
        $data = Student::find($id);
        if ($data) {
            return $this->createSuccessResponse($data, 200);
        }

        return $this->createErrorResponse("The student with id {$id} does not exists", 404);
    }

    public function store(Request $request)
    {
        $this->validateRequest($request);
        $data = Student::create($request->all());
        return $this->createSuccessResponse("The student with id {$data->id} has been created.", 201);
    }

    public function update(Request $request, $student_id)
    {
        $student = Student::find($student_id);

        if ($student) {
            $this->validateRequest($request);

            $student->name = $request->get('name');
            $student->phone = $request->get('phone');
            $student->address = $request->get('address');
            $student->career = $request->get('career');

            $student->save();
            return $this->createSuccessResponse("The student with id {$student->id} has been updated.", 200);
        }

        return $this->createErrorResponse('The student does not exists', 404);
    }

    public function destroy($student_id)
    {
        $student = Student::find($student_id);

        if ($student) {
            $student->courses()->detach();
            $student->delete();

            return $this->createSuccessResponse("The student with id {$student_id} has been deleted.", 200);
        }

        return $this->createErrorResponse("The student with the id {$student_id} does not exists.", 404);
    }

    public function validateRequest($request)
    {
        $rules = [
            'name' => 'required',
            'phone' => 'required|numeric',
            'address' => 'required',
            'career' => 'required|in:engineering,math,physics',
        ];

        $this->validate($request, $rules);

    }

}
