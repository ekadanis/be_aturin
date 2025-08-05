<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Alarm;
use App\Traits\HttpResponse;
use Illuminate\Http\Request;
use ILluminate\Database\Eloquent\ModelNotFoundException;
use Exception;

class AlarmController extends Controller
{
    use HttpResponse;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return $this->success(Alarm::all());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'alarm_date_time' => 'required|date',
            'is_alarm_enabled' => 'required|boolean',
        ]);

        try{
            $alarm = Alarm::create($request->only('alarm_date_time', 'is_alarm_enabled'));
            return $this->success($alarm, 'Berhasil membuat alarm');
        }catch(Exception $e){
            return $this->error('Gagal membuat alarm', 500, ['exception' => $e->getMessage()]);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $slug)
    {
        try{
            $alarm = Alarm::where('slug', $slug)->firstOrFail();
            return $this->success($alarm, 'Berhasil menampilkan alarm');
        }catch(Exception $e){
            return $this->error('Gagal menampilkan alarm', 404);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $slug)
    {
        try{
            $alarm = Alarm::where('slug', $slug)->firstOrFail();

            $request->validate([
                'alarm_date_time' => 'sometimes|date',
                'is_alarm_enabled' => 'sometimes|boolean',
            ]);

            $alarm->update($request->only('alarm_date_time', 'is_alarm_enabled'));

            return $this->success($alarm, 'Berhasil memperbarui alarm');
        }catch(Exception $e){
            return $this->error('Gagal  memperbarui alarm', 500, ['exception' => $e->getMessage()]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $slug)
    {
        try{
            $alarm = Alarm::where('slug', $slug)->firstOrFail();
            $alarm->delete();

            return $this->success(null, 'Berhasil menghapus alarm');
        }catch(Exception $e){
            return $this->error('Gagal menghapus alarm', 500, ['exception' => $e->getMessage()]);
        }
    }
}
