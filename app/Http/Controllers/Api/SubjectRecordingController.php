<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Subject;
use Illuminate\Http\Request;

class SubjectRecordingController extends Controller
{
    public function bySubject($subjectId)
    {
        $recordings = Subject::findOrFail($subjectId)
            ->recordings()
            ->select('vod_name', 'recorded_at')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $recordings
        ]);
    }
}
