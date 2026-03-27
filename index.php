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
            (tvdb_id, file_path_ext, file_path_int, folder_name, file_name, size,
             video_codec, audio_codec, imdb_url, tvdb_url, tmdb_url, mdblist_url, trakt_url, rt_url)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

        $stmt->execute([
            $_POST['tvdb_id'] ?? 0,
            $_POST['file_path_ext'] ?? '',
            $_POST['file_path_int'] ?? '',
            $_POST['folder_name'] ?? '',
            $_POST['file_name'] ?? '',
            $_POST['size'] ?? '',
            $_POST['video_codec'] ?? '',
            $_POST['audio_codec'] ?? '',
            $_POST['imdb_url'] ?? '',
            $_POST['tvdb_url'] ?? '',
            $_POST['tmdb_url'] ?? '',
            $_POST['mdblist_url'] ?? '',
            $_POST['trakt_url'] ?? '',
            $_POST['rt_url'] ?? ''
        ]);

        $message = 'Record saved successfully.';
    } catch (PDOException $e) {
        $message = 'Error: ' . htmlspecialchars($e->getMessage());
    }
}

$fields = [
    ['tvdb_id',       'TVDB ID',       10],
    ['file_path_ext', 'Ext Path',     150],
    ['file_path_int', 'Int Path',     150],
    ['folder_name',   'Folder Name',  150],
    ['file_name',     'File Name',    150],
    ['size',          'File Size',     15],
    ['video_codec',   'Video Codec',   25],
    ['audio_codec',   'Audio Codec',   25],
    ['imdb_url',      'IMDB URL',     250],
    ['tvdb_url',      'TVDB URL',     250],
    ['tmdb_url',      'TMDB URL',     250],
    ['mdblist_url',   'MDBList URL',  250],
    ['trakt_url',     'Trakt URL',    250],
    ['rt_url',        'RT URL',       250],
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
                $maxLen >= 150 => 35,
                $maxLen >= 25  => 18,
                $maxLen >= 15  => 12,
                default        => 10,
            };
        ?>
        <tr>
            <td class="label"><?= $label ?></td>
            <td><input type="text" name="<?= $fieldName ?>" maxlength="<?= $maxLen ?>" size="<?= $size ?>"></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <div class="btn-row">
        <button type="submit">Submit</button>
    </div>
</form>

</body>
</html>
