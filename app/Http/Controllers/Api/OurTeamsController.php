<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\OurTeam;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class OurTeamsController extends Controller
{
    use ApiResponse;

    public function ourTeams(Request $request)
    {
        $item = $request->item ?? 20;

        $data = OurTeam::where('status', 'active')->latest()->paginate($item);

        if ($data->isEmpty()) {
            return $this->error([], 'Teams not found', 200);
        }

        return $this->success($data, 'Teams fetch Successful!', 200);
    }

    public function ourTeam($id)
    {
        $data = OurTeam::where('id', $id)->where('status', 'active')->first();

        if ($data == null) {
            return $this->error([], 'Team not found', 200);
        }

        return $this->success($data, 'Team fetch Successful!', 200);
    }
}
