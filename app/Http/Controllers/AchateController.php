<?php

namespace App\Http\Controllers;
use App\Models\Achate;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\validator;

class AchateController extends Controller
{
    //
    public function index($cin){
        $achates = Achate::where('client', $cin)->get();
        if(sizeof($achates) == 0){
            return response()->json([
                "error" => true,
                "message" => "pas d'achat"
            ]);
        }
        return response()->json([
            "error" => false,
            "data" => $achates
        ]);
    }


    public function store(Request $request){
        $client = Client::find($request->client);
            if($client == null){
                return response()->json([
                    'error' => true,
                    'message' => 'client pas exists'
                ]);
            }
           $data = [
            'datachat' => $request->date,
            'client' => $request->client
           ];
           Achate::create($data);
           return response()->json([
            'error' => false,
            'message' => 'ajouter avec success'
           ]);
    }

    public function update(Request $request, $Nligne){
        $client = Client::find($request->client);
        if($client == null){
           return response()->json([
                'error' => true,
                'message' => 'client pas exists'
            ]);
        }
        $achate = Achate::find($Nligne);
        $achate->datachat = $request->date;
        $achate->client = $request->client;
        $achate->save();
        return response()->json([
            "error" => false,
            "message" => "modifier avec success"
        ]);
    }

    public function destroy($Nligne){
        $achate = Achate::find($Nligne);
        if($achate == null){
            return response()->json([
                "error" => true,
                "message" => "pas d'achat"
            ]);
        }
        $achate->delete();
        return response()->json([
            "error" => false,
            "message" => "supprimmer avec success"
        ]);
    }
}
