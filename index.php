<?php

// Load .env
$envFile = __DIR__ . '/.env';
if (file_exists($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (str_starts_with(trim($line), '#')) continue;
        if (strpos($line, '=') !== false) {
            [$key, $value] = explode('=', $line, 2);
            $_ENV[trim($key)] = trim($value);
        }
    }
}

$dbHost = $_ENV['DB_HOST'] ?? 'localhost';
$dbName = $_ENV['DB_NAME'] ?? 'mpass';
$dbUser = $_ENV['DB_USER'] ?? 'root';
$dbPass = $_ENV['DB_PASS'] ?? '';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo = new PDO("mysql:host=$dbHost;dbname=$dbName;charset=utf8mb4", $dbUser, $dbPass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]);

        $stmt = $pdo->prepare("INSERT INTO movies
            (name, release_year, size, file_path_ext, file_path_int, poster_file,
             video_codec, audio_codec, runtime, language, genre,
             imdb_link, tvdb_link, tmdb_link, mdblist_link, trakt_link, rt_link, description)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

        $stmt->execute([
            $_POST['name'] ?? '',
            $_POST['release_year'] ?? '',
            $_POST['size'] ?? '',
            $_POST['file_path_ext'] ?? '',
            $_POST['file_path_int'] ?? '',
            $_POST['poster_file'] ?? '',
            $_POST['video_codec'] ?? '',
            $_POST['audio_codec'] ?? '',
            $_POST['runtime'] ?? '',
            $_POST['language'] ?? '',
            $_POST['genre'] ?? '',
            $_POST['imdb_link'] ?? '',
            $_POST['tvdb_link'] ?? '',
            $_POST['tmdb_link'] ?? '',
            $_POST['mdblist_link'] ?? '',
            $_POST['trakt_link'] ?? '',
            $_POST['rt_link'] ?? '',
            $_POST['description'] ?? ''
        ]);

        $message = 'Record saved successfully.';
    } catch (PDOException $e) {
        $message = 'Error: ' . htmlspecialchars($e->getMessage());
    }
}

$fields = [
    ['name',          'Name',            250],
    ['release_year',  'Release',          25],
    ['size',          'File Size',        15],
    ['file_path_ext', 'Ext Path',        250],
    ['file_path_int', 'Int Path',        250],
    ['poster_file',   'Poster Name',     150],
    ['video_codec',   'Video',            25],
    ['audio_codec',   'Audio',            25],
    ['runtime',       'Runtime',          10],
    ['language',      'Language',         25],
    ['genre',         'Genre',            50],
    ['imdb_link',     'IMDB',            250],
    ['tvdb_link',     'TVDB',            250],
    ['tmdb_link',     'TMDB',            250],
    ['mdblist_link',  'MDBList',         250],
    ['trakt_link',    'Trakt',           250],
    ['rt_link',       'RottenTomatoes',  250],
    ['description',   'Description',     250],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movie Pass</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            background-color: #000;
            color: #fff;
            font-family: monospace;
            font-size: 14px;
            padding: 20px;
        }
        .message {
            color: #0f0;
            margin-bottom: 15px;
            text-align: center;
        }
        .message.error { color: #f00; }
        table {
            border-collapse: collapse;
            margin: 0 auto;
        }
        td {
            padding: 3px 5px;
        }
        td.label {
            text-align: right;
            padding-right: 8px;
            white-space: nowrap;
        }
        input[type="text"] {
            background-color: #000;
            color: #fff;
            border: 1px solid #fff;
            padding: 2px 4px;
            font-family: monospace;
            font-size: 13px;
        }
        .btn-row {
            text-align: center;
            margin-top: 25px;
        }
        button {
            background-color: #333;
            color: #fff;
            border: 1px solid #888;
            padding: 5px 30px;
            font-family: monospace;
            font-size: 14px;
            cursor: pointer;
        }
        textarea {
            background-color: #000;
            color: #fff;
            border: 1px solid #fff;
            padding: 2px 4px;
            font-family: monospace;
            font-size: 13px;
            resize: vertical;
        }
        button:hover { background-color: #555; }
    </style>
</head>
<body>

<?php if ($message): ?>
    <p class="message <?= str_starts_with($message, 'Error') ? 'error' : '' ?>"><?= htmlspecialchars($message) ?></p>
<?php endif; ?>

<form method="POST" action="">
    <table>
        <?php foreach ($fields as [$fieldName, $label, $maxLen]):
            $size = match(true) {
                $maxLen >= 250 => 50,
                $maxLen >= 50  => 30,
                $maxLen >= 25  => 18,
                $maxLen >= 15  => 12,
                default        => 10,
            };
        ?>
        <tr>
            <td class="label"><?= $label ?></td>
            <td><?php if ($fieldName === 'description'): ?>
                <textarea name="<?= $fieldName ?>" cols="<?= $size ?>" rows="4" maxlength="<?= $maxLen ?>"></textarea>
            <?php else: ?>
                <input type="text" name="<?= $fieldName ?>" maxlength="<?= $maxLen ?>" size="<?= $size ?>">
            <?php endif; ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <div class="btn-row">
        <button type="submit">Save</button>
    </div>
</form>

</body>
</html>
