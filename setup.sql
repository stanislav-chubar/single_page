CREATE DATABASE IF NOT EXISTS mpass CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE mpass;

CREATE TABLE IF NOT EXISTS movies (
    mid           INT UNSIGNED   NOT NULL AUTO_INCREMENT PRIMARY KEY,
    tvdb_id       INT            NOT NULL,
    tvdb_slug     VARCHAR(150)   NOT NULL,
    imdb_id       VARCHAR(25)    NOT NULL,
    name          VARCHAR(250)   NOT NULL,
    year          INT            NULL,
    size          VARCHAR(15)    NOT NULL,
    file_path_ext VARCHAR(150)   NOT NULL,
    file_path_int VARCHAR(150)   NOT NULL,
    folder_name   VARCHAR(150)   NOT NULL,
    file_name     VARCHAR(150)   NOT NULL,
    poster_file   VARCHAR(150)   NOT NULL,
    video_codec   VARCHAR(25)    NOT NULL,
    audio_codec   VARCHAR(25)    NOT NULL,
    runtime       INT            NULL,
    language      VARCHAR(10)    NOT NULL,
    country       VARCHAR(10)    NOT NULL,
    genres        VARCHAR(150)   NULL,
    status        VARCHAR(25)    NOT NULL,
    score         DECIMAL(10,0)  NULL,
    box_office    VARCHAR(25)    NOT NULL,
    trailer_url   VARCHAR(250)   NOT NULL,
    imdb_url      VARCHAR(250)   NOT NULL,
    tvdb_url      VARCHAR(250)   NOT NULL,
    tmdb_url      VARCHAR(250)   NOT NULL,
    mdblist_url   VARCHAR(250)   NOT NULL,
    trakt_url     VARCHAR(250)   NOT NULL,
    rt_url        VARCHAR(250)   NOT NULL,
    overview      TEXT           NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
