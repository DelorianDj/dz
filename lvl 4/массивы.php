<?php
$article = [
        'title' => 'Название статьи',
        'text' => 'Текст статьи' ,
        'author' => [
                'author_old' => [
                        'old' => '52',
],
                'first_name' => 'Дима',
                'last_name' => 'Димасик'
        ]
];
?>
<html>
<head>
    <title><?= $article['title'] ?></title>
</head>
<body>
<h1><?= $article['title'] ?></h1>
<p><?= $article['text'] ?></p>
<p><?= $article['author']['first_name'] . ' ' . $article['author']['last_name'] ?></p>
<p><?= $article['author']['author_old']['old']  ?></p>
</body>
</html>
