<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php
        $name = "Dark Matter";
        $read = true;

        if ($read) {
            $message = "You have read the $name";
        } else {
            $message = "You haven't read the $name";

        }

        $books = [
            "Book Dream",
            "The Langoliers",
            " Hail Mary "
        ];

        $booksWithDetails = [
            [
                "name" => "Book Dream",
                "author" => "Philic K. Dickson",
                "releaseYear" => 2010,
                "PurschaseUrl" => "http://example.com"
            ],
            [
                "name" => "Book Pamin",
                "author" => "Philic K. Pamin",
                "releaseYear" => 2020,
                "PurschaseUrl" => "http://example.com"
            ],
            [
                "name" => "Book Jamen",
                "author" => "Philic K. Karim",
                "releaseYear" => 2013,
                "PurschaseUrl" => "http://example.com"
            ],
            [
                "name" => "Book Karim",
                "author" => "Philic K. Karim",
                "releaseYear" => 2010,
                "PurschaseUrl" => "http://example.com"
            ]
            ];

        $fillterByAuthor = function ($items, $key, $value) {
            $filteredItems = [];
            foreach ($items as $item) {
                if ($item[$key] === $value) {
                    $filteredItems[] = $item;
                }
            }

            return $filteredItems;
            
        };


    
    ?>

        <ul>
            <?php foreach ($fillterByAuthor($booksWithDetails, "releaseYear", 2010) as $book) : ?>
                    <li>
                        <a href="<?= $book["name"] ?>"> by <?= $book["author"] ?></a>
                        
                    </li>
            <?php endforeach; ?>
        </ul>
    

    <p>
        this a fuction to return result.
        <!-- <?=   $fillterByAuthor($booksWithDetails, "Philic K. Karim"); ?> -->
    </p>

</body>
</html>