<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\validator;
use App\Models\Article;
use App\Models\Achate;
use App\Models\Panier;

class PaniersController extends Controller
{

    public function index($achat, $article){
        $achatData = Achate::find($achat);
        $articleData = Article::find($article);
        if($achat == null || $article == null){
            return response()->json([
                "error" => true,
                "message" => "Achate ou Article pas exists"
            ]);
        }
 
        $paniers = Panier::where('achat', $achatData->Nligne)->where('article',$articleData->reference)
                            ->orderBy('Qte', 'asc')
                            ->get();
        if(sizeof($paniers) == 0){
            return response()->json([
                "error" => true,
                "message" => "pas de panier"
            ]);
        }

        return response()->json([
            "error" => false,
            "data" => $paniers
        ]);
    }

    public function store(Request $request){
        $achat = Achate::find($request->achat);
        $article = Article::find($request->article);
        if($achat == null || $article == null){
            return response()->json([
                "error" => true,
                "message" => "Achate ou Article pas exists"
            ]);
        }
     
        $data = $request->validate([
            'article' => 'required',
            'qte' => 'required',
            'prix' => 'required',
            'achat'=> 'required'
        ]);
        
        Panier::create($data);
        
        return response()->json([
            "error" => true,
            "message" => "panier ajouter avec success"
        ]);

    }

    public function update(Request $request, $id){
        $panier = Panier::find($id);
        $achat = Achate::find($panier->achat);
        $article = Article::find($panier->article);

        if($achat == null || $article == null){
            return response()->json([
                "error" => true,
                "message" => "Achate ou Article pas exists"
            ]);
        }
        $panier = $request->validate([
                    'article' => 'required',
                    'qte' => 'required',
                    'prix' => 'required',
                    'achat'=> 'required'
                ]);
        $panier->article = $request->article;
        $panier->Qte = $request->qte;
        $panier->prix = $request->prix;
        $panier->achat = $request->achat;
        $panier->save();
        return response()->json([
            "error" => false,
            "data" => $panier
        ]);
    }

    public function destroy($id){
        $paniers = Panier::find($id);
        if(sizeof($paniers) == 0){
            return response()->json([
                    "error" => true,
                    "message" => "paniers introuvable" 
                ]);
        }
        $paniers->delete();
        return response()->json([
            "error" => false,
            "message" => "successfully deleted"
        ]);
    }

    public function showByAchat(){
        // $panier = Panier::where('Qte', '<=', '145' )->get();
        /*
           $panier = Panier::groupBy('achat')
                        ->selectRaw('sum(prix * Qte) as total_achat')
                        ->get();
        */
        
        $panier = Panier::join('articles', 'articles.reference', '=', 'paniers.article')
                          ->select('paniers.article', 'description', 'fournisseur', 'prix' , 'Qte')
                          ->get();
       
        if(sizeof($panier) == null){
            return response()->json([
                    "error" => true,
                    "message" => "pas des panier en l'achat numero" 
            ], 401);    
        }

        return response()->json([
            "error" => false,
            "data" => $panier
        ]);
    
    }

}
