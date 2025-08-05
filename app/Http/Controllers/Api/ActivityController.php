<?php

namespace App\Http\Controllers\Api;


use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Traits\HttpResponse;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Notifications\Action;
use Illuminate\Support\Facades\Auth;
use Exception;

class ActivityController extends Controller
{
    use HttpResponse;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $activities = Activity::where('user_id', Auth::id())->get();
        return $this->success($activities);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
                'activity_title' => 'required|string|max:20',
                'activity_date' => 'required|date',
                'activity_start_time' => 'required|date_format:H:i',
                'activity_complete_time' => 'required|date_format:H:i',
                'activity_category' => 'required|in:akademik,hiburan,pekerjaan,olahraga,sosial,spiritual,pribadi,istirahat',
                'alarm_id' => 'nullable|exists:alarms,id',
            ]);

        try {
            $activity = Activity::create(array_merge($validated, [
                'user_id' => Auth::id()
            ]));
            return $this->success($activity, 'Berhasil membuat aktivitas');
        }catch(Exception $e){
            return $this->error('Gagal membuat activitas', 500,  ['exception' => $e->getMessage()]);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($slug)
    {
        $activity = Activity::where('slug', $slug)->where('user_id', Auth::id())->firstOrFail();
        return $this->success($activity);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $slug)
    {
        try{
            $activity = Activity::where('slug', $slug)->where('user_id', Auth::id())->firstOrFail();

            $validated = $request->validate([
                'activity_title' => 'sometimes|string|max:20',
                'activity_date' => 'sometimes|date',
                'activity_start_time' => 'sometimes|date_format:H:i',
                'activity_complete_time' => 'sometimes|date_format:H:i',
                'activity_category' => 'sometimes|in:akademik,hiburan,pekerjaan,olahraga,sosial,spiritual,pribadi,istirahat',
                'alarm_id' => 'sometimes|nullable|exists:alarms,id',
            ]);

            $activity->update($validated);
            return $this->success($activity, 'Berhasil memperbarui aktivitas');
        }catch(\Exception $e){
            return $this->error('Gagal meng-update Aktivitas', 500, ['exception' => $e->getMessage()]);
        }

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($slug)
    {
        try{
            $activity = Activity::where('slug', $slug)->where('user_id', Auth::id())->firstOrFail();
            $activity->delete();
            return $this->success(null, 'Berhasil menghapus aktivitas');
        }catch(\Exception $e){
            return $this->error('Gagal menghapus Aktivitas', 500, ['exception' => $e->getMessage()]);
        }

    }

    public function getActivityToday(){
        $today = Carbon::today()->toDateString();

        try{
            $activities = Activity::where('user_id', Auth::id())
            ->where('activity_date', $today)
            ->get();

            return $this->success($activities, 'Berhasil menampilkan aktivitas');
        }catch(\Exception $e){
            return $this->error('Gagal menampilkan aktivitas', 500, ['exception' => $e->getMessage()]);
        }
    }
}
