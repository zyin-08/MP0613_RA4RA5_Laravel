<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FilmController extends Controller
{

    /**
     * Read films from storage
     */
    public static function readFilms(): array {
        $films = Storage::json('/public/films.json');
        return $films;
    }
    /**
     * List all films
     */
    public function listFilms()
    {
        $films = FilmController::readFilms();

        return view('films.list', ["films" => $films, "title" => "Listado de todas las pelis"]);
    }
    /**
     * List films older than input year 
     * if year is not infomed 2000 year will be used as criteria
     */
    public function listOldFilms($year = null)
    {        
        $old_films = [];
        if (is_null($year))
        $year = 2000;
    
        $title = "Listado de Pelis Antiguas (Antes de $year)";    
        $films = FilmController::readFilms();

        foreach ($films as $film) {
        //foreach ($this->datasource as $film) {
            if ($film['year'] < $year)
                $old_films[] = $film;
        }
        return view('films.list', ["films" => $old_films, "title" => $title]);
    }
    /**
     * List films younger than input year
     * if year is not infomed 2000 year will be used as criteria
     */
    public function listNewFilms($year = null)
    {
        $new_films = [];
        if (is_null($year))
            $year = 2000;

        $title = "Listado de Pelis Nuevas (Después de $year)";
        $films = FilmController::readFilms();

        foreach ($films as $film) {
            if ($film['year'] >= $year)
                $new_films[] = $film;
        }
        return view('films.list', ["films" => $new_films, "title" => $title]);
    }
    /**
     * List films filtered by year
     * if year is not informed all films will be listed
     */
    public function listFilmsByYear($year = null)
    {
        $films_filtered = [];
        $films = FilmController::readFilms();

        if (is_null($year))
            return view('films.list', ["films" => $films, "title" => "Listado de todas las pelis"]);

        foreach ($films as $film) {
            if ($film['year'] == $year)
                $films_filtered[] = $film;
        }
        return view('films.list', ["films" => $films_filtered, "title" => "Listado de pelis del año $year"]);
    }
    /**
     * List films filtered by genre
     * if genre is not informed all films will be listed
     */
    public function listFilmsByGenre($genre = null)
    {
        $films_filtered = [];
        $films = FilmController::readFilms();

        if (is_null($genre))
            return view('films.list', ["films" => $films, "title" => "Listado de todas las pelis"]);

        foreach ($films as $film) {
            if (strtolower($film['genre']) == strtolower($genre))
                $films_filtered[] = $film;
        }
        return view('films.list', ["films" => $films_filtered, "title" => "Listado de pelis de categoría $genre"]);
    }
    /**
     * List all films sorted by year descending
     */
    public function sortFilms()
    {
        $films = FilmController::readFilms();

        usort($films, function ($a, $b) {
            return $b['year'] <=> $a['year'];
        });

        return view('films.list', ["films" => $films, "title" => "Listado de todas las pelis ordenadas por año"]);
    }
    /**
     * Count total number of films
     */
    public function countFilms()
    {
        $films = FilmController::readFilms();

        return view('films.counter', ["count" => count($films), "title" => "Número total de pelis"]);
    }
    /**
     * Check if a film name is already in films.json
     * returns true if it exists, false if it does not exist
     */
    public function isFilm($name): bool
    {
        $films = FilmController::readFilms();

        foreach ($films as $film) {
            if (strtolower($film['name']) == strtolower($name))
                return true;
        }
        return false;
    }
    /**
     * Create a new film from the form and save it in films.json
     * if the film already exists go to homepage showing the error
     */
    public function createFilm(Request $request)
    {
        if ($this->isFilm($request->input('name')))
            return redirect('/')->with('error', 'La película ya existe');

        $films = FilmController::readFilms();

        $films[] = [
            "name" => $request->input('name'),
            "year" => (int) $request->input('year'),
            "genre" => $request->input('genre'),
            "country" => $request->input('country'),
            "duration" => (int) $request->input('duration'),
            "img_url" => $request->input('img_url')
        ];

        Storage::put('/public/films.json', json_encode($films, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));

        return $this->listFilms();
    }
}
