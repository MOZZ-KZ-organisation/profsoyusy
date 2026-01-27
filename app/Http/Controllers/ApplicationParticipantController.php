<?php

namespace App\Http\Controllers;

use App\Models\ApplicationParticipant;
use Illuminate\Http\Request;
use TCG\Voyager\Http\Controllers\VoyagerBaseController;

class ApplicationParticipantController extends VoyagerBaseController
{
    public function index(Request $request)
    {
        $response = parent::index($request);
        $touristSpotApplicationId = $request->get('tourist_spot_application_id');
        if (!$touristSpotApplicationId) {
            return redirect()->back()->with([
                'message' => 'tourist_spot_application_id не указан.',
                'alert-type' => 'error',
            ]);
        }
        $participants = ApplicationParticipant::where('tourist_spot_application_id', $touristSpotApplicationId)->get();
        $response->with('dataTypeContent', $participants);
        return $response;
    }
	
	public function massDelete(Request $request)
	{
		$ids = explode(',', $request->input('ids'));
        $touristSpotApplicationId = $request->input('tourist_spot_application_id');
		ApplicationParticipant::whereIn('id', $ids)->delete();
		return redirect()->route('voyager.application-participants.index', ['tourist_spot_application_id' => $touristSpotApplicationId])->with([
			'message' => 'Участники успешно удалены.',
			'alert-type' => 'success',
		]);
	}
}
