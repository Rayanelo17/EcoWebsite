<?php

namespace App\Http\Controllers;

use App\Models\Fournisseur;
use Illuminate\Http\Request;
use Illuminate\validator;

class FournisseurController extends Controller
{
    public function show(){
        $fournisseurs = Client::all();
        if(sizeof($fournisseurs) == 0 ){
                return response()->json([
                    "error" => true,
                    "message" => "fournisseur introuvable" 
                ],422);
        }

        return response()->json([
            "error" => true,
            "data" => $fournisseurs   
        ]);
    }

    public function find($rs){
        $fournisseurs = Fournisseur::find($rs);
        if( $fournisseurs == NULL){
            return response()->json([
                    "error" => true,
                    "message" => "fournisseur introuvable" 
                ]);
        }
        return response()->json([
            "error" => false,
            "data" => $fournisseurs
        ]);
    }
    
public function store(Request $request){
            $data = $request->validate([
                'adresse' => 'required',
                'ville' => 'required',
                'phone' => 'required|min:13|max:13',
            ]);

            $client = Fournisseur::create($data);
            return response()->json([
                    "error" => false,
                    "data" => $data
            ], 200);
}

public function destroy($cin){
    $fournisseur = Fournisseur::find($cin);
    if(sizeof($fournisseur) == 0){
        return response()->json([
                "error" => true,
                "message" => "fournisseur introuvable" 
            ]);
    }
    $fournisseur->delete();
    return response()->json([
        "error" => false,
        "message" => "successfully deleted"
    ]);
}

    public function update(Request $request, $rs){
         $fournisseur = Fournisseur::find($rs);
         $fournisseur = $request->validator([
            'adresse' => 'required',
            'ville' => 'required',
            'phone' => 'required|min:12|max:13',
        ]);

         $fournisseur->adresse = $request->adresse;
         $fournisseur->ville = $request->ville;
         $fournisseur->phone = $request->adresse;
         $fournisseur->save();
        return response()->json([
            'error' => false,
            'message' => 'successfuly updated' 
        ]);
        }


}
