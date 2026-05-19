<?php
namespace App\Http\Controllers;
use App\Models\Artist;
use Illuminate\Http\Request;

class ArtistController extends Controller
{
    public function index()
    {
        // Mengambil data artist beserta album dan lagu di dalamnya
        $artists = Artist::with('albums.songs')->get();

        // Mengirim data dalam format JSON
        return response()->json([
            'status' => 'success',
            'data' => $artists
        ]);
    }
}