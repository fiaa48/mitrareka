<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Services\AdminNotificationService;

class ContactMessageController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'company' => ['nullable', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'message' => ['nullable', 'string', 'max:5000'],
        ]);

        $message = ContactMessage::query()->create($data + [
            'source' => 'mira',
        ]);
        AdminNotificationService::notify(['type'=>'mira','title'=>'Pesan baru dari '.$message->name.' melalui Mira IA','body'=>($message->message ?: 'Pengunjung baru mengisi form Mira IA.').' | '.$message->email.' | '.$message->phone,'url'=>'/admin/pesan-masuk']);

        return response()->json([
            'id' => $message->id,
            'status' => 'saved',
        ]);
    }

    public function update(Request $request, ContactMessage $contactMessage): JsonResponse
    {
        $data = $request->validate([
            'message' => ['nullable', 'string', 'max:5000'],
        ]);

        $contactMessage->update($data + [
            'read_at' => null,
        ]);
        AdminNotificationService::notify(['type'=>'mira','title'=>$contactMessage->name.' mengirim pesan baru','body'=>($data['message'] ?: 'Pesan baru melalui Mira IA.'),'url'=>'/admin/pesan-masuk']);

        return response()->json([
            'id' => $contactMessage->id,
            'status' => 'updated',
        ]);
    }
    
}
