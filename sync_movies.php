<?php
require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/db.php';

use Algolia\AlgoliaSearch\Api\SearchClient;

$ALGOLIA_APP_ID = '42XZDFXTK0';
$ALGOLIA_API_KEY = 'b351b5337f49c0ebd5f1f627d6645343';
$ALGOLIA_INDEX_NAME = 'Movies';

$client = SearchClient::create($ALGOLIA_APP_ID, $ALGOLIA_API_KEY);

try {
    $client->setSettings($ALGOLIA_INDEX_NAME, [
        'attributesForFaceting' => [
            'searchable(genres)',
            'release_date',
        ],
    ]);

    $stmt = $pdo->query('SELECT * FROM moviedb');
    $movies = [];

    while ($row = $stmt->fetch()) {
        $genres = [];
        if (isset($row['genres']) && $row['genres'] !== null) {
            $genres = is_array($row['genres']) ? $row['genres'] : array_filter(array_map('trim', explode(',', $row['genres'])));
        } elseif (isset($row['genre'])) {
            $genres = array_filter(array_map('trim', explode(',', $row['genre'])));
        }

        $releaseDate = null;
        if (!empty($row['release_date'])) {
            $releaseDate = $row['release_date'];
        } elseif (!empty($row['release_year'])) {
            $releaseDate = sprintf('%04d-01-01', (int)$row['release_year']);
        }

        $movies[] = [
            'objectID'     => isset($row['objectID']) ? $row['objectID'] : $row['id'],
            'title'        => $row['title'] ?? '',
            'overview'     => $row['overview'] ?? $row['description'] ?? '',
            'release_date' => $releaseDate,
            'genres'       => $genres,
            'genre'        => $row['genre'] ?? null,
            'poster_path'  => $row['poster_path'] ?? $row['poster_url'] ?? '',
            'vote_average' => isset($row['vote_average']) ? (float)$row['vote_average'] : (isset($row['rating']) ? (float)$row['rating'] : null),
            'url'          => $row['url'] ?? '',
        ];
    }

    if (empty($movies)) {
        echo "No movies found to sync.\n";
        exit;
    }

    $response = $client->saveObjects($ALGOLIA_INDEX_NAME, $movies, true);
    echo "Successfully synced " . count($movies) . " movies to Algolia.\n";
} catch (Exception $e) {
    exit('Sync failed: ' . $e->getMessage());
}
