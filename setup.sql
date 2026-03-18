CREATE DATABASE IF NOT EXISTS mpass CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE mpass;

CREATE TABLE IF NOT EXISTS movies (
    mid           INT UNSIGNED  NOT NULL AUTO_INCREMENT PRIMARY KEY,
    name          VARCHAR(250)  NOT NULL,
    release_year  VARCHAR(25)   NOT NULL,
    size          VARCHAR(15)   NOT NULL,
    file_path_ext VARCHAR(250)  NOT NULL,
    file_path_int VARCHAR(250)  NOT NULL,
    poster_file   VARCHAR(150)  NOT NULL,
    video_codec   VARCHAR(25)   NOT NULL,
    audio_codec   VARCHAR(25)   NOT NULL,
    runtime       VARCHAR(10)   NOT NULL,
    language      VARCHAR(25)   NOT NULL,
    genre         VARCHAR(50)   NOT NULL,
    imdb_link     VARCHAR(250)  NOT NULL,
    tvdb_link     VARCHAR(250)  NOT NULL,
    tmdb_link     VARCHAR(250)  NOT NULL,
    mdblist_link  VARCHAR(250)  NOT NULL,
    trakt_link    VARCHAR(250)  NOT NULL,
    rt_link       VARCHAR(250)  NOT NULL,
    description   VARCHAR(250)  NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
