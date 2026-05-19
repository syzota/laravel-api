<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Spotify Style Music Catalog</title>
    <style>
        /* Reset & Base Styles */
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Circular', Arial, sans-serif;
            background-color: #121212;
            color: #ffffff;
            padding: 40px;
        }

        h1 { margin-bottom: 30px; font-size: 2rem; }

        /* Container Grid */
        .catalog-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
        }

        /* Artist Card (Album Card style) */
        .artist-card {
            background: #181818;
            padding: 20px;
            border-radius: 8px;
            transition: background 0.3s ease;
        }
        .artist-card:hover { background: #282828; }

        h2 { font-size: 1.2rem; margin-bottom: 15px; color: #1DB954; } /* Spotify Green */

        /* Album Styles */
        .album-section { margin-top: 15px; }
        h3 { font-size: 1rem; color: #b3b3b3; margin-top: 10px; border-bottom: 1px solid #333; padding-bottom: 5px; }

        /* Song List */
        .song-list { list-style: none; margin-top: 10px; }
        .song-list li {
            padding: 8px 0;
            font-size: 0.9rem;
            color: #ccc;
            border-bottom: 1px solid #282828;
        }
        .song-list li:before { content: "▶ "; color: #1DB954; }

        i { color: #555; font-size: 0.8rem; }
    </style>
</head>
<body>

    <h1>Katalog Musik</h1>

    <div class="catalog-container">
        @foreach ($artists as $artist)
            <div class="artist-card">
                <h2>{{ $artist->artist_name }}</h2>

                @if($artist->albums->count() > 0)
                    <div class="album-section">
                        @foreach ($artist->albums as $album)
                            <h3>💿 {{ $album->album_title }}</h3>

                            @if($album->songs->count() > 0)
                                <ul class="song-list">
                                    @foreach ($album->songs as $song)
                                        <li>{{ $song->song_title }}</li>
                                    @endforeach
                                </ul>
                            @else
                                <p><i>Belum ada lagu.</i></p>
                            @endif
                        @endforeach
                    </div>
                @else
                    <p><i>Tidak ada album.</i></p>
                @endif
            </div>
        @endforeach
    </div>

</body>
</html>