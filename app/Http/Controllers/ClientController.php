<?php

namespace App\Http\Controllers;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\validator;

class ClientController extends Controller
{
    public function show(){
        $clients = Client::all();
        if(sizeof($clients) == 0 ){
                return response()->json([
                    "error" => true,
                    "message" => "client introuvable" 
                ],422);
        }

        return response()->json([
            "error" => true,
            "data" => $clients   
        ]);
    }

    public function find($cin){
        $client = Client::find($cin);
        if( $client == NULL){
            return response()->json([
                    "error" => true,
                    "message" => "client introuvable" 
                ]);
        }
        return response()->json([
            "error" => false,
            "data" => $client
        ]);
    }
    
public function store(Request $request)
    {
      
            $data = $request->validate([
                'nom' => 'required',
                'prenom' => 'required',
                'dateNaissance' => ['required', 'date'],
                'phone' => ['required', 'phone'],
                'email' => ['required', 'email'],
                'adresse' => 'required'
            ]);
            
            /*
            $data = [
                'cin' => $request->cin,
                'nom' => $request->nom,
                'prenom' => $request->prenom,
                'dateNaissance' => $request->date,
                'phone' => $request->phone,
                'email' => $request->email,
                'adresse' => $request->adresse
            ];*/

            $client = Client::create($data);
            return response()->json([
                    "error" => false,
                    "data" => $data
            ], 200);

 }

public function destroy($cin){
    $client = Client::find($cin);
    if(sizeof($client) == 0){
        return response()->json([
                "error" => true,
                "message" => "client introuvable" 
            ]);
    }
    $client->delete();
    return response()->json([
        "error" => false,
        "message" => "successfully deleted"
    ]);
}

    public function update(Request $request){
         $client = Client::find($request->cin); 
         $client->nom = $request->nom;
         $client->prenom = $request->prenom;
         $client->dateNaissance = $request->date;
         $client->phone = $request->phone;
         $client->email = $request->email;
         $client->adresse = $request->adresse;
         $client->save();
         return response()->json([
            "error" => false,
            "message" => "successfully updated"
        ]);
          }
}
