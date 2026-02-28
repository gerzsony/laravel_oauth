<?php namespace App\Http\Controllers;

use App\Teacher;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    public function index()
    {
        $data = Teacher::all();
        return $this->createSuccessResponse($data, 200);
    }

    public function show($id)
    {
        $data = Teacher::find($id);
        if ($data) {
            return $this->createSuccessResponse($data, 200);
        }

        return $this->createErrorResponse("The teacher with id {$id} does not exists", 404);
    }

    public function store(Request $request)
    {
        $this->validateRequest($request);
        $data = Teacher::create($request->all());
        return $this->createSuccessResponse("The teacher with id {$data->id} has been created.", 201);
    }

    public function update(Request $request, $id)
    {
        $data = Teacher::find($id);

        if ($data) {
            $this->validateRequest($request);

            $data->name = $request->get('name');
            $data->phone = $request->get('phone');
            $data->address = $request->get('address');
            $data->profession = $request->get('profession');

            $data->save();
            return $this->createSuccessResponse("The teacher with id {$data->id} has been updated.", 200);
        }

        return $this->createErrorResponse('The student does not exists', 404);
    }

    public function destroy($teacher_id)
    {
        $teacher = Teacher::find($teacher_id);

        if ($teacher) {

            //var_dump($teacher);

            $courses = $teacher->courses;

            if (sizeof($courses) > 0) {
                return $this->createErrorResponse("You cannot remove teacher with active courses.", 409);
            }
            $teacher->delete();

            return $this->createSuccessResponse("The teacher with id {$teacher_id} has been deleted.", 200);
        }

        return $this->createErrorResponse("The teacher with the id {$teacher_id} does not exists.", 404);
    }

    public function validateRequest($request)
    {
        $rules =
            [
            'name' => 'required',
            'phone' => 'required|numeric',
            'address' => 'required',
            'profession' => 'required|in:engineering,math,physics',
        ];
        $this->validate($request, $rules);
    }

}
