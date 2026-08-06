<?php
namespace App\Http\Controllers;
use App\Models\AdminNotification;
use App\Models\AdminProfile;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
class AdminNotificationController extends Controller {
    public function index(): JsonResponse { $admin=AdminProfile::current(); $items=AdminNotification::query()->where('admin_profile_id',$admin->id)->latest()->limit(15)->get(); return response()->json(['unread_count'=>$items->whereNull('read_at')->count(),'sound_enabled'=>(bool)$admin->notification_sound_enabled,'notifications'=>$items->map(fn($n)=>['id'=>$n->id,'title'=>$n->title,'body'=>$n->body,'url'=>$n->url,'time'=>$n->created_at->diffForHumans(),'read'=>(bool)$n->read_at])]); }
    public function read(Request $request, AdminNotification $notification): JsonResponse { abort_unless($notification->admin_profile_id===AdminProfile::current()->id,403); $notification->update(['read_at'=>now()]); return response()->json(['status'=>'ok']); }
    public function readAll(): JsonResponse { AdminNotification::where('admin_profile_id',AdminProfile::current()->id)->whereNull('read_at')->update(['read_at'=>now()]); return response()->json(['status'=>'ok']); }
}
