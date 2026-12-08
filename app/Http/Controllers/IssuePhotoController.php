<?php

namespace App\Http\Controllers;

use App\Models\Issue;
use App\Models\IssuePhoto;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class IssuePhotoController extends Controller
{
    public function __invoke(Issue $issue, IssuePhoto $photo): BinaryFileResponse
    {
        abort_unless($photo->issue_id === $issue->id, 404);
        request()->user()->can('view', $issue) || abort(403);

        return response()->file(Storage::disk('local')->path($photo->path));
    }
}
