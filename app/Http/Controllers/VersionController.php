<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Version;
use Illuminate\Http\Request;

class VersionController extends Controller
{
    public function create(Request  $request)
    {
        $document_id = $request->document_id;
        $document = Document::whereId($document_id)->first();
        // dd($request->all());
        $version = Version::where('document_id', $document_id)->first();
        $code = Version::where('document_id', $document_id)->max('code');
        $ext = $request->file('file')->getClientOriginalExtension();
        $filename = $document->designation . '-v' . ($code + 1) . '.' . $ext;
        $store = Version::create([
            'code' => $code + 1,
            'repertoire' => $version->repertoire,
            'file_name' => $filename,
            'message' => $request->designation,
            // 'user_id' => auth()->id(),
            'user_id' => 1,
            'document_id' => $document->id
        ]);
        if ($store) {
            $fichier = $request->file->storeAs($version->repertoire, $filename, 'public');

            return redirect()->route('documents',$document_id);
        }
    }
}
