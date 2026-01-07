<?php
namespace App\Http\Controllers;
use App\Models\Article;
use App\Models\Fournisseur;
use Illuminate\Http\Request;
use Illuminate\validator;

class ArticlesController extends Controller
{
    public function index($fournisseur){
        $articles = Article::where('fournisseur', $fournisseur)->get();
            if(sizeof($articles) == 0){
                return response()->json([
                    "error" => true,
                    "message" => "pas d'articles"
                ]);
            }
        return response()->json([
            "error" => false,
            "data" => $articles
        ]);
    }
    public function store(Request $request){
        $fournisseur = Fournisseur::find($request->fournisseur);        
        
        if($fournisseur == null ){
             return response()->json([
                "error" => true,
                "message" => "fournisseur introuvable"
             ]);
        }

        $data = $request->validate([
             'description' => 'required',
             'prixFournisseur' => 'required',
             'Qtedispo' => 'required',
             'fournisseur' => 'required'
        ]);
        
        if($request->hasFile('photo')){
            $data['photo'] = $request->file('photo')->store('images','public');
        }
        Article::create($data);
        return response()->json([
            'error' => false,
            'message' => "successfuly added"
        ]);
    }
}
