<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\Student;
use App\Models\Schedule;
use App\Models\Course;
class ApiController extends Controller
{
    public function handleExam(Request $request)
    {
        $loginResponse = Http::asForm()->post('https://quiztoxml.ucas.edu.ps/api/login', [
            'username' => $request->username,
            'password' => $request->password,
        ]);

        if ($loginResponse->body() == "كلمة المررور او اسم المستخدم خطا") {
            return response($loginResponse->body(), 200)->header('Content-Type', 'text/plain');
        }

        $userData = $loginResponse->json();

        $student = Student::updateOrCreate(
            ['student_id' => $userData['student_id'] ?? $request->username],
            [
                'name'  => $userData['name'] ?? 'Student',
                'token' => $userData['token'],
            ]
        );

        $tableResponse = Http::asForm()->post('https://quiztoxml.ucas.edu.ps/api/get-table', [
            'user_id' => $student->student_id,
            'token'   => $student->token,
        ]);

        if ($tableResponse->successful()) {
            $scheduleData = $tableResponse->json();

            foreach ($scheduleData as $item) {
                Course::create([
                    'user_id'      => $student->student_id,
                    'course_name'  => $item['course_name'] ?? ($item['subject_name'] ?? 'N/A'),
                    'day'          => $item['day'] ?? 'N/A',
                    'time'         => $item['time'] ?? 'N/A',
                    'room'         => $item['room'] ?? 'N/A',
                ]);
            }

            return response()->json([
                'status'  => 'success',
                'message' => 'تنم تخزين الطالب والجدول بنجاح',
                'data'    => $scheduleData
            ]);
        }

        return response()->json(['error' => 'فشل جلب الجدول'], 400);
    }
}
