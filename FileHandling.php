<?php
/*
    Exercise 2: File Handling & Data Processing
- Takes an array of strings: ["Laravel", "PHP", "DevOps", "Kubernetes"].
- Sorts the array alphabetically.
- Opens a file named tags.txt and writes each array element on a new line.
- Uses a loop and fgets() to read the file and display the content inside an HTML list (<ul>).

*/
$tags = ["Laravel", "PHP", "DevOps", "Kubernetes"];
sort($tags);

$file = fopen("tags.txt", "w");
foreach ($tags as $tag) {
    fwrite($file, $tag . "<br>");
}
fclose($file);

$file = fopen("tags.txt", "r");
echo "<ul>";
while ($line = fgets($file)) {
    echo "<li>" . $line . "</li>";
}
echo "</ul>";
fclose($file);

?>