<?php
/*
    Exercise 3: Directory Intelligence
- Uses pathinfo() to extract and print the extension of a file named config.php.
- Uses disk_free_space() to display the available space on the current drive in Gigabytes.
- Checks if a file exists before attempting to open it to prevent fatal errors.
*/

// PathInfo:
    $filename = "config.php";
    echo pathinfo($filename, PATHINFO_EXTENSION);


// Available Space:
    $freespaceGB = disk_free_space(".") / (1024 * 1024 * 1024);
    echo $freespaceGB . "GB freespace";

// prevent fatal errors:
    if(file_exists($filename)) {
        $file = fopen($filename, "r");
        fclose($file);
    }